#ifndef API_MANAGER_H
#define API_MANAGER_H

int checkActiveSession();
bool recordBottle(int sessionID);
bool recordInvalidItem(int sessionID);
bool requestBottleImage(int sessionID);

bool updateMachineStatus(const char* status);

#endif