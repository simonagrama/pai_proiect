<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Harta Punctelor (Leaflet) | <?php echo $username; ?></title>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; display: flex; flex-direction: column; height: 100vh; }
        header { background-color: #333; color: white; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; font-size: 1.5em; }
        header a { color: #f90; text-decoration: none; font-weight: bold; padding: 5px 10px; border: 1px solid #f90; border-radius: 4px; }
        #map { flex-grow: 1; height: 100%; } /* Containerul hărții trebuie să aibă o înălțime definită */
        .logout-link:hover { background-color: #f90; color: #333; }
        .cv-link:hover { background-color: #f90; color: #333; }
        .proiecte-link:hover { background-color: #f90; color: #333; }
        .error-msg { color: red; text-align: center; padding: 20px; }
    </style>
</head>
<body>
    <header>
        <h1>Bine ai venit, <?php echo $username; ?>!</h1>
        <a href="cv.php" class="header-link">CV</a>
        <a href="proiecte.php" class="header-link">Proiecte</a>
        <a href="logout.php" class="logout-link">Logout</a>
    </header>

    <?php 
    if (isset($error_message)) {
        echo '<div class="error-msg">' . htmlspecialchars($error_message) . '</div>';
    }
    ?>

    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    </script>

    <script>
        // Preluăm datele JSON din PHP și le parsăm în JavaScript
        const locations = <?php echo $points_json; ?>;
        
        let map;

        function initLeafletMap() {
            // 1. Găsește centrul hărții (folosind primul punct sau o poziție implicită)
            let centerLat = 45.943; // Centru implicit (România)
            let centerLng = 24.967;
            let zoomLevel = 6;
            
            if (locations.length > 0) {
                centerLat = locations[0].lat;
                centerLng = locations[0].lng;
                zoomLevel = 7;
            }

            // 2. Inițializează harta
            map = L.map('map').setView([centerLat, centerLng], zoomLevel);

            // 3. Adaugă layer-ul (stratul) de la OpenStreetMap (harta efectivă)
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            // 4. Adaugă markerele
            locations.forEach((point) => {
                const marker = L.marker([point.lat, point.lng]).addTo(map);

                // Adaugă un popup (bulă de informații)
                marker.bindPopup(
                    `<h3>${point.desc}</h3>Lat: ${point.lat}<br>Longi: ${point.lng}`
                );
            });
        }

        // Pornim funcția de inițializare
        initLeafletMap();
    </script>
</body>
</html>