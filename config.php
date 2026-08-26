<?php
/* Date de conectare la baza de date */
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // Parola implicită pentru XAMPP/WAMP este goală
define('DB_NAME', 'pai_proiect'); // Numele bazei de date noi create

/* Încearcă să te conectezi la baza de date MySQL */
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verifică conexiunea
if($conn === false){
    die("ERROR: Nu s-a putut realiza conexiunea. " . $conn->connect_error);
}

// Setează setul de caractere la UTF-8
$conn->set_charset("utf8mb4");
?>