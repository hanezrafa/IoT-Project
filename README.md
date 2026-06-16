# 🌡️ Smart Temperature & Fan Control System
> REST API-based IoT system for real-time temperature monitoring and automated fan control — built with Arduino, Flask, and Android.

---

## 📌 Overview

This project is a full-stack IoT system that monitors room temperature in real-time using a DHT11 sensor and automatically controls a fan based on a user-defined target temperature. The system is accessible via both a **Web Dashboard** and an **Android App**, with all data synchronized through a cloud-hosted REST API.

---

## 🏗️ System Architecture

```
[Arduino Uno + DHT11]
        |
        | Serial USB (JSON every 5s)
        ↓
[Python Bridge - bridge.py]
        |
        | HTTP POST
        ↓
[Flask REST API - PythonAnywhere]
        |
        | MySQL (starss$dht_db)
        ↓
[Web Dashboard] ←→ [Android App (Kotlin)]
```

**Architecture type:** Centralized Cloud

---

## ⚙️ Tech Stack

| Layer | Technology |
|---|---|
| Microcontroller | Arduino Uno R3 |
| Sensor | DHT11 (Temperature & Humidity) |
| Hardware-to-Cloud Bridge | Python (bridge.py) via Serial USB |
| Backend / API | Python — Flask |
| Cloud Hosting | PythonAnywhere |
| Database | MySQL |
| Web Frontend | HTML / JavaScript |
| Mobile App | Android Native (Kotlin) |
| Arduino Firmware | C++ (Arduino IDE) |

---

## ✨ Features

- **Real-time Monitoring** — Temperature data pushed to cloud every 5 seconds
- **Automated Fan Control** — Fan turns ON/OFF automatically based on target temperature
- **Remote Target Setting** — Change target temperature from web or Android
- **Multi-platform Sync** — Changes on web instantly reflect on Android and vice versa
- **Cooling Time Estimation** — Estimates how long until room reaches target temperature
- **Daily Efficiency Analysis** — Scores AC performance based on duty cycle (SANGAT EFISIEN → BOROS)

---

## 🗄️ Database Schema (MySQL)

**Database:** `starss$dht_db`

| Table | Purpose |
|---|---|
| `sensor_data` | Historical temperature log (id, suhu, waktu_pencatatan, status) |
| `ac_settings` | Current state config (id, target_temp, fan_status) |
| `efficiency_log` | Daily efficiency report (id, tanggal, total_on_minutes, avg_temp, efisiensi_score, kategori) |

---

## 🔌 API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/post_arduino` | Receive temperature data from Arduino bridge |
| GET | `/api/get_data` | Get latest temperature and fan status (polled every 2s) |
| POST | `/api/update_target` | Update target temperature from web/Android |
| GET | `/api/calculate_efficiency` | Trigger daily efficiency calculation |

---

## 🧠 Core Logic

**Fan Control:**
```
IF room_temp > target_temp → Fan ON  (status: PANAS)
IF room_temp ≤ target_temp → Fan OFF (status: NORMAL)
```

**Cooling Estimation:**
```
estimated_minutes = (temp_difference × (room_volume / 50)) × 2
# room_volume assumed: 48 m³
```

**Efficiency Score:**
```
efficiency = ((total_time - fan_on_time) / total_time) × 100

≥ 80%       → SANGAT EFISIEN
60% – 80%   → EFISIEN
40% – 60%   → CUKUP
< 40%       → BOROS
```

---

## 🚀 How to Run

### 1. Arduino
- Flash `sketch_nov28a.ino` to Arduino Uno using Arduino IDE
- Connect DHT11 sensor to pin 2
- Connect Arduino to laptop via USB

### 2. Python Bridge
```bash
pip install pyserial requests
python bridge.py
```
> Make sure the correct COM port is set in `bridge.py` (default: COM8)

### 3. Backend (Flask)
- Deployed on PythonAnywhere
- Live at: `https://[your-username].pythonanywhere.com`

### 4. Android App
- Open project in Android Studio
- Update `BASE_URL` in the source to your PythonAnywhere URL
- Build and run on device

---
