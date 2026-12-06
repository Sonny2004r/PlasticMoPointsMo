#ifndef RVM_CONFIG_H
#define RVM_CONFIG_H

// Wi-Fi Configuration
const char* WIFI_SSID = "YOUR_WIFI_SSID";
const char* WIFI_PASSWORD = "YOUR_WIFI_PASSWORD";

// Server Configuration
const char* const SERVER_URL = "http://192.168.254.103:8080";

// Sensor Pins
const int CAPACITIVE_SENSOR_PIN = 27;
const int INDUCTIVE_SENSOR_PIN = 26;

// Ultrasonic Sensor
const int TRIG_PIN = 5;
const int ECHO_PIN = 18;

// Servo Pins
const int ENTRY_GATE_SERVO_PIN = 25;
const int SORTING_SERVO_PIN = 33;

// Entry Gate Positions
const int ENTRY_GATE_OPEN = 180;
const int ENTRY_GATE_CLOSED = 0;

// Sorting Flap Positions
const int SORTING_CENTER = 90;
const int SORTING_LEFT = 0;
const int SORTING_RIGHT = 180;

#endif