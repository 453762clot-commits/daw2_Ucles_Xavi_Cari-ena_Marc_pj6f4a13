<?php
require_once '../config/sessio.php';
require_once '../config/db.php';
requerir_treballador();

$missatge = "";
$tipus_missatge = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $metode = isset($_POST['_method']) ? strtoupper($_POST['_method']) : 'POST';
    
    if ($metode === 'DELETE') {
        $id_producte = sanejar_entrada($_POST['id_producte']);

        if (empty($id_producte)) {
            $missatge = "Sisplau, indica l'ID del producte.";
            $tipus_missatge = "error";
        } else {
            $sql = "DELETE FROM Productes WHERE id_producte = ?";
            $stmt = $connexio->prepare($sql);
            $stmt->bind_param("i", $id_producte);
            
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    $missatge = "Producte eliminat correctament del catàleg.";
                    $tipus_missatge = "exit";
                } else {
                    $missatge = "No s'ha trobat cap producte amb aquest ID.";
                    $tipus_missatge = "error";
                }
            } else {
                $missatge = "Error en esborrar el producte.";
                $tipus_missatge = "error";
            }
        }
    } else {
        $missatge = "Mètode no permès.";
        $tipus_missatge = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esborrar Producte - Empresa</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
    <?php include '../components/header.php'; ?>

    <main class="contenidor">
        <div class="vidre" style="max-width: 500px; margin: 0 auto;">
            <h2 style="color: var(--error);">Eliminar Producte</h2>
            <p style="margin-bottom: 2rem;">Confirma l'eliminació del producte del catàleg.</p>
            
            <?php if ($missatge): ?>
                <div class="alerta alerta-<?php echo $tipus_missatge; ?>"><?php echo $missatge; ?></div>
            <?php endif; ?>

            <form action="esborrar_producte.php" method="POST">
                <input type="hidden" name="_method" value="DELETE">
                <div class="grup-input">
                    <label for="id_producte">ID del Producte a eliminar (6 dígits)</label>
                    <input type="text" id="id_producte" name="id_producte" maxlength="6" required>
                </div>

                <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary" style="background-color: var(--error);">Confirmar Eliminació</button>
                    <a href="/dashboard_treballador.php" class="btn btn-outline">Tornar al Dashboard</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
