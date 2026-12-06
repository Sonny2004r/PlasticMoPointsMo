#include <Arduino.h>
#include <ESP32Servo.h>

#include "config.h"
#include "servo_manager.h"

static Servo entryGateServo;
static Servo sortingServo;

static bool sortingServoAttached = false;
static bool entryGateServoAttached = false;


// =========================================
// Servo Initialization
// =========================================

void setupServos()
{
    // Initialize Entry Gate Servo (GPIO25)
    entryGateServo.setPeriodHertz(50);

    int entryGateChannel = entryGateServo.attach(
        ENTRY_GATE_SERVO_PIN,
        500,
        2400
    );

    entryGateServoAttached = (entryGateChannel != -1);

    // Initialize Sorting Flap Servo (GPIO33)
    sortingServo.setPeriodHertz(50);

    int sortingChannel = sortingServo.attach(
        SORTING_SERVO_PIN,
        500,
        2400
    );

    sortingServoAttached = (sortingChannel != -1);

    // Report initialization results
    Serial.println("=================================");
    Serial.println("SERVO INITIALIZATION");

    if (entryGateServoAttached)
    {
        Serial.println("Entry gate servo: CONNECTED - GPIO25");
        entryGateServo.write(90);
    }
    else
    {
        Serial.println("Entry gate servo: FAILED TO ATTACH");
    }

    if (sortingServoAttached)
    {
        Serial.println("Sorting flap servo: CONNECTED - GPIO33");
        centerSortingFlap();
    }
    else
    {
        Serial.println("Sorting flap servo: FAILED TO ATTACH");
    }

    Serial.println("=================================");

    delay(500);
}


// =========================================
// Entry Gate
// =========================================

void openEntryGate()
{
    if (!entryGateServoAttached)
    {
        Serial.println("ENTRY GATE: SERVO DISCONNECTED");
        return;
    }

    Serial.println("ENTRY GATE: OPEN");
    entryGateServo.write(ENTRY_GATE_OPEN);
}

void closeEntryGate()
{
    if (!entryGateServoAttached)
    {
        Serial.println("ENTRY GATE: SERVO DISCONNECTED");
        return;
    }

    Serial.println("ENTRY GATE: CLOSED");
    entryGateServo.write(ENTRY_GATE_CLOSED);
}


// =========================================
// Sorting Flap
// =========================================

void sortPlastic()
{
    if (!sortingServoAttached)
        return;

    Serial.println("SORTING: PLASTIC - RIGHT (180)");
    sortingServo.write(SORTING_RIGHT);
}

void sortMetal()
{
    if (!sortingServoAttached)
        return;

    Serial.println("SORTING: METAL - LEFT (0)");
    sortingServo.write(SORTING_LEFT);
}

void centerSortingFlap()
{
    if (!sortingServoAttached)
        return;

    Serial.println("SORTING FLAP: CENTER (90)");
    sortingServo.write(SORTING_CENTER);
}