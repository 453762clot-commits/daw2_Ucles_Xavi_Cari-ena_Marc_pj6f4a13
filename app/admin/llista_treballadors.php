<?php
require_once '../config/sessio.php';
require_once '../config/db.php';
requerir_admin();

use Dompdf\Dompdf;
use Dompdf\Options;

// Si es demana el PDF
if (isset($_GET['pdf'])) {
    require_once '../vendor/autoload.php';

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);

    $sql = "SELECT id_numeric, nom_usuari, tipus, nom_cognoms, adreca_fisica, correu_electronic, telefon FROM Treballadors";
    $resultat = $connexio->query($sql);

    $html = '
    <html>
    <head>
        <style>
            body { font-family: sans-serif; }
            h1 { color: #6366f1; text-align: center; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #ddd; padding: 8px; font-size: 10px; }
            th { background-color: #f2f2f2; }
            .footer { margin-top: 30px; text-align: center; font-size: 12px; }
            .btn-tornar { display: block; width: 100px; margin: 20px auto; padding: 10px; background: #eee; text-align: center; text-decoration: none; color: #333; border-radius: 5px; }
        </style>
    </head>
    <body>
        <h1>Llistat de Treballadors - Empresa G9</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuari</th>
                    <th>Tipus</th>
                    <th>Nom i Cognoms</th>
                    <th>Email</th>
                    <th>Telèfon</th>
                </tr>
            </thead>
            <tbody>';
    
    while ($fila = $resultat->fetch_assoc()) {
        $html .= '<tr>
            <td>' . $fila['id_numeric'] . '</td>
            <td>' . $fila['nom_usuari'] . '</td>
            <td>' . $fila['tipus'] . '</td>
            <td>' . $fila['nom_cognoms'] . '</td>
            <td>' . $fila['correu_electronic'] . '</td>
            <td>' . $fila['telefon'] . '</td>
        </tr>';
    }

    $html .= '
            </tbody>
        </table>
        <div class="footer">
            <p>Aquest document ha estat generat automàticament per l\'aplicació de Gestió d\'Empresa.</p>
            <p><a href="https://localhost/dashboard_admin.php" class="btn-tornar">Tornar al Dashboard</a></p>
        </div>
    </body>
    </html>';

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("llista_treballadors.pdf", array("Attachment" => false));
    exit();
}

// Vista normal HTML
$sql = "SELECT id_numeric, nom_usuari, tipus, nom_cognoms FROM Treballadors";
$resultat = $connexio->query($sql);
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Llistat Treballadors - Empresa</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
    <?php include '../components/header.php'; ?>

    <main class="contenidor">
        <div class="vidre">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2>Llistat de Treballadors</h2>
                <a href="llista_treballadors.php?pdf=1" target="_blank" class="btn btn-primary">Generar PDF</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuari</th>
                        <th>Nom i Cognoms</th>
                        <th>Tipus</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = $resultat->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $fila['id_numeric']; ?></td>
                            <td><?php echo $fila['nom_usuari']; ?></td>
                            <td><?php echo $fila['nom_cognoms']; ?></td>
                            <td><?php echo ucfirst($fila['tipus']); ?></td>
                            <td>
                                <a href="consulta_treballador.php?id=<?php echo $fila['id_numeric']; ?>" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Veure PDF</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <div style="margin-top: 2rem;">
                <a href="/dashboard_admin.php" class="btn btn-outline">Tornar al Dashboard</a>
            </div>
        </div>
    </main>
</body>
</html>
