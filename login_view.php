<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Login & Register - PAI</title>
    <style>
        /* Stiluri CSS */
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: flex-start; gap: 40px; padding-top: 50px; background-color: #f4f4f4; }
        .wrapper { width: 350px; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); background-color: white; }
        h2 { text-align: center; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input[type="text"], .form-group input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .help-block { color: red; font-size: 0.9em; margin-top: 5px; }
        .success-block { color: green; font-weight: bold; text-align: center; margin-bottom: 15px; }
        .error-block { color: red; font-weight: bold; text-align: center; margin-bottom: 15px; }
        .btn { display: inline-block; width: 100%; padding: 10px; border: none; border-radius: 4px; color: white; cursor: pointer; text-align: center; }
        .btn-login { background-color: #007bff; }
        .btn-register { background-color: #28a745; margin-top: 10px; }
    </style>
</head>
<body>

    <div class="wrapper">
        <h2>Autentificare (Login) 🔑</h2>
        
        <?php 
        // Afișează mesaje generale (definite în login.php)
        if (!empty($general_err)) {
            echo '<div class="error-block">' . $general_err . '</div>';
        }
        if (!empty($success_msg)) {
            echo '<div class="success-block">' . $success_msg . '</div>';
        }
        ?>

        <form action="login.php" method="post">
            <input type="hidden" name="login" value="1">
            
            <div class="form-group <?php echo (!empty($username_err)) ? 'has-error' : ''; ?>">
                <label for="login_user">Username:</label>
                <input type="text" name="user" id="login_user" value="<?php echo htmlspecialchars($username); ?>">
                <span class="help-block"><?php echo $username_err; ?></span>
            </div>
            
            <div class="form-group">
                <label for="login_pass">Parolă:</label>
                <input type="password" name="password" id="login_pass">
            </div>
            
            <div class="form-group">
                <input type="submit" class="btn btn-login" value="Login">
            </div>
        </form>
    </div>

    <div class="wrapper">
        <h2>Înregistrare (Register) 📝</h2>
        
        <form action="login.php" method="post">
            <input type="hidden" name="register" value="1">
            
            <div class="form-group">
                <label for="reg_user">Username nou:</label>
                <input type="text" name="reg_user" id="reg_user">
            </div>
            
            <div class="form-group">
                <label for="reg_pass">Parolă nouă:</label>
                <input type="password" name="reg_pass" id="reg_pass">
            </div>
            
            <div class="form-group">
                <input type="submit" class="btn btn-register" value="Înregistrare">
            </div>
        </form>
    </div>
</body>

<script>
<?php
// Verifică dacă a fost setat un mesaj de pop-up în sesiunea din login.php
if (isset($_SESSION['popup_message'])) {
    
    // Preluăm mesajul și îl codificăm ca JSON pentru a fi în siguranță în JavaScript
    $js_message = json_encode($_SESSION['popup_message']);
    
    // Afișează pop-up-ul (alert)
    echo "alert($js_message);";
    
    // Șterge mesajul din sesiune imediat după afișare, pentru a preveni re-afisarea la refresh
    unset($_SESSION['popup_message']);
}
?>
</script>

</html>