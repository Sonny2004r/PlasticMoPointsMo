#include <Arduino.h>
#include <WiFi.h>
#include <HTTPClient.h>

#include "api_client.h"
#include "config.h"

void testAPI() {
  HTTPClient http;

  String url = String(SERVER_URL) + "/api/ping";

  Serial.println();
  Serial.print("Connecting to: ");
  Serial.println(url);

  http.begin(url);

  int httpCode = http.GET();

  if (httpCode > 0) {
    Serial.print("HTTP Response Code: ");
    Serial.println(httpCode);

    String payload = http.getString();

    Serial.println();
    Serial.println("Server Response:");
    Serial.println(payload);
  } else {
    Serial.print("Request Failed. Error: ");
    Serial.println(http.errorToString(httpCode));
  }

  http.end();
}

void startTransaction(const String& studentID) {
  HTTPClient http;

  String url = String(SERVER_URL) + "/api/start-transaction";

  Serial.println();
  Serial.println("==============================");
  Serial.println("Starting Transaction...");
  Serial.println("==============================");

  http.begin(url);
  http.addHeader("Content-Type", "application/x-www-form-urlencoded");

  String postData = "student_id=" + studentID;

  int httpCode = http.POST(postData);

  if (httpCode > 0) {
    Serial.print("HTTP Code: ");
    Serial.println(httpCode);

    String response = http.getString();

    Serial.println();
    Serial.println("Server Response:");
    Serial.println(response);
  } else {
    Serial.print("POST Failed: ");
    Serial.println(http.errorToString(httpCode));
  }

  http.end();
}