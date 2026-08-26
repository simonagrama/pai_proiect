<?php
// ===================================================
// 1. VERIFICARE SESIUNE ȘI SECURITATE
// ===================================================

session_start();

// Dacă utilizatorul NU este autentificat, îl trimite la pagina de login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$username = htmlspecialchars($_SESSION["user"]);

// Include fișierul de configurare
require_once "config.php";

$points_array = [];

// ===================================================
// 2. PRELUAREA DATELOR DIN BAZA DE DATE (tabela 'points')
// ===================================================

$sql = "SELECT lat, `longi`, description FROM points"; 

if ($result = $conn->query($sql)) {
    
    if ($result->num_rows > 0) {
        
        while($row = $result->fetch_assoc()) {
            // Adaugă fiecare punct în array-ul PHP
            $points_array[] = [
                'lat' => (float)$row['lat'], 
                'lng' => (float)$row['longi'], // Leaflet folosește convenția 'lat', 'lng'
                'desc' => $row['description']
            ];
        }
    } else {
        $error_message = "Nu au fost găsite puncte în baza de date.";
    }
    
    $result->free();
} else {
    $error_message = "Eroare la execuția interogării SQL: " . $conn->error;
}

$conn->close();

// Converteste array-ul PHP în format JSON pentru a fi citit de JavaScript
$points_json = json_encode($points_array);


// ---------------------------------------------------
// 3. AFIȘARE VIZUALIZARE
// ---------------------------------------------------
require_once "maps_view.php"; // Vom folosi maps_view.php ca fișier de vizualizare
?>