// script.js

const API_GET = "../api/get_temperature.php";
const API_PUT = "../api/put_temperature.php";

let isUpdating = false;
let currentId = null; // <--- TAMBAHKAN INI (Untuk menyimpan ID terbaru)

// Auto load data every 2 seconds
setInterval(loadData, 2000); 

function loadData() {
    fetch(API_GET)
        .then(res => res.json())
        .then(data => {
            // Simpan ID terbaru dari database ke variabel global
            if (data.id) {
                currentId = data.id; 
            }

            document.getElementById("currentTemp").innerText = data.current_temp + " °C";

            if (!isUpdating) { 
                document.getElementById("targetTemp").innerText = 
                    (data.target_temp ?? "--") + " °C";
            }

            let fanText = document.getElementById("fanStatus");
            fanText.innerText = data.fan_status;
            fanText.className = (data.fan_status === "ON") ? "fan-on" : "fan-off";
        })
        .catch(err => console.error("GET Error:", err));
}

function updateTarget() {
    let newTarget = document.getElementById("inputTargetTemp").value;

    // Cek validasi
    if (!newTarget) {
        alert("Masukkan target suhu!");
        return;
    }
    
    // Cek apakah kita sudah punya ID (data sudah ter-load minimal sekali)
    if (currentId === null) {
        alert("Data belum dimuat, tunggu sebentar...");
        return;
    }

    isUpdating = true; 
    document.getElementById("targetTemp").innerText = newTarget + " °C";

    fetch(API_PUT, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            id: currentId,     // <--- UBAH INI (Pakai ID dinamis, bukan angka 1)
            target_temp: newTarget
        })
    })
    .then(res => res.json())
    .then(data => {
        alert("Target suhu diperbarui!");
        calculateCoolingTime(newTarget);

        setTimeout(() => {
            isUpdating = false;
        }, 3000);
    })
    .catch(err => {
        console.error("PUT Error:", err);
        isUpdating = false; 
    });
}


/* ============================================================
   COOLING TIME ESTIMATION
============================================================ */
function calculateCoolingTime(targetFromUI) {
    fetch(API_GET)
        .then(res => res.json())
        .then(data => {
            let current = parseFloat(data.current_temp);
            let target = parseFloat(targetFromUI); // Pakai inputan baru

            let diff = current - target;

            if (diff <= 0) {
                document.getElementById("coolingEstimation").innerText = 
                    "Ruangan sudah mencapai target suhu!";
                return;
            }

            let roomVolume = 48; 
            let minutes = diff * (roomVolume / 50) * 2;

            document.getElementById("coolingEstimation").innerText = 
                `Estimasi pendinginan: ${minutes.toFixed(1)} menit`;
        })
        .catch(err => console.error("Cooling Calc Error:", err));
}