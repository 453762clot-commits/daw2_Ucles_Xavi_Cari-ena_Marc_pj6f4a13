<?php
require_once 'config/db.php';
require_once 'config/sessio.php';

$missatge = "";
$tipus_missatge = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_usuari = sanejar_entrada($_POST['nom_usuari']);
    $contrasenya = $_POST['contrasenya'];
    $confirmar_pass = $_POST['confirmar_pass'];
    $nom_cognoms = sanejar_entrada($_POST['nom_cognoms']);
    $correu = sanejar_entrada($_POST['correu']);
    $telefon = sanejar_entrada($_POST['telefon']);
    $adreca = sanejar_entrada($_POST['adreca']);

    // Validacions bàsiques
    if (empty($nom_usuari) || empty($contrasenya) || empty($nom_cognoms) || empty($correu)) {
        $missatge = "Tots els camps marcats són obligatoris.";
        $tipus_missatge = "error";
    } elseif ($contrasenya !== $confirmar_pass) {
        $missatge = "Les contrasenyes no coincideixen.";
        $tipus_missatge = "error";
    } elseif (strlen($contrasenya) < 8) {
        $missatge = "La contrasenya ha de tenir almenys 8 caràcters.";
        $tipus_missatge = "error";
    } else {
        // Generar ID aleatori de 4 dígits per al client
        $id_numeric = rand(2000, 8999);
        $pass_hash = password_hash($contrasenya, PASSWORD_DEFAULT);
        $tipus = 'client';

        $sql = "INSERT INTO Treballadors (id_numeric, nom_usuari, contrasenya, tipus, nom_cognoms, adreca_fisica, correu_electronic, telefon) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $connexio->prepare($sql);
        $stmt->bind_param("isssssss", $id_numeric, $nom_usuari, $pass_hash, $tipus, $nom_cognoms, $adreca, $correu, $telefon);

        if ($stmt->execute()) {
            $missatge = "Compte creat correctament! Ja pots iniciar sessió.";
            $tipus_missatge = "exit";
        } else {
            if ($connexio->errno == 1062) {
                $missatge = "Aquest nom d'usuari o correu ja existeix.";
            } else {
                $missatge = "Error al crear el compte. Intenta-ho de nou.";
            }
            $tipus_missatge = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Compte - Empresa G9</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body class="fons-animat">
    <main class="contenidor-login">
        <div class="vidre card-login">
            <h2 style="text-align: center; margin-bottom: 2rem;">Uneix-te a Empresa G9</h2>
            
            <?php if ($missatge): ?>
                <div class="alerta alerta-<?php echo $tipus_missatge; ?>"><?php echo $missatge; ?></div>
            <?php endif; ?>

            <form action="registre.php" method="POST">
                <div class="grup-input" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label for="nom_usuari">Nom d'Usuari*</label>
                        <input type="text" id="nom_usuari" name="nom_usuari" placeholder="Ex: joan99" required>
                    </div>
                    <div>
                        <label for="nom_cognoms">Nom i Cognoms*</label>
                        <input type="text" id="nom_cognoms" name="nom_cognoms" placeholder="Joan Pou" required>
                    </div>
                </div>

                <div class="grup-input">
                    <label for="correu">Correu Electrònic*</label>
                    <input type="email" id="correu" name="correu" placeholder="joan@exemple.com" required>
                </div>

                <div class="grup-input" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label for="contrasenya">Contrasenya*</label>
                        <input type="password" id="contrasenya" name="contrasenya" required>
                    </div>
                    <div>
                        <label for="confirmar_pass">Confirmar*</label>
                        <input type="password" id="confirmar_pass" name="confirmar_pass" required>
                    </div>
                </div>

                <div class="grup-input">
                    <label for="telefon">Telèfon</label>
                    <input type="text" id="telefon" name="telefon">
                </div>

                <div class="grup-input">
                    <label for="adreca">Adreça de lliurament</label>
                    <input type="text" id="adreca" name="adreca">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; margin-top: 1rem;">Registrar-me</button>
            </form>

            <div style="text-align: center; margin-top: 2rem;">
                <p>Ja tens un compte? <a href="login.php" style="color: var(--accent); font-weight: 600;">Inicia sessió aquí</a></p>
                <a href="index.php" class="btn-tornar" style="display: inline-block; margin-top: 1rem;">Tornar a l'inici</a>
            </div>
        </div>
    </main>
</body>
</html>
