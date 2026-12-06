#include <Arduino.h>
#include <HTTPClient.h>
#include <WiFi.h>
#include <ArduinoJson.h>
#include <stdlib.h>
#include "config.h"
#include "api_manager.h"
#include <cstring>



int checkActiveSession()
{
    if (WiFi.status() != WL_CONNECTED)
    {
        Serial.println("WiFi Disconnected");
        return 0;
    }

    HTTPClient http;

    String url = String(SERVER_URL) + "/api/check-session";

    Serial.println();
    Serial.println("Checking Active Session...");
    Serial.println(url);

    http.begin(url);

    int code = http.GET();

    if (code != 200)
    {
        Serial.print("Session check failed. HTTP Code: ");
        Serial.println(code);
        http.end();
        return 0;
    }

    String response = http.getString();

    Serial.println("Server Response:");
    Serial.println(response);

    http.end();

    // Parse JSON response
    StaticJsonDocument<256> doc;

    DeserializationError error = deserializeJson(doc, response);

    if (error)
    {
        Serial.print("JSON parsing failed: ");
        Serial.println(error.c_str());
        return 0;
    }

    // Check session status
    const char* status = doc["status"] | "";

    if (strcmp(status, "ACTIVE") != 0)
    {
        Serial.println("No active session found.");
        return 0;
    }

    // Read session ID safely, whether JSON provides a string or integer
    int sessionID = 0;

    if (doc["session_id"].is<const char*>())
    {
        sessionID = atoi(doc["session_id"].as<const char*>());
    }
    else
    {
        sessionID = doc["session_id"] | 0;
    }

    if (sessionID <= 0)
    {
        Serial.println("Invalid session ID.");
        return 0;
    }

    Serial.print("Active Session ID: ");
    Serial.println(sessionID);

    return sessionID;
}



bool recordBottle(int sessionID)
{
    if (WiFi.status() != WL_CONNECTED)
    {
        Serial.println("WiFi Disconnected");
        return false;
    }

    if (sessionID <= 0)
    {
        Serial.println("Invalid session ID.");
        return false;
    }

    HTTPClient http;

    String url =
        String(SERVER_URL) +
        "/api/record-bottle";

    Serial.println();
    Serial.println("Recording Bottle...");
    Serial.println(url);

    http.begin(url);

    http.addHeader(
        "Content-Type",
        "application/x-www-form-urlencoded"
    );

    String postData =
        "session_id=" + String(sessionID);

    int code = http.POST(postData);

    Serial.print("HTTP Code: ");
    Serial.println(code);

    if (code <= 0)
    {
        Serial.println("Unable to record bottle.");
        http.end();
        return false;
    }

    String response = http.getString();

    Serial.println("Server Response:");
    Serial.println(response);

    http.end();

    if (code != 200)
    {
        Serial.println("Bottle recording failed.");
        return false;
    }

    StaticJsonDocument<256> doc;

    DeserializationError error =
        deserializeJson(doc, response);

    if (error)
    {
        Serial.print("JSON parsing failed: ");
        Serial.println(error.c_str());
        return false;
    }

    const char* status = doc["status"] | "";

    if (strcmp(status, "success") == 0)
    {
        Serial.println("Bottle successfully recorded.");

        return true;
    }

    Serial.println("Server did not confirm bottle recording.");

    return false;
}


bool recordInvalidItem(int sessionID)
{
    if (WiFi.status() != WL_CONNECTED)
    {
        Serial.println("WiFi Disconnected");
        return false;
    }

    HTTPClient http;

    String url =
        String(SERVER_URL) +
        "/api/record-invalid-item";

    Serial.println();
    Serial.println("Recording Invalid Item...");
    Serial.println(url);

    http.begin(url);

    http.addHeader(
        "Content-Type",
        "application/x-www-form-urlencoded"
    );

    String postData =
        (sessionID > 0) ? ("session_id=" + String(sessionID)) : "";

    int code = http.POST(postData);

    Serial.print("HTTP Code: ");
    Serial.println(code);

    if (code <= 0)
    {
        Serial.println("Unable to record invalid item.");
        http.end();
        return false;
    }

    String response = http.getString();

    Serial.println("Server Response:");
    Serial.println(response);

    http.end();

    if (code != 200)
    {
        Serial.println("Invalid item recording failed.");
        return false;
    }

    StaticJsonDocument<256> doc;

    DeserializationError error =
        deserializeJson(doc, response);

    if (error)
    {
        Serial.print("JSON parsing failed: ");
        Serial.println(error.c_str());
        return false;
    }

    const char* status = doc["status"] | "";

    if (strcmp(status, "success") == 0)
    {
        Serial.println("Invalid item successfully recorded.");

        return true;
    }

    Serial.println("Server did not confirm invalid item recording.");

    return false;
}


bool requestBottleImage(int sessionID)
{
    Serial.println();
    Serial.println("Requesting Bottle Image...");

    if (WiFi.status() != WL_CONNECTED)
    {
        Serial.println("Camera request skipped: WiFi disconnected.");
        return false;
    }

    if (sessionID <= 0)
    {
        Serial.println("Camera request skipped: Invalid session ID.");
        return false;
    }

    HTTPClient http;

    String url =
        "http://192.168.1.103/capture-upload?session_id=" +
        String(sessionID);

    Serial.print("Camera URL: ");
    Serial.println(url)    ;

    http.setTimeout(8000);

    if (!http.begin(url))
    {
        Serial.println("Unable to connect to ESP32-CAM.");
        return false;
    }

    int code = http.GET();

    Serial.print("Camera HTTP Code: ");
    Serial.println(code);

    if (code > 0)
    {
        String response = http.getString();

        Serial.println("Camera Upload Response:");
        Serial.println(response);

        http.end();

        if (code == 200)
        {
            Serial.println("Bottle image uploaded successfully.");
            return true;
        }
    }
    else
    {
        Serial.println("Camera unavailable or upload failed.");
        http.end();
    }

    return false;
}


bool updateMachineStatus(const char* status)
{
    if (WiFi.status() != WL_CONNECTED)
    {
        Serial.println("WiFi Disconnected");
        return false;
    }

    HTTPClient http;

    String url =
        String(SERVER_URL) +
        "/api/update-machine-status";

    Serial.println();
    Serial.println("Updating Machine Status...");
    Serial.println(url);

    http.begin(url);

    http.addHeader(
        "Content-Type",
        "application/x-www-form-urlencoded"
    );

    String postData =
        "status=" + String(status);

    int code = http.POST(postData);

    Serial.print("HTTP Code: ");
    Serial.println(code);

    if (code == 200)
{
    String response = http.getString();

    Serial.println("Server Response:");
    Serial.println(response);

    http.end();

    return true;
}

    else
{
    Serial.println(
        "Unable to update machine status."
    );

    http.end();

    return false;
}
}