<?php
// Configuració de la base de dades
$servidor = "db"; 
$usuari = "usuari_empresa";
$contrasenya = "Empresa2026!";
$base_dades = "Empresa";

// Configurar MySQLi perquè no llanci excepcions fatals per defecte (per gestionar-les nosaltres)
mysqli_report(MYSQLI_REPORT_OFF);

// Intent de connexió
$connexio = @new mysqli($servidor, $usuari, $contrasenya, $base_dades);

// Comprovació de la connexió
if ($connexio->connect_error) {
    // Si la connexió falla (ex: MySQL encara arrencant)
    die("<div style='font-family:sans-serif; padding:2rem; text-align:center;'>
            <h2 style='color:#ef4444;'>⚠️ El sistema s'està inicialitzant</h2>
            <p>La base de dades encara no accepta connexions. Prova de <b>recarregar la pàgina (F5)</b> en 10-15 segons.</p>
            <p style='font-size:0.8rem; color:#666;'>Error: " . $connexio->connect_error . "</p>
         </div>");
}

// Establir el conjunt de caràcters a utf8
$connexio->set_charset("utf8mb4");

/**
 * Funció per sanejar les dades d'entrada
 */
function sanejar_entrada($dada) {
    global $connexio;
    return $connexio->real_escape_string(trim($dada));
}
?>
