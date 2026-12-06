#ifndef MACHINE_STATE_H
#define MACHINE_STATE_H

enum MachineState
{
    WAITING,
    READY,
    PROCESSING,
    COMPLETE
};

extern MachineState currentState;

void setMachineState(MachineState state);

#endif