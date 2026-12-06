# PlasticMoPointsMo

**A Smart Reverse Vending Machine with an Automated Reward and Points System**

## About the Project

PlasticMoPointsMo is a capstone project that aims to encourage proper plastic waste disposal through a smart reverse vending machine. The system integrates hardware and software components to automate the collection of plastic bottles and provide users with corresponding reward points.

## Key Features

- Automated plastic bottle collection and detection
- Reverse vending machine integration
- User account and management system
- Automated reward and points system
- Administrator dashboard
- Transaction and recycling records
- ESP32-based hardware integration

## Technologies Used

**Software**
- PHP
- CodeIgniter 4
- MySQL
- HTML, CSS, and JavaScript

**Hardware**
- ESP32
- Reverse vending machine components

## Project Structure

```text
PlasticMoPointsMo/
├── ESP32/                       # ESP32 firmware
├── web-app/                     # CodeIgniter 4 web application
├── plastic_mo_points_mo_schema.sql
└── README.md
```

## Database Setup

1. Create a MySQL database for the project.
2. Import `plastic_mo_points_mo_schema.sql` using phpMyAdmin or another MySQL database tool.
3. Configure your local database credentials in the CodeIgniter environment configuration.
4. Follow the application's configuration requirements before running it.

## Installation

1. Clone this repository:

   ```bash
   git clone https://github.com/Sonny2004r/PlasticMoPointsMo.git
   ```

2. Navigate to the web application folder:

   ```bash
   cd PlasticMoPointsMo/web-app
   ```

3. Install PHP dependencies using Composer:

   ```bash
   composer install
   ```

4. Configure the database connection and application environment.
5. Configure the web server to use the `web-app/public` directory as its document root.
6. Upload the appropriate ESP32 firmware from the `ESP32` directory to the corresponding hardware.

## Important Notes

- The database schema file contains the database structure only.
- Do not publish `.env` files, passwords, Wi-Fi credentials, private database records, or personal user uploads.
- Hardware operation requires the appropriate ESP32 configuration and physical components.

## Project Repository

[https://github.com/Sonny2004r/PlasticMoPointsMo](https://github.com/Sonny2004r/PlasticMoPointsMo)

---

**Academic Capstone Project**  
PlasticMoPointsMo
