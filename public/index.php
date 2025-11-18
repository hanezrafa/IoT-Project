<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IoT Temperature Control</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>IoT Temperature Monitoring & AC Control</h1>

    <div class="status-box">

        <div class="item">
            <h2>Current Temperature</h2>
            <p id="currentTemp">-- °C</p>
        </div>

        <div class="item">
            <h2>Target Temperature</h2>
            <p id="targetTemp">-- °C</p>
        </div>

        <div class="item">
            <h2>Fan Status</h2>
            <p id="fanStatus" class="fan-off">--</p>
        </div>

    </div>

    <div class="form-box">
        <h2>Set Target Temperature</h2>

        <input type="number" id="inputTargetTemp" placeholder="20" min="10" max="35">

        <button onclick="updateTarget()">Apply Target</button>

        <p id="coolingEstimation"></p>
    </div>

</div>

<script src="script.js"></script>

</body>
</html>
