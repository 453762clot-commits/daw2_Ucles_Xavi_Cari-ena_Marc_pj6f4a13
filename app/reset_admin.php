<?php
require_once 'config/db.php';

$nova_pass = 'Admin123!';
$hash = password_hash($nova_pass, PASSWORD_DEFAULT);

$sql = "UPDATE Treballadors SET contrasenya = ? WHERE nom_usuari = 'admin1'";
$stmt = $connexio->prepare($sql);
$stmt->bind_param("s", $hash);

if ($stmt->execute()) {
    echo "<h2>✅ Contrasenya d'admin actualitzada correctament</h2>";
    echo "<p>Usuari: <b>admin1</b></p>";
    echo "<p>Contrasenya: <b>Admin123!</b></p>";
    echo "<br><a href='login.php'>Anar al Login</a>";
} else {
    echo "❌ Error actualitzant la contrasenya: " . $connexio->error;
}
?>
