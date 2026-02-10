<?php
require_once '../config/sessio.php';
require_once '../config/db.php';
requerir_admin();

$missatge = "";
$tipus_missatge = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuari = sanejar_entrada($_POST['usuari']);
    $id_numeric = sanejar_entrada($_POST['id_numeric']);
    $nom_cognoms = sanejar_entrada($_POST['nom_cognoms']);
    $tipus = sanejar_entrada($_POST['tipus']);
    $adreca = sanejar_entrada($_POST['adreca']);
    $email = sanejar_entrada($_POST['email']);
    $telefon = sanejar_entrada($_POST['telefon']);
    $password = $_POST['password'];

    // Validacions
    if (empty($usuari) || empty($id_numeric) || empty($nom_cognoms) || empty($password) || empty($adreca) || empty($email) || empty($telefon)) {
        $missatge = "Tots els camps són obligatoris.";
        $tipus_missatge = "error";

    } elseif (strlen($id_numeric) !== 4 || !is_numeric($id_numeric)) {
        $missatge = "L'ID ha de ser un número de 4 dígits.";
        $tipus_missatge = "error";
    } elseif (strlen($password) < 8 || !preg_match("/[A-Z]/", $password) || !preg_match("/[a-z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $missatge = "La contrasenya ha de tenir almenys 8 caràcters, una majúscula, una minúscula i un número.";
        $tipus_missatge = "error";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO Treballadors (id_numeric, nom_usuari, contrasenya, tipus, nom_cognoms, adreca_fisica, correu_electronic, telefon) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $connexio->prepare($sql);
        $stmt->bind_param("isssssss", $id_numeric, $usuari, $hash, $tipus, $nom_cognoms, $adreca, $email, $telefon);
        
        if ($stmt->execute()) {
            $missatge = "Treballador creat correctament.";
            $tipus_missatge = "exit";
        } else {
            $missatge = "Error en crear el treballador: " . $connexio->error;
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
    <title>Nou Treballador - Empresa</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
    <?php include '../components/header.php'; ?>

    <main class="contenidor">
        <div class="vidre" style="max-width: 800px; margin: 0 auto;">
            <h2>Crear Nou Treballador</h2>
            
            <?php if ($missatge): ?>
                <div class="alerta alerta-<?php echo $tipus_missatge; ?>"><?php echo $missatge; ?></div>
            <?php endif; ?>

            <form action="crear_treballador.php" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="grup-input">
                        <label for="id_numeric">ID Numèric (4 dígits)</label>
                        <input type="text" id="id_numeric" name="id_numeric" maxlength="4" placeholder="Ex: 1234" required>
                    </div>
                    <div class="grup-input">
                        <label for="usuari">Nom d'Usuari</label>
                        <input type="text" id="usuari" name="usuari" placeholder="Ex: joan99" required>
                    </div>
                    <div class="grup-input">
                        <label for="nom_cognoms">Nom i Cognoms</label>
                        <input type="text" id="nom_cognoms" name="nom_cognoms" required>
                    </div>
                    <div class="grup-input">
                        <label for="tipus">Tipus d'Usuari</label>
                        <select id="tipus" name="tipus" required>
                            <option value="treballador">Treballador</option>
                            <option value="administrador">Administrador</option>
                        </select>
                    </div>
                    <div class="grup-input">
                        <label for="email">Correu Electrònic</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="grup-input">
                        <label for="telefon">Telèfon de Contacte</label>
                        <input type="text" id="telefon" name="telefon" required>
                    </div>
                    <div class="grup-input" style="grid-column: span 2;">
                        <label for="adreca">Adreça Física</label>
                        <input type="text" id="adreca" name="adreca" required>
                    </div>
                    <div class="grup-input" style="grid-column: span 2;">
                        <label for="password">Contrasenya (Majúscula, minúscula, número, min 8 caràcters)</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                </div>

                <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Desar Treballador</button>
                    <a href="/dashboard_admin.php" class="btn btn-outline">Tornar al Dashboard</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
