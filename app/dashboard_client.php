<?php
require_once 'config/sessio.php';
require_once 'config/db.php';

// Només permetre clients
if (!esta_loguejat() || (isset($_SESSION['usuari_tipus']) && $_SESSION['usuari_tipus'] != 'client')) {
    header("Location: login.php");
    exit();
}

$client_id = $_SESSION['usuari_id'];

// Cercar comandes del client
$sql = "SELECT * FROM Comandes WHERE id_client = ? ORDER BY data_comanda DESC";
$stmt = $connexio->prepare($sql);
$stmt->bind_param("i", $client_id);
$stmt->execute();
$comandes = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benvingut, <?php echo $_SESSION['usuari_nom']; ?> - G9 Hostaleria</title>
    <link rel="stylesheet" href="/css/estils.css">
    <style>
        .estat-tag {
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .estat-pendent { background: #fef3c7; color: #92400e; }
        .estat-entregat { background: #dcfce7; color: #166534; }
    </style>
</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="contenidor">
        <div class="vidre" style="margin-bottom: 2rem;">
            <h1>Hola, <?php echo htmlspecialchars($_SESSION['usuari_nom']); ?>! 👋</h1>
            <p style="color: var(--text-muted);">Benvingut al teu portal de client. Aquí pots gestionar les teves compres.</p>
        </div>

        <div class="dashboard-grid">
            <div class="card" style="grid-column: span 2;">
                <h3>Les meves Comandes</h3>
                <div style="margin-top: 1.5rem;">
                    <?php if ($comandes->num_rows > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Ref. Comanda</th>
                                    <th>Data</th>
                                    <th>Total</th>
                                    <th>Estat</th>
                                    <th>Accions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($c = $comandes->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo str_pad($c['id_comanda'], 5, '0', STR_PAD_LEFT); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($c['data_comanda'])); ?></td>
                                        <td><strong><?php echo number_format($c['total'], 2, ',', '.'); ?> €</strong></td>
                                        <td><span class="estat-tag estat-<?php echo $c['estat']; ?>"><?php echo ucfirst($c['estat']); ?></span></td>
                                        <td><button class="btn btn-outline" style="font-size: 0.7rem; padding: 0.3rem 0.6rem;">Veure Detalls</button></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div style="text-align: center; padding: 3rem;">
                            <p>Encara no has fet cap comanda.</p>
                            <a href="productes.php" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">Començar a comprar</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-icon">👤</div>
                <h3>El meu Perfil</h3>
                <div style="margin-top: 1.5rem; font-size: 0.9rem;">
                    <p><strong>Usuari:</strong> <?php echo $_SESSION['usuari_login']; ?></p>
                    <p><strong>Sessió activa com a:</strong> Client Premium</p>
                    <hr style="margin: 1rem 0; border-color: rgba(255,255,255,0.05);">
                    <a href="productes.php" class="btn btn-outline" style="width: 100%; text-align: center; margin-bottom: 0.5rem;">Anar a la Botiga</a>
                    <a href="logout.php" class="btn btn-primary" style="width: 100%; text-align: center; background: #ef4444;">Tancar Sessió</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
