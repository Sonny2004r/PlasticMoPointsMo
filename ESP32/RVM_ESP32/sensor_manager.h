#ifndef SENSOR_MANAGER_H
#define SENSOR_MANAGER_H

void initSensors();

bool isCapacitiveDetected();
bool isInductiveDetected();

float getUltrasonicDistance();

#endif