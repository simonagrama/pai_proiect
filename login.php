<?php
// ===================================================
// LOGICA PHP (PROCESARE ȘI VALIDARE)
// ===================================================

session_start();
require_once "config.php";

// Redirecționează utilizatorul autentificat
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: google_maps.php");
    exit;
}

// Inițializare variabile pentru erori și mesaje
$username = ""; 
$username_err = ""; 
$password_err = ""; 
$general_err = "";
$success_msg = "";

// ---------------------------------------------------
// A. LOGICĂ DE AUTENTIFICARE (LOGIN)
// ---------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    
    // 1. Validare
    if (empty(trim($_POST["user"]))) {
        $username_err = "Introdu un nume de utilizator.";
    } else {
        $username = trim($_POST["user"]);
    }
    
    if (empty(trim($_POST["password"]))) {
        $password_err = "Introdu parola.";
    } else {
        $password = trim($_POST["password"]);
    }
    
    // 2. Procesare Login
    if (empty($username_err) && empty($password_err)) {
        
        $sql = "SELECT ID, user, password FROM users WHERE user = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $param_username);
            $param_username = $username;
            
            if ($stmt->execute()) {
                $stmt->store_result();
                
                if ($stmt->num_rows == 1) {
                    // Utilizatorul există, preia hash-ul parolei
                    $stmt->bind_result($id, $user_db, $hashed_password);
                    if ($stmt->fetch()) {
                        
                        // *** VERIFICAREA CRITICĂ A PAROLEI ***
                        if (password_verify($password, $hashed_password)) { 
                            // Parolă corectă: Sesiune și redirecționare
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["user"] = $user_db; // Folosim user_db pentru a fi siguri
                            
                            header("Location: google_maps.php");
                            exit;
                        } else {
                            $general_err = "Nume de utilizator sau parolă incorectă.";
                        }
                    }
                } else {
                    $general_err = "Nume de utilizator sau parolă incorectă.";
                }
            } else {
                $general_err = "Eroare la baza de date. Te rugăm să încerci din nou.";
            }
            $stmt->close();
        }
    }
}

// ---------------------------------------------------
// B. LOGICĂ DE ÎNREGISTRARE (REGISTER)
// ---------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    
    $reg_user = trim($_POST["reg_user"]);
    $reg_pass = trim($_POST["reg_pass"]);
    
    if (empty($reg_user) || empty($reg_pass)) {
        // Păstrăm `$general_err` pentru erorile simple de validare
        $general_err = "Ambele câmpuri pentru înregistrare sunt obligatorii."; 
    } else {
        // 1. Verifică unicitatea
        $sql = "SELECT ID FROM users WHERE user = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $param_reg_user);
            $param_reg_user = $reg_user;
            
            if ($stmt->execute()) {
                $stmt->store_result();
                
                if ($stmt->num_rows == 1) {
                    // ** CAZUL CERUT: Nume de utilizator duplicat **
                    $_SESSION['popup_message'] = "Numele de utilizator '{$reg_user}' este deja folosit. Alegeți alt nume.";
                    $stmt->close();
                    $conn->close();
                    header("Location: login.php");
                    exit;
                    
                } else {
                    // 2. Înregistrare efectivă
                    $sql = "INSERT INTO users (user, password) VALUES (?, ?)";
                    if ($stmt = $conn->prepare($sql)) {
                        $stmt->bind_param("ss", $param_reg_user, $param_reg_pass);
                        
                        // *** CRIPTAREA PAROLEI ***
                        $param_reg_pass = password_hash($reg_pass, PASSWORD_DEFAULT); 
                        
                        if ($stmt->execute()) {
                            // ** CAZUL DE SUCCES (Afișat tot ca pop-up) **
                            $_SESSION['popup_message'] = "Înregistrarea a fost efectuată cu succes! Te poți autentifica acum.";
                            $stmt->close();
                            $conn->close();
                            header("Location: login.php");
                            exit;
                            
                        } else {
                            $general_err = "Eroare la înregistrare. Încearcă din nou.";
                        }
                    }
                }
            }
            $stmt->close();
        }
    }
}

$conn->close();

// ---------------------------------------------------
// AFIȘARE VIZUALIZARE
// ---------------------------------------------------
require_once "login_view.php";
?>