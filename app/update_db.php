<?php
require_once 'config/db.php';

$sql = "ALTER TABLE Treballadors MODIFY nom_usuari VARCHAR(50) NOT NULL UNIQUE";

if ($connexio->query($sql)) {
    echo "<h2>✅ Base de dades actualitzada</h2>";
    echo "<p>El camp <b>nom_usuari</b> ara permet fins a 50 caràcters.</p>";
    echo "<br><a href='admin/modificar_treballador.php'>Tornar a modificar</a>";
} else {
    echo "❌ Error actualitzant la base de dades: " . $connexio->error;
}
?>
