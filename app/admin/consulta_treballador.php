<?php
require_once '../config/sessio.php';
require_once '../config/db.php';
requerir_admin();

$id_numeric = isset($_GET['id']) ? sanejar_entrada($_GET['id']) : null;

if (!$id_numeric) {
    header("Location: llista_treballadors.php");
    exit();
}

use Dompdf\Dompdf;
use Dompdf\Options;

// Cercar dades del treballador
$sql = "SELECT * FROM Treballadors WHERE id_numeric = ?";
$stmt = $connexio->prepare($sql);
$stmt->bind_param("i", $id_numeric);
$stmt->execute();
$resultat = $stmt->get_result();

if ($resultat->num_rows === 0) {
    header("Location: ../error.php?tipus=no_trobat&element=treballador");
    exit();
}

$treballador = $resultat->fetch_assoc();

// Generar PDF amb DomPDF
require_once '../vendor/autoload.php';

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$html = '
<html>
<head>
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { border-bottom: 2px solid #6366f1; padding-bottom: 10px; margin-bottom: 20px; }
        .titol { color: #6366f1; font-size: 24px; font-weight: bold; }
        .seccio { margin-top: 20px; }
        .etiqueta { font-weight: bold; color: #666; width: 150px; display: inline-block; }
        .dada { display: inline-block; }
        .info-caixa { background: #f8fafc; border: 1px solid #e2e8f0; padding: 20px; border-radius: 8px; }
        .footer { margin-top: 50px; font-size: 10px; color: #94a3b8; text-align: center; }
        .btn-tornar { display: block; width: 150px; margin: 20px auto; padding: 10px; background: #6366f1; color: white; text-align: center; text-decoration: none; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="titol">Fitxa de Treballador</div>
        <div>Empresa G9 - Detalls Oficials</div>
    </div>

    <div class="info-caixa">
        <div class="seccio">
            <span class="etiqueta">ID Numèric:</span>
            <span class="dada">' . str_pad($treballador['id_numeric'], 4, '0', STR_PAD_LEFT) . '</span>
        </div>
        <div class="seccio">
            <span class="etiqueta">Nom d\'usuari:</span>
            <span class="dada">' . htmlspecialchars($treballador['nom_usuari']) . '</span>
        </div>
        <div class="seccio">
            <span class="etiqueta">Tipus d\'accés:</span>
            <span class="dada">' . ucfirst($treballador['tipus']) . '</span>
        </div>
        <div class="seccio">
            <span class="etiqueta">Nom i Cognoms:</span>
            <span class="dada">' . htmlspecialchars($treballador['nom_cognoms']) . '</span>
        </div>
        <div class="seccio">
            <span class="etiqueta">Correu:</span>
            <span class="dada">' . htmlspecialchars($treballador['correu_electronic']) . '</span>
        </div>
        <div class="seccio">
            <span class="etiqueta">Telèfon:</span>
            <span class="dada">' . htmlspecialchars($treballador['telefon']) . '</span>
        </div>
        <div class="seccio">
            <span class="etiqueta">Adreça:</span>
            <span class="dada">' . htmlspecialchars($treballador['adreca_fisica']) . '</span>
        </div>
    </div>

    <div class="footer">
        <p>Document generat el ' . date('d/m/Y H:i') . '</p>
        <p>Confidencial - Ús restrictiu per a Administradors.</p>
        <p><a href="https://localhost/dashboard_admin.php" class="btn-tornar">Tornar al Dashboard</a></p>
    </div>
</body>
</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("treballador_" . $id_numeric . ".pdf", array("Attachment" => false));
exit();
?>
