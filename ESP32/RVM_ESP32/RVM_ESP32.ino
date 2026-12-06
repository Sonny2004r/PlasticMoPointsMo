#include <Arduino.h>

#include "config.h"
#include "wifi_manager.h"
#include "api_manager.h"
#include "machine_state.h"
#include "sensor_manager.h"
#include "state_manager.h"
#include "servo_manager.h"

void setup()
{
    Serial.begin(115200);
    delay(1000);

    Serial.println();
    Serial.println("=================================");
    Serial.println(" Plastic Mo, Points Mo");
    Serial.println(" Reverse Vending Machine");
    Serial.println(" ESP32 Firmware Started");
    Serial.println("=================================");

    initSensors();  
    Serial.println("Sensors initialized.");

    setupServos();

    connectWiFi();
}

void loop()
{
    processBottleDetection();
    delay(50);
}