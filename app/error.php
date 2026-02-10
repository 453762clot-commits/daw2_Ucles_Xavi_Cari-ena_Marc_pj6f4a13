<?php
session_start();
$tipus = isset($_GET['tipus']) ? $_GET['tipus'] : 'generic';
$element = isset($_GET['element']) ? $_GET['element'] : 'recurs';

$titol = "Error en l'Aplicació";
$missatge = "S'ha produït un error inesperat.";

if ($tipus == 'autoritzacio') {
    $titol = "Accés Denegat";
    $missatge = "No tens els permisos necessaris per accedir a aquesta secció de l'aplicació.";
} elseif ($tipus == 'no_trobat') {
    $titol = "No S'ha Trobat";
    $missatge = "L'element ($element) que estàs buscant no existeix a la nostra base de dades.";
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titol; ?> - Empresa G9</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body style="justify-content: center; align-items: center;">
    <main class="contenidor" style="max-width: 500px;">
        <div class="vidre" style="text-align: center;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">⚠️</div>
            <h1 style="color: var(--error);"><?php echo $titol; ?></h1>
            <p style="color: var(--text-muted); margin-bottom: 2rem;"><?php echo $missatge; ?></p>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <button onclick="window.history.back()" class="btn btn-outline">Tornar enrere</button>
                <a href="/logout.php" class="btn btn-primary" style="background-color: var(--error);">Tancar Sessió (Logout)</a>
                <a href="/index.php" class="btn btn-outline">Anar a l'Inici</a>
            </div>
        </div>
    </main>
</body>
</html>
