<?php
// cv.php

session_start();

// Asigură-te că utilizatorul este autentificat
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$username = htmlspecialchars($_SESSION['user']);

// LOGICA DE SELECTARE A LIMBII (RĂMÂNE NESHIMBATĂ)
$current_lang = 'ro'; 
if (isset($_GET['lang'])) {
    $requested_lang = strtolower($_GET['lang']);
    if ($requested_lang === 'en' || $requested_lang === 'ro') {
        $current_lang = $requested_lang;
    }
}
$cv_file = './PDF_documente/cv_' . $current_lang . '.pdf'; 

$titles = [
    'ro' => ['page' => 'CV-ul Meu', 'view' => 'Vizualizare CV', 'back' => 'Revino la Hartă', 'download' => 'aici'],
    'en' => ['page' => 'My Resume/CV', 'view' => 'CV View', 'back' => 'Go back to Map', 'download' => 'here']
];
$text = $titles[$current_lang];

?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $text['page']; ?> | <?php echo $username; ?></title>
    <style>
        /* === STILURI OPTIMIZATE PENTRU VIZUALIZARE FULL-SCREEN CV === */
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; display: flex; flex-direction: column; height: 100vh; }
        header { background-color: #333; color: white; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; font-size: 1.5em; }
        header a { color: #f90; text-decoration: none; font-weight: bold; padding: 5px 10px; border: 1px solid #f90; border-radius: 4px; }
        
        /* Containerul principal care va ocupa restul spațiului */
        .main-content {
            display: flex;
            flex-direction: column;
            flex-grow: 1; /* Permite acestui container să ocupe spațiul rămas */
            overflow: auto; /* Permite scroll în interiorul acestui container dacă e nevoie */
        }

        /* Panoul de control (Link Înapoi & Selector Limbă) */
        .control-panel { 
            padding: 10px 20px; /* Adaugă padding la marginea panoului, nu la CV */
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            background-color: #f4f4f4; /* Un fundal ușor pentru a separa vizual */
            flex-shrink: 0;
        }

        /* Link-ul de revenire (Buton la stânga) */
        .back-link { 
            padding: 8px 12px; 
            background-color: #007bff; 
            color: white; 
            border-radius: 5px; 
            text-decoration: none; 
            display: inline-block; 
            font-weight: bold;
        }
        .back-link:hover { 
            background-color: #0056b3; 
        }

        /* Selector de limbă la dreapta */
        .lang-selector a { 
            padding: 5px 10px; 
            border: 1px solid #ccc; 
            text-decoration: none; 
            color: #333; 
            border-radius: 3px;
            margin-left: 5px; 
        }
        .lang-selector a.selected { 
            background-color: #d0d0d0; 
            font-weight: bold; 
        }

        /* Containerul CV (care ține iframe-ul) */
        .cv-container { 
            flex-grow: 1; /* Ocupă tot spațiul rămas */
            border: none;
            margin: 0;
            padding: 0;
        }
        
        /* Stilul IFRAME-ului */
        .cv-container iframe {
            width: 100%; 
            height: 100%; 
            border: none; /* Elimină bordura iframe-ului */
            display: block;
        }

        .control-panel { 
    margin-bottom: 20px; 
    display: flex; /* ESTE ESENȚIAL! */
    justify-content: space-between; /* Forțează primul element la stânga și ultimul la dreapta */
    align-items: center; 
}
    </style>
</head>
<body>
    <header>
        <h1><?php echo $text['page']; ?> (<?php echo strtoupper($current_lang); ?>)</h1>
        <a href="logout.php">Logout</a>
    </header>

    <div class="main-content">
        <div class="control-panel">
            <a href="google_maps.php" class="back-link">← <?php echo $text['back']; ?></a>
            
            <div class="lang-selector">
                <a href="cv.php?lang=ro" class="<?php echo ($current_lang === 'ro') ? 'selected' : ''; ?>">Română</a>
                <a href="cv.php?lang=en" class="<?php echo ($current_lang === 'en') ? 'selected' : ''; ?>">English</a>
            </div>
        </div>
        
        <?php if (file_exists($cv_file)): ?>
            <div class="cv-container">
                <iframe src="<?php echo $cv_file; ?>">
                    <p>Browserul tău nu suportă vizualizarea PDF în linie. Poți descărca CV-ul <a href="<?php echo $cv_file; ?>"><?php echo $text['download']; ?></a>.</p>
                </iframe>
            </div>
        <?php else: ?>
            <div style="padding: 20px; color: red;">
                <p>Fișierul CV (<?php echo $cv_file; ?>) nu a fost găsit în director.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>