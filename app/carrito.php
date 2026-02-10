<?php
require_once 'config/sessio.php';
require_once 'config/db.php';

$missatge = "";
$tipus_missatge = "";

// Finalitzar comanda si és POST i mètode 'finalitzar'
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accio']) && $_POST['accio'] == 'pagar') {
    if (!esta_loguejat()) {
        header("Location: login.php?redirect=carrito.php");
        exit();
    }

    if (empty($_SESSION['carrito'])) {
        $missatge = "El teu carretó està buit.";
        $tipus_missatge = "error";
    } else {
        // Calcular total
        $total = 0;
        foreach ($_SESSION['carrito'] as $item) {
            $total += $item['preu'] * $item['quantitat'];
        }

        // Inserir comanda
        $connexio->begin_transaction();
        try {
            $sql_comanda = "INSERT INTO Comandes (id_client, total) VALUES (?, ?)";
            $stmt_c = $connexio->prepare($sql_comanda);
            $stmt_c->bind_param("id", $_SESSION['usuari_id'], $total);
            $stmt_c->execute();
            $id_comanda = $connexio->insert_id;

            // Inserir detalls
            $sql_detall = "INSERT INTO Detalls_Comandes (id_comanda, id_producte, quantitat, preu_unitari) VALUES (?, ?, ?, ?)";
            $stmt_d = $connexio->prepare($sql_detall);

            foreach ($_SESSION['carrito'] as $id => $item) {
                $stmt_d->bind_param("iiid", $id_comanda, $id, $item['quantitat'], $item['preu']);
                $stmt_d->execute();
            }

            $connexio->commit();
            unset($_SESSION['carrito']);
            header("Location: dashboard_client.php?exit=comanda_feta");
            exit();
        } catch (Exception $e) {
            $connexio->rollback();
            $missatge = "Error en processar la comanda.";
            $tipus_missatge = "error";
        }
    }
}

// Buidar carretó
if (isset($_GET['buidar'])) {
    unset($_SESSION['carrito']);
    header("Location: carrito.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El meu Carretó - G9 Hostaleria</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="contenidor">
        <div class="vidre">
            <h2 style="margin-bottom: 2rem;">🛒 El meu Carretó de la Compra</h2>

            <?php if ($missatge): ?>
                <div class="alerta alerta-<?php echo $tipus_missatge; ?>"><?php echo $missatge; ?></div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['carrito'])): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Producte</th>
                            <th>Preu Unitari</th>
                            <th>Quantitat</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_general = 0;
                        foreach ($_SESSION['carrito'] as $id => $item): 
                            $subtotal = $item['preu'] * $item['quantitat'];
                            $total_general += $subtotal;
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['nom']); ?></td>
                                <td><?php echo number_format($item['preu'], 2, ',', '.'); ?> €</td>
                                <td><?php echo $item['quantitat']; ?></td>
                                <td><strong><?php echo number_format($subtotal, 2, ',', '.'); ?> €</strong></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr style="background: rgba(255,255,255,0.05);">
                            <td colspan="3" style="text-align: right; font-weight: bold; font-size: 1.2rem;">Total Comanda:</td>
                            <td style="font-size: 1.5rem; color: var(--accent); font-weight: 800;"><?php echo number_format($total_general, 2, ',', '.'); ?> €</td>
                        </tr>
                    </tbody>
                </table>

                <div style="margin-top: 3rem; display: flex; justify-content: space-between; align-items: center;">
                    <a href="productes.php" class="btn btn-outline">Seguir Comprant</a>
                    <div style="display: flex; gap: 1rem;">
                        <a href="carrito.php?buidar=1" class="btn btn-outline" style="border-color: #ef4444; color: #ef4444;">Buidar</a>
                        <form action="carrito.php" method="POST">
                            <input type="hidden" name="accio" value="pagar">
                            <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem; background: #10b981;">Finalitzar i Pagar</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 5rem;">
                    <span style="font-size: 4rem;">🛍️</span>
                    <p style="font-size: 1.2rem; margin-top: 1.5rem; color: var(--text-muted);">El teu carretó està buit.</p>
                    <a href="productes.php" class="btn btn-primary" style="margin-top: 2rem; display: inline-block;">Anar a la botiga</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
