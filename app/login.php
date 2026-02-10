<?php
require_once 'config/sessio.php';
require_once 'config/db.php';

$missatge = "";
$tipus_missatge = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuari = sanejar_entrada($_POST['usuari']);
    $contrasenya = $_POST['contrasenya'];

    // Cercar usuari (Ara busquem tant a Taula de Treballadors que inclou clients)
    $stmt = $connexio->prepare("SELECT id_numeric, nom_usuari, contrasenya, tipus, nom_cognoms FROM Treballadors WHERE nom_usuari = ?");
    $stmt->bind_param("s", $usuari);
    $stmt->execute();
    $resultat = $stmt->get_result();

    if ($resultat->num_rows === 1) {
        $dades = $resultat->fetch_assoc();
        if (password_verify($contrasenya, $dades['contrasenya'])) {
            // Login correcte
            $_SESSION['usuari_id'] = $dades['id_numeric'];
            $_SESSION['usuari_login'] = $dades['nom_usuari'];
            $_SESSION['usuari_nom'] = $dades['nom_cognoms'];
            $_SESSION['usuari_tipus'] = $dades['tipus'];

            // Redirigir segons tipus
            if ($dades['tipus'] == 'administrador') {
                header("Location: dashboard_admin.php");
            } elseif ($dades['tipus'] == 'treballador') {
                header("Location: dashboard_treballador.php");
            } else {
                header("Location: dashboard_client.php");
            }
            exit();
        } else {
            $missatge = "Contrasenya incorrecta.";
            $tipus_missatge = "error";
        }
    } else {
        $missatge = "L'usuari no existeix.";
        $tipus_missatge = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accés - G9 Hostaleria</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body class="fons-animat">
    <main class="contenidor-login">
        <div class="vidre card-login">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h1 style="color: var(--accent); margin-bottom: 0.5rem;">G9 Hostaleria</h1>
                <p style="color: var(--text-muted);">Accés a la plataforma de gestió i botiga</p>
            </div>

            <?php if ($missatge): ?>
                <div class="alerta alerta-<?php echo $tipus_missatge; ?>"><?php echo $missatge; ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="grup-input">
                    <label for="usuari">Nom d'Usuari</label>
                    <input type="text" id="usuari" name="usuari" required autofocus>
                </div>
                <div class="grup-input">
                    <label for="contrasenya">Contrasenya</label>
                    <input type="password" id="contrasenya" name="contrasenya" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-weight: 700;">Iniciar Sessió</button>
            </form>

            <div style="text-align: center; margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 1.5rem;">
                <p style="color: var(--text-muted); font-size: 0.9rem;">No ets client encara?</p>
                <a href="registre.php" style="color: var(--accent); font-weight: 600; text-decoration: none;">Crear un compte nou</a>
            </div>
            
            <div style="text-align: center; margin-top: 1rem;">
                <a href="index.php" class="btn-tornar" style="font-size: 0.8rem;">Tornar a l'inici</a>
            </div>
        </div>
    </main>
</body>
</html>
