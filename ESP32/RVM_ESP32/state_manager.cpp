
#include <Arduino.h>

#include "config.h"
#include "sensor_manager.h"
#include "state_manager.h"
#include "api_manager.h"
#include "servo_manager.h"

// =========================================
// Transaction State
// =========================================

static bool transactionActive = false;
static int currentSessionID = 0;

// =========================================
// Bottle Processing State
// =========================================

static bool sortingActive = false;
static bool bottleAlreadyProcessed = false;
static bool invalidAlreadyProcessed = false;

static String lastMachineStatus = "";

static unsigned long lastBottleScanTime = 0;
static unsigned long lastSessionCheck = 0;

static const unsigned long BOTTLE_SCAN_COOLDOWN = 1200;
static const unsigned long SESSION_CHECK_INTERVAL = 1000;

// =========================================
// Update Machine Status
// =========================================

static void updateMachineStatusIfChanged(const char* status)
{
    if (lastMachineStatus == status)
    {
        return;
    }

    Serial.print("MACHINE STATUS: ");
    Serial.println(status);

    bool success = updateMachineStatus(status);

    if (success)
    {
        lastMachineStatus = status;
    }
}

// =========================================
// Main Bottle Detection Process
// =========================================

void processBottleDetection()
{
    // -----------------------------------------
    // 1. Check Active Session
    // -----------------------------------------

    if (millis() - lastSessionCheck >= SESSION_CHECK_INTERVAL)
    {
        lastSessionCheck = millis();

        int sessionID = checkActiveSession();

        Serial.print("DEBUG Session ID: ");
        Serial.println(sessionID);

        if (sessionID > 0)
        {
            if (!transactionActive)
            {
                Serial.println();
                Serial.println("=================================");
                Serial.println("NEW TRANSACTION DETECTED");
                Serial.println("=================================");

                currentSessionID = sessionID;
                transactionActive = true;

                bottleAlreadyProcessed = false;
                invalidAlreadyProcessed = false;
                sortingActive = false;
             

                centerSortingFlap();
                openEntryGate();

                Serial.println("ENTRY GATE OPEN");
            }
            else
            {
                currentSessionID = sessionID;
            }
        }
        else if (transactionActive)
        {
            Serial.println("TRANSACTION FINISHED");

            closeEntryGate();
            centerSortingFlap();

            transactionActive = false;
            currentSessionID = 0;

            bottleAlreadyProcessed = false;
            invalidAlreadyProcessed = false;
            sortingActive = false;
            lastBottleScanTime = 0;
        }
    }

    // -----------------------------------------
    // 2. Require Active Transaction
    // -----------------------------------------

    if (!transactionActive)
    {
        updateMachineStatusIfChanged("WAITING_FOR_SESSION");
        return;
    }

    // -----------------------------------------
    // 3. Check Ultrasonic Sensor
    // -----------------------------------------

    float distance = getUltrasonicDistance();

    Serial.print("DEBUG Distance: ");
    Serial.print(distance);
    Serial.println(" cm");

    bool objectPresent = distance < 15.0f;

    if (!objectPresent)
    {
        bottleAlreadyProcessed = false;
        invalidAlreadyProcessed = false;

        if (sortingActive)
        {
            Serial.println("Object cleared. Centering sorting flap.");

            centerSortingFlap();
            sortingActive = false;
        }

        updateMachineStatusIfChanged("READY");
        return;
    }

    // -----------------------------------------
    // 4. Prevent Immediate Repeat Scans
    // -----------------------------------------

    if (millis() - lastBottleScanTime < BOTTLE_SCAN_COOLDOWN)
    {
        return;
    }

    // -----------------------------------------
    // 5. Read Detection Sensors
    // -----------------------------------------

    bool capacitiveDetected = isCapacitiveDetected();
    bool inductiveDetected = isInductiveDetected();

    Serial.print("DEBUG Capacitive: ");
    Serial.print(capacitiveDetected);

    Serial.print(" | Inductive: ");
    Serial.println(inductiveDetected);

    
    // -----------------------------------------
    // 6. Reject Metal or Opaque Materials
    // -----------------------------------------

    if (capacitiveDetected || inductiveDetected)
    {
        if (inductiveDetected && capacitiveDetected)
        {
            updateMachineStatusIfChanged("REJECTED");
            Serial.println("METAL AND CAPACITIVE DETECTION - REJECT");
        }
        else if (inductiveDetected)
        {
            updateMachineStatusIfChanged("METAL");
            Serial.println("METAL DETECTED - REJECT");
        }
        else
        {
            updateMachineStatusIfChanged("REJECTED");
            Serial.println("OPAQUE MATERIAL DETECTED - REJECT");
        }

        // Process rejection flap and record once per detected invalid object
        if (!invalidAlreadyProcessed)
        {
            invalidAlreadyProcessed = true;

            sortMetal();
            sortingActive = true;

            // Security: Record that an invalid material was inserted in this active transaction
            Serial.println();
            Serial.println("=================================");
            Serial.println("INVALID MATERIAL DETECTED - RECORDING");
            Serial.println("=================================");
            Serial.print("Session ID: ");
            Serial.println(currentSessionID);

            bool recordSuccess = recordInvalidItem(currentSessionID);
            Serial.print("Record Invalid Item API Result: ");
            Serial.println(recordSuccess ? "SUCCESS" : "FAILED");
        }

        lastBottleScanTime = millis();

        // No points for rejected objects.
        return;
    }


    // -----------------------------------------
    // 7. Accept Clear PET Candidate
    // -----------------------------------------

    if (!bottleAlreadyProcessed)
    {
        updateMachineStatusIfChanged("PLASTIC");

        Serial.println();
        Serial.println("=================================");
        Serial.println("CLEAR PET CANDIDATE DETECTED");
        Serial.println("=================================");

        Serial.print("Session ID: ");
        Serial.println(currentSessionID);

        Serial.println("DEBUG Calling recordBottle()");

        bool success = recordBottle(currentSessionID);

        Serial.print("DEBUG recordBottle success: ");
        Serial.println(success ? "TRUE" : "FALSE");

        lastBottleScanTime = millis();
        
        if (success)
        {
            bottleAlreadyProcessed = true;

            Serial.println("BOTTLE ACCEPTED AND RECORDED");
            Serial.println("DEBUG Calling sortPlastic()");

            sortPlastic();

            sortingActive = true;

            Serial.println("DEBUG sortPlastic() called");
/*
            Serial.println("DEBUG Requesting bottle image...");

        bool imageSuccess = requestBottleImage(currentSessionID);

        Serial.print("DEBUG Image upload: ");
        Serial.println(imageSuccess ? "SUCCESS" : "FAILED");
*/
        }
        else
{
    Serial.println("BOTTLE NOT RECORDED");
    Serial.println("Check API/server response.");

    updateMachineStatusIfChanged("ERROR");
}
    }
}
