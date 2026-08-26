<?php
// proiecte.php

session_start();
require_once "config.php";

// Asigură-te că utilizatorul este autentificat
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$username = htmlspecialchars($_SESSION['user']);

// Array-ul de proiecte cu link-uri
$projects = [
    [
        'title' => 'Proiect Anul 1 Semestrul 1 PCLP: Joc X și 0',
        'image' => './imagini/x si 0.png', 
        'link' => './PDF_documente/Proiect x si 0.zip', 
        'description' => 'Folosirea unui limbaj de programare cu temetica unui joc.'
    ],
    [
        'title' => 'Proiect Anul 2 Semestrul 1 Informatică Aplicată II: Proiect Arduino - Boxă portabilă',
        'image' => './imagini/arduino.png', // Folosește o imagine reală aici
        'link' => './PDF_documente/Proiect InfoAp2.pdf', // Folosește un fișier PDF real aici
        'description' => 'Proiect cu Arduino cu libera alegere a temei.'
    ],
    [
        'title' => 'Proiect Anul 2 Semestrul 2 Practică în domeniu: Sursă de alimentare liniară variabilă',
        'image' => './imagini/practica.png', // Folosește o imagine reală aici
        'link' => './PDF_documente/Proiect practică în domeniu.pdf', // Folosește un fișier PDF real aici
        'description' => 'Parcurgerea în linii mari ale etapelor de dezvoltare ale unui proiect, de la preluarea unei teme și înțelegerea constrângerilor, până la implementarea fizică a
temei și documentarea etapelor parcurse.'
    ],
    [
        'title' => 'Proiect Anul 3 Semestrul 1 Microcontrolere: Pizza Vending Machine',
        'image' => './imagini/micro.png', 
        'link' => './PDF_documente/Documentatie_Proiect_Mic_Actualizat.pdf', 
        'description' => 'Proiect în limbajul de asamblare x86.'
    ],
    [
        'title' => 'Proiect Anul 3 Semestrul 1 Inginerie Audio (partea 1)',
        'image' => './imagini/ia1.png', // Folosește o imagine reală aici
        'link' => './PDF_documente/GRAMA_SIMONA_4LF622.pdf', // Folosește un fișier PDF real aici
        'description' => 'Proiect în SPICE. Proiectarea unui sistem analogic de prelucrare a semnalelor de audiofrecvență.'
    ],
    [
        'title' => 'Proiect Anul 3 Semestrul 1 Inginerie Audio (partea 2)',
        'image' => './imagini/ia2.png', // Folosește o imagine reală aici
        'link' => './PDF_documente/IA2 Proiect etapa 4 Grama Simona 4LF622 (1).pdf', // Folosește un fișier PDF real aici
        'description' => 'Proiect în Proteus Professional. Proiectarea unui circuit electronic destinat reglării digitale a intensităţii sonore în trepte şi
afișarea acestuia.'
    ],
    [
        'title' => 'Proiect Anul 3 Semestrul 2 Baze de date',
        'image' => './imagini/bd.png', 
        'link' => './PDF_documente/Baze de Date Whitepaper.pdf', 
        'description' => 'Folosirea aplicației software sqldeveloper64W și limbajului de programare PHP.'
    ],
    [
        'title' => 'Proiect Anul 3 Semestrul 2 Telefonie și sisteme de comutație a fluxurilor media: Proiect Radio Mobile Brasov-Araci (TSM)',
        'image' => './imagini/tsm.png', // Folosește o imagine reală aici
        'link' => './PDF_documente/Proiect_RadioMobile_Brasov-Araci.pdf', // Folosește un fișier PDF real aici
        'description' => 'Diagrama de desfășurare a unei hărți în Radio Mobile.'
    ]
];
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Proiecte | <?php echo $username; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; display: flex; flex-direction: column; height: 100vh; }
        header { background-color: #333; color: white; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; font-size: 1.5em; }
        header a { color: #f90; text-decoration: none; font-weight: bold; padding: 5px 10px; border: 1px solid #f90; border-radius: 4px; }
        .content { padding: 20px; max-width: 1000px; margin: 0 auto; }
        .project-card { border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .project-card h3 { color: #007bff; }
        .project-card img { max-width: 100%; height: auto; border-radius: 4px; margin-top: 10px; border: 1px solid #eee; }
        .link { display: inline-block; margin-top: 10px; padding: 8px 15px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; }
        .back-link { margin-bottom: 20px; padding: 10px 15px; background-color: #007bff; color: white; border-radius: 5px; text-decoration: none; display: inline-block; }
        .back-link:hover { background-color: #0056b3; }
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
        <h1>Proiectele Mele</h1>
        <a href="logout.php">Logout</a>
    </header>

    <div class="content">
        <a href="google_maps.php" class="back-link">← Revino la Hartă</a>

        <?php foreach ($projects as $project): ?>
            <div class="project-card">
                <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                <p><?php echo htmlspecialchars($project['description']); ?></p>

                <?php if (file_exists($project['image'])): ?>
                    <img src="<?php echo htmlspecialchars($project['image']); ?>" alt="Diagrama pentru <?php echo htmlspecialchars($project['title']); ?>">
                <?php else: ?>
                    <p style="color: orange;">[Placeholder pentru diagrama: **<?php echo htmlspecialchars($project['image']); ?>**]</p>
                <?php endif; ?>

                <?php if (file_exists($project['link'])): ?>
                    <a href="<?php echo htmlspecialchars($project['link']); ?>" target="_blank" class="link">Vezi Documentația</a>
                <?php else: ?>
                    <p style="color: red;">Fișierul PDF **<?php echo htmlspecialchars($project['link']); ?>** nu a fost găsit.</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>