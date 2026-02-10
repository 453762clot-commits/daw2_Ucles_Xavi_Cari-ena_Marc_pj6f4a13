<?php
require_once '../config/sessio.php';
require_once '../config/db.php';
requerir_treballador();

use Dompdf\Dompdf;
use Dompdf\Options;

// Si es demana el PDF
if (isset($_GET['pdf'])) {
    require_once '../vendor/autoload.php';

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);

    $sql = "SELECT id_producte, nom_producte, preu_producte FROM Productes";
    $resultat = $connexio->query($sql);

    $html = '
    <html>
    <head>
        <style>
            body { font-family: sans-serif; }
            h1 { color: #10b981; text-align: center; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
            th { background-color: #f0fdf4; color: #065f46; }
            .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
            .btn-tornar { display: block; width: 150px; margin: 20px auto; padding: 10px; background: #eee; text-align: center; text-decoration: none; color: #333; border-radius: 5px; }
        </style>
    </head>
    <body>
        <h1>Catàleg de Productes - Empresa G9</h1>
        <table>
            <thead>
                <tr>
                    <th>Codi Referència</th>
                    <th>Nom del Producte</th>
                    <th>Preu Unitari</th>
                </tr>
            </thead>
            <tbody>';
    
    while ($fila = $resultat->fetch_assoc()) {
        $html .= '<tr>
            <td>' . str_pad($fila['id_producte'], 6, '0', STR_PAD_LEFT) . '</td>
            <td>' . htmlspecialchars($fila['nom_producte']) . '</td>
            <td>' . number_format($fila['preu_producte'], 2, ',', '.') . ' €</td>
        </tr>';
    }

    $html .= '
            </tbody>
        </table>
        <div class="footer">
            <p>Aquest document és un extracte oficial del catàleg vigent.</p>
            <p><a href="https://localhost/dashboard_treballador.php" class="btn-tornar">Tornar al Dashboard</a></p>
        </div>
    </body>
    </html>';

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("cataleg_productes.pdf", array("Attachment" => false));
    exit();
}

// Vista normal HTML
$sql = "SELECT id_producte, nom_producte, preu_producte FROM Productes";
$resultat = $connexio->query($sql);
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Llista Productes - Empresa</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
    <?php include '../components/header.php'; ?>

    <main class="contenidor">
        <div class="vidre">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2>Catàleg de Productes</h2>
                <a href="llista_productes.php?pdf=1" target="_blank" class="btn btn-primary" style="background-color: var(--accent);">Generar PDF</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producte</th>
                        <th>Preu</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = $resultat->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo str_pad($fila['id_producte'], 6, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo htmlspecialchars($fila['nom_producte']); ?></td>
                            <td><?php echo number_format($fila['preu_producte'], 2, ',', '.'); ?> €</td>
                            <td>
                                <a href="consulta_producte.php?id=<?php echo $fila['id_producte']; ?>" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Fitxa PDF</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <div style="margin-top: 2rem;">
                <a href="/dashboard_treballador.php" class="btn btn-outline">Tornar al Dashboard</a>
            </div>
        </div>
    </main>
</body>
</html>
