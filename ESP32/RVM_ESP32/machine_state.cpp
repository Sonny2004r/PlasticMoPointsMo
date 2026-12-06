#include <Arduino.h>
#include "machine_state.h"

MachineState currentState = WAITING;

void setMachineState(MachineState state)
{
    if (currentState == state)
        return;

    currentState = state;

    switch (state)
    {
        case WAITING:
            Serial.println();
            Serial.println("Machine State -> WAITING");
            break;

        case READY:
            Serial.println();
            Serial.println("Machine State -> READY");
            break;

        case PROCESSING:
            Serial.println();
            Serial.println("Machine State -> PROCESSING");
            break;

        case COMPLETE:
            Serial.println();
            Serial.println("Machine State -> COMPLETE");
            break;
    }
}