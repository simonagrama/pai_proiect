<?php
// Initializează sesiunea
session_start();
 
// Șterge toate variabilele sesiunii
$_SESSION = array();
 
// Distruge sesiunea
session_destroy();
 
// Redirecționează utilizatorul la pagina de login
header("location: login.php");
exit;
?>