<?php
include "db.php";

$query = "SELECT * FROM banks";
$stmt = $pdo->prepare($query);
$stmt->execute();
$banks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Locator - MoneyMate</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        /* General styling */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('images/home7.jpeg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Main container styling */
        .container {
            width: 80%;
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1.5s ease-in-out;
        }

        /* Header section */
        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header .app-name {
            font-family: 'Brush Script MT', cursive;
            font-size: 48px;
            color: #007BFF;
        }

        .header .caption {
            font-size: 18px;
            color: #555;
        }

        /* Map styling */
        #map {
            height: 500px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Navigate button */
        .navigate-btn {
            display: block;
            width: 100%;
            padding: 10px;
            margin-top: 20px;
            font-size: 18px;
            text-align: center;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s;
        }

        .navigate-btn:hover {
            background-color: #0056b3;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #aaa;
        }

        /* Loading overlay */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .loading-container {
            background: rgba(255, 255, 255, 0.8);
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        /* Loading spinner */
        .spinner {
            width: 50px;
            height: 50px;
            border: 6px solid #ccc;
            border-top-color: #007BFF;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        /* Keyframes for animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
    <script>
        function logout() {
            document.querySelector('.loading-overlay').style.display = 'flex';
            setTimeout(() => window.location.href = 'logout.php', 1000);
        }
    </script>
</head>
<body>

    <div class="loading-overlay">
        <div class="loading-container">
            <div class="spinner"></div>
        </div>
    </div>

    <a class="login-logout" onclick="logout()">Logout</a>

    <div class="container">
        <div class="header">
            <div class="app-name">MoneyMate</div>
            <div class="caption">Find Your Nearest Bank</div>
        </div>
        
        <div id="map"></div>
        
        <button class="navigate-btn" onclick="navigateToNearestBank()">Navigate to Nearest Bank</button>

        <div class="footer">
            <p><a href="home.php">Home</a></p>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
    <script>
        var map = L.map('map').setView([13.0827, 80.2707], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var banks = <?php echo json_encode($banks); ?>;
        var userMarker = null;
        var routeControl;

        banks.forEach(bank => {
            L.marker([bank.latitude, bank.longitude]).addTo(map)
                .bindPopup(`<b>${bank.name}</b><br>${bank.address}`)
                .openPopup();
        });

        function navigateToNearestBank() {
            if (userMarker) {
                var userCoordinates = [userMarker.getLatLng().lat, userMarker.getLatLng().lng];
                var nearestBank = findNearestBank(userCoordinates);

                if (nearestBank) {
                    if (routeControl) map.removeControl(routeControl);

                    routeControl = L.Routing.control({
                        waypoints: [
                            L.latLng(userCoordinates),
                            L.latLng([nearestBank.latitude, nearestBank.longitude])
                        ],
                        routeWhileDragging: true
                    }).addTo(map);
                } else {
                    alert('No banks found nearby.');
                }
            } else {
                alert('Click a location on the map first.');
            }
        }

        function findNearestBank(userCoordinates) {
            var minDistance = Infinity, nearestBank = null;

            banks.forEach(bank => {
                var distance = calculateDistance(userCoordinates, [bank.latitude, bank.longitude]);
                if (distance < minDistance) {
                    minDistance = distance;
                    nearestBank = bank;
                }
            });
            return nearestBank;
        }

        function calculateDistance([lat1, lon1], [lat2, lon2]) {
            var R = 6371;
            var dLat = (lat2 - lat1) * (Math.PI / 180);
            var dLon = (lon2 - lon1) * (Math.PI / 180);
            var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                    Math.cos(lat1 * (Math.PI / 180)) * Math.cos(lat2 * (Math.PI / 180)) *
                    Math.sin(dLon / 2) * Math.sin(dLon / 2);
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }
    </script>
</body>
</html>
