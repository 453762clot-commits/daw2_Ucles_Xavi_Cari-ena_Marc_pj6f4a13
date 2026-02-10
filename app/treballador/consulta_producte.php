<?php
require_once '../config/sessio.php';
require_once '../config/db.php';
requerir_treballador();

$id_producte = isset($_GET['id']) ? sanejar_entrada($_GET['id']) : null;

if (!$id_producte) {
    header("Location: llista_productes.php");
    exit();
}

use Dompdf\Dompdf;
use Dompdf\Options;

// Cercar dades del producte
$sql = "SELECT * FROM Productes WHERE id_producte = ?";
$stmt = $connexio->prepare($sql);
$stmt->bind_param("i", $id_producte);
$stmt->execute();
$resultat = $stmt->get_result();

if ($resultat->num_rows === 0) {
    header("Location: ../error.php?tipus=no_trobat&element=producte");
    exit();
}

$producte = $resultat->fetch_assoc();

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
        .header { border-bottom: 2px solid #10b981; padding-bottom: 15px; margin-bottom: 30px; }
        .titol { color: #065f46; font-size: 26px; font-weight: bold; }
        .seccio { margin-top: 25px; font-size: 16px; }
        .etiqueta { font-weight: bold; color: #666; width: 180px; display: inline-block; }
        .info-caixa { background: #f0fdf4; border: 1px solid #bbf7d0; padding: 30px; border-radius: 12px; }
        .preu-gran { font-size: 32px; color: #10b981; font-weight: bold; margin-top: 20px; }
        .footer { margin-top: 60px; font-size: 11px; color: #6b7280; text-align: center; border-top: 1px solid #e5e7eb; padding-top: 20px; }
        .btn-tornar { display: block; width: 160px; margin: 30px auto; padding: 12px; background: #10b981; color: white; text-align: center; text-decoration: none; border-radius: 6px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="titol">Fitxa Tècnica de Producte</div>
        <div>Referència del Catàleg - Empresa G9</div>
    </div>

    <div class="info-caixa">
        <div class="seccio">
            <span class="etiqueta">Codi de Producte:</span>
            <span>' . str_pad($producte['id_producte'], 6, '0', STR_PAD_LEFT) . '</span>
        </div>
        <div class="seccio">
            <span class="etiqueta">Nom Comercial:</span>
            <span>' . htmlspecialchars($producte['nom_producte']) . '</span>
        </div>
        <div class="seccio">
            <span class="etiqueta">Preu de Venda:</span>
            <div class="preu-gran">' . number_format($producte['preu_producte'], 2, ',', '.') . ' €</div>
        </div>
    </div>

    <div class="footer">
        <p>Aquest document és una representació digital del catàleg.</p>
        <p>Generat el ' . date('d/m/Y H:i') . '</p>
        <p><a href="https://localhost/dashboard_treballador.php" class="btn-tornar">Tornar al Dashboard</a></p>
    </div>
</body>
</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("producte_" . $id_producte . ".pdf", array("Attachment" => false));
exit();
?>
