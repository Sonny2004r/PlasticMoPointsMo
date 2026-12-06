#include <Arduino.h>
#include <WiFi.h>
#include <WebServer.h>
#include <HTTPClient.h>
#include "esp_camera.h"

// =========================================
// PLASTIC MO, POINTS MO
// ESP32-CAM - AI THINKER
// PHASE 2: WIFI + CAMERA WEB SERVER
// =========================================

// Wi-Fi Configuration
const char* WIFI_SSID = "YOUR_WIFI_SSID";

// Enter the SAME Wi-Fi password used by your WROOM.
const char* WIFI_PASSWORD = "YOUR_WIFI_PASSWORD";

// Camera web server
WebServer server(80);

// =========================================
// CI4 BACKEND CONFIGURATION
// =========================================

const char* BACKEND_UPLOAD_URL =
    "http://192.168.254.103:8080/api/upload-bin-image";

// =========================================
// AI THINKER ESP32-CAM PIN CONFIGURATION
// =========================================

#define PWDN_GPIO_NUM     32
#define RESET_GPIO_NUM    -1
#define XCLK_GPIO_NUM      0
#define SIOD_GPIO_NUM     26
#define SIOC_GPIO_NUM     27

#define Y9_GPIO_NUM       35
#define Y8_GPIO_NUM       34
#define Y7_GPIO_NUM       39
#define Y6_GPIO_NUM       36
#define Y5_GPIO_NUM       21
#define Y4_GPIO_NUM       19
#define Y3_GPIO_NUM       18
#define Y2_GPIO_NUM        5

#define VSYNC_GPIO_NUM    25
#define HREF_GPIO_NUM     23
#define PCLK_GPIO_NUM     22
    
// =========================================
// CAMERA INITIALIZATION
// =========================================

bool initializeCamera()
{
    camera_config_t config = {};

    config.ledc_channel = LEDC_CHANNEL_0;
    config.ledc_timer = LEDC_TIMER_0;

    config.pin_d0 = Y2_GPIO_NUM;
    config.pin_d1 = Y3_GPIO_NUM;
    config.pin_d2 = Y4_GPIO_NUM;
    config.pin_d3 = Y5_GPIO_NUM;
    config.pin_d4 = Y6_GPIO_NUM;
    config.pin_d5 = Y7_GPIO_NUM;
    config.pin_d6 = Y8_GPIO_NUM;
    config.pin_d7 = Y9_GPIO_NUM;

    config.pin_xclk = XCLK_GPIO_NUM;
    config.pin_pclk = PCLK_GPIO_NUM;
    config.pin_vsync = VSYNC_GPIO_NUM;
    config.pin_href = HREF_GPIO_NUM;

    config.pin_sccb_sda = SIOD_GPIO_NUM;
    config.pin_sccb_scl = SIOC_GPIO_NUM;

    config.pin_pwdn = PWDN_GPIO_NUM;
    config.pin_reset = RESET_GPIO_NUM;

    config.xclk_freq_hz = 20000000;
    config.pixel_format = PIXFORMAT_JPEG;

    config.frame_size = FRAMESIZE_VGA;
    config.jpeg_quality = 12;
    config.fb_count = 1;

    Serial.println("Initializing OV2640...");

    esp_err_t result = esp_camera_init(&config);

    if (result != ESP_OK)
    {
        Serial.printf(
            "Camera initialization failed: 0x%x\n",
            result
        );

        return false;
    }

    Serial.println("Camera initialized successfully!");

    return true;
}

// =========================================
// MAIN WEB PAGE
// =========================================

void handleRoot()
{
    String page = R"rawliteral(
    <!DOCTYPE html>
    <html>
    <head>
        <meta name="viewport"
              content="width=device-width, initial-scale=1">

        <title>Plastic Mo, Points Mo - Camera</title>

        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f1f5f9;
                text-align: center;
                padding: 25px;
            }

            .container {
                background: white;
                max-width: 600px;
                margin: auto;
                padding: 25px;
                border-radius: 12px;
            }

            img {
                width: 100%;
                border-radius: 8px;
                margin-top: 15px;
            }

            button {
                background: #16a34a;
                color: white;
                padding: 13px 22px;
                border: none;
                border-radius: 7px;
                cursor: pointer;
                font-size: 16px;
            }
        </style>
    </head>

    <body>
        <div class="container">

            <h2>Plastic Mo, Points Mo</h2>

            <h3>Collection Bin Monitoring</h3>

            <p>ESP32-CAM is online.</p>

            <button onclick="captureImage()">
                Capture Bin Image
            </button>

            <div>
                <img id="cameraImage"
                     alt="Captured collection bin will appear here">
            </div>

            <p id="status">Camera ready.</p>

        </div>

        <script>
            function captureImage() {

                const image = document.getElementById("cameraImage");
                const status = document.getElementById("status");

                status.innerText = "Capturing image...";

                image.onload = function() {
                    status.innerText = "Image captured successfully!";
                };

                image.onerror = function() {
                    status.innerText = "Image capture failed.";
                };

                image.src = "/capture?t=" + Date.now();
            }
        </script>

    </body>
    </html>
    )rawliteral";

    server.send(200, "text/html", page);
}

// =========================================
// CAPTURE IMAGE ENDPOINT
// =========================================

void handleCapture()
{
    Serial.println();
    Serial.println("=================================");
    Serial.println("CAMERA CAPTURE REQUEST RECEIVED");
    Serial.println("=================================");

    camera_fb_t* fb = esp_camera_fb_get();

    if (fb == nullptr)
    {
        Serial.println("Image capture failed!");

        server.send(
            500,
            "text/plain",
            "Camera capture failed"
        );

        return;
    }

    Serial.printf("Image size: %u bytes\n", (unsigned int)fb->len);
    Serial.printf("Resolution: %u x %u\n", fb->width, fb->height);

    // Set exact JPEG response length
    server.setContentLength(fb->len);

    server.send(200, "image/jpeg", "");

    // Send raw JPEG bytes
    WiFiClient client = server.client();

    size_t sent = client.write(fb->buf, fb->len);

    Serial.printf("Bytes sent: %u\n", (unsigned int)sent);

    esp_camera_fb_return(fb);

    Serial.println("Camera buffer released.");
    Serial.println("=================================");
}



// =========================================
// CAPTURE AND UPLOAD BIN IMAGE TO CI4
// =========================================

void handleCaptureAndUpload()
{
    Serial.println();
    Serial.println("=================================");
    Serial.println("CAPTURE AND UPLOAD REQUEST");
    Serial.println("=================================");

    // Get session ID from the request URL.
    if (!server.hasArg("session_id"))
    {
        server.send(400, "application/json",
                    "{\"status\":\"error\",\"message\":\"Missing session_id\"}");
        return;
    }

    String sessionID = server.arg("session_id");

    // Validate session ID.
    if (sessionID.length() == 0)
    {
        server.send(400, "application/json",
                    "{\"status\":\"error\",\"message\":\"Invalid session_id\"}");
        return;
    }

    for (unsigned int i = 0; i < sessionID.length(); i++)
    {
        if (!isDigit(sessionID[i]))
        {
            server.send(400, "application/json",
                        "{\"status\":\"error\",\"message\":\"Invalid session_id\"}");
            return;
        }
    }

    // Capture JPEG.
    camera_fb_t* fb = esp_camera_fb_get();

    if (fb == nullptr)
    {
        server.send(500, "application/json",
                    "{\"status\":\"error\",\"message\":\"Camera capture failed\"}");
        return;
    }

    Serial.printf("Session ID: %s\n", sessionID.c_str());
    Serial.printf("Image size: %u bytes\n", (unsigned int)fb->len);

    // Create multipart/form-data body.
    String boundary = "----ESP32CAMBoundary";

    String body = "--" + boundary + "\r\n";

    body += "Content-Disposition: form-data; name=\"session_id\"\r\n\r\n";
    body += sessionID;
    body += "\r\n";

    body += "--" + boundary + "\r\n";
    body += "Content-Disposition: form-data; name=\"image\"; filename=\"bin_capture.jpg\"\r\n";
    body += "Content-Type: image/jpeg\r\n\r\n";

    // Append binary JPEG data.
    body.concat((const char*)fb->buf, fb->len);

    body += "\r\n--" + boundary + "--\r\n";

    // Upload to CI4.
    WiFiClient uploadClient;
    HTTPClient http;

    http.setTimeout(15000);

    if (!http.begin(uploadClient, BACKEND_UPLOAD_URL))
    {
        esp_camera_fb_return(fb);

        server.send(500, "application/json",
                    "{\"status\":\"error\",\"message\":\"HTTP initialization failed\"}");
        return;
    }

    http.addHeader(
        "Content-Type",
        "multipart/form-data; boundary=" + boundary
    );

    Serial.println("Uploading image to CI4...");

    int httpCode = http.POST(
        (uint8_t*)body.c_str(),
        body.length()
    );

    String response = "";

    if (httpCode > 0)
    {
        response = http.getString();

        Serial.printf("Backend HTTP status: %d\n", httpCode);
        Serial.println("Backend response:");
        Serial.println(response);
    }
    else
    {
        Serial.printf("Upload connection failed: %s\n",
                      http.errorToString(httpCode).c_str());
    }

    http.end();

    // Release camera buffer.
    esp_camera_fb_return(fb);

    // Return result to the request sender.
    if (httpCode == 201)
    {
        server.send(200, "application/json", response);
    }
    else
    {
        server.send(502, "application/json",
                    "{\"status\":\"error\",\"message\":\"Image upload failed\"}");
    }

    Serial.println("Upload operation finished.");
    Serial.println("=================================");
}


// =========================================
// WIFI INITIALIZATION
// =========================================

bool connectWiFi()
{
    Serial.println();
    Serial.println("Connecting to Wi-Fi...");

    WiFi.mode(WIFI_STA);
    WiFi.setSleep(false);

    WiFi.begin(WIFI_SSID, WIFI_PASSWORD);

    unsigned long startTime = millis();

    while (WiFi.status() != WL_CONNECTED &&
           millis() - startTime < 20000)
    {
        delay(500);
        Serial.print(".");
    }

    Serial.println();

    if (WiFi.status() != WL_CONNECTED)
    {
        Serial.println("Wi-Fi connection FAILED!");
        return false;
    }

    Serial.println("Wi-Fi Connected!");

    Serial.print("ESP32-CAM IP Address: ");
    Serial.println(WiFi.localIP());

    return true;
}

// =========================================
// WEB SERVER INITIALIZATION
// =========================================

void startCameraServer()
{
    server.on("/", HTTP_GET, handleRoot);

    // Existing image capture endpoint
    server.on("/capture", HTTP_GET, handleCapture);

    // NEW: Capture and upload image to CI4
    server.on(
        "/capture-and-upload",
        HTTP_GET,
        handleCaptureAndUpload
    );

    // Existing camera status endpoint
    server.on("/status", HTTP_GET, []()
    {
        server.send(
            200,
            "application/json",
            "{\"status\":\"online\",\"camera\":\"ready\"}"
        );
    });

    server.onNotFound([]()
    {
        server.send(404, "text/plain", "Endpoint not found");
    });

    server.begin();

    Serial.println();
    Serial.println("Camera web server started!");

    Serial.print("Open browser: http://");
    Serial.println(WiFi.localIP());
}

// =========================================
// SETUP
// =========================================

void setup()
{
    Serial.begin(115200);
    delay(2000);

    Serial.println();
    Serial.println("=================================");
    Serial.println("PLASTIC MO, POINTS MO");
    Serial.println("ESP32-CAM PHASE 2");
    Serial.println("AI THINKER - OV2640");
    Serial.println("=================================");

    if (psramFound())
    {
        Serial.println("PSRAM: DETECTED");
    }
    else
    {
        Serial.println("PSRAM: NOT DETECTED");
    }

    if (!initializeCamera())
    {
        Serial.println("CAMERA STARTUP FAILED!");

        while (true)
        {
            delay(1000);
        }
    }

    if (!connectWiFi())
    {
        Serial.println("WIFI STARTUP FAILED!");

        while (true)
        {
            delay(1000);
        }
    }

    startCameraServer();

    Serial.println();
    Serial.println("ESP32-CAM SYSTEM READY!");
    Serial.println("=================================");
}

// =========================================
// MAIN LOOP
// =========================================

void loop()
{
    server.handleClient();
    delay(2);
}
