
#include <Arduino.h>
#include "config.h"
#include "sensor_manager.h"

void initSensors()
{
    pinMode(CAPACITIVE_SENSOR_PIN, INPUT_PULLUP);
    pinMode(INDUCTIVE_SENSOR_PIN, INPUT_PULLUP);

    pinMode(TRIG_PIN, OUTPUT);
    pinMode(ECHO_PIN, INPUT);

    digitalWrite(TRIG_PIN, LOW);
}

bool isCapacitiveDetected()
{
    return digitalRead(CAPACITIVE_SENSOR_PIN) == HIGH;
}

bool isInductiveDetected()
{
    return digitalRead(INDUCTIVE_SENSOR_PIN) == HIGH;
}

float getUltrasonicDistance()
{
    digitalWrite(TRIG_PIN, LOW);
    delayMicroseconds(2);

    digitalWrite(TRIG_PIN, HIGH);
    delayMicroseconds(10);

    digitalWrite(TRIG_PIN, LOW);

    unsigned long duration = pulseIn(ECHO_PIN, HIGH, 30000UL);

    if (duration == 0)
        return 999.0;

    return (duration * 0.0343f) / 2.0f;
}
