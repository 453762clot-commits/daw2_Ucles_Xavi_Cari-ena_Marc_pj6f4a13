<?php
require_once '../config/sessio.php';
require_once '../config/db.php';
requerir_admin();

$missatge = "";
$tipus_missatge = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $metode = isset($_POST['_method']) ? strtoupper($_POST['_method']) : 'POST';
    
    if ($metode === 'DELETE') {
        $id_numeric = sanejar_entrada($_POST['id_numeric']);

    if (empty($id_numeric)) {
        $missatge = "Sisplau, indica l'ID del treballador.";
        $tipus_missatge = "error";
    } else {
        // No permetre esborrar-se a un mateix per seguretat (opcional però recomanat)
        if ($id_numeric == $_SESSION['usuari_id']) {
            $missatge = "No pots esborrar el teu propi usuari administrador.";
            $tipus_missatge = "error";
        } else {
            $sql = "DELETE FROM Treballadors WHERE id_numeric = ?";
            $stmt = $connexio->prepare($sql);
            $stmt->bind_param("i", $id_numeric);
            
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    $missatge = "Treballador esborrat correctament.";
                    $tipus_missatge = "exit";
                } else {
                    $missatge = "No s'ha trobat cap treballador amb aquest ID.";
                    $tipus_missatge = "error";
                }
            } else {
                $missatge = "Error en esborrar el treballador.";
                $tipus_missatge = "error";
            }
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
    <title>Esborrar Treballador - Empresa</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
    <?php include '../components/header.php'; ?>

    <main class="contenidor">
        <div class="vidre" style="max-width: 500px; margin: 0 auto;">
            <h2 style="color: var(--error);">Esborrar Treballador</h2>
            <p style="margin-bottom: 2rem;">Aquesta acció és permanent i no es pot desfer.</p>
            
            <?php if ($missatge): ?>
                <div class="alerta alerta-<?php echo $tipus_missatge; ?>"><?php echo $missatge; ?></div>
            <?php endif; ?>

            <form action="esborrar_treballador.php" method="POST">
                <input type="hidden" name="_method" value="DELETE">
                <div class="grup-input">
                    <label for="id_numeric">ID del Treballador a eliminar</label>
                    <input type="number" id="id_numeric" name="id_numeric" required placeholder="Ex: 1234">
                </div>

                <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary" style="background-color: var(--error);">Confirmar Esborrament</button>
                    <a href="/dashboard_admin.php" class="btn btn-outline">Tornar al Dashboard</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
