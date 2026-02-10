<?php
require_once '../config/sessio.php';
require_once '../config/db.php';
requerir_treballador();

$missatge = "";
$tipus_missatge = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_producte = sanejar_entrada($_POST['id_producte']);
    $nom_producte = sanejar_entrada($_POST['nom_producte']);
    $preu_producte = sanejar_entrada($_POST['preu_producte']);

    if (empty($id_producte) || empty($nom_producte) || empty($preu_producte)) {
        $missatge = "Tots els camps són obligatoris.";
        $tipus_missatge = "error";
    } elseif (strlen($id_producte) !== 6 || !is_numeric($id_producte)) {
        $missatge = "L'ID del producte ha de ser de 6 dígits.";
        $tipus_missatge = "error";
    } else {
        $sql = "INSERT INTO Productes (id_producte, nom_producte, preu_producte) VALUES (?, ?, ?)";
        $stmt = $connexio->prepare($sql);
        $stmt->bind_param("isd", $id_producte, $nom_producte, $preu_producte);
        
        if ($stmt->execute()) {
            $missatge = "Producte creat correctament.";
            $tipus_missatge = "exit";
        } else {
            $missatge = "Error en crear el producte (potser l'ID ja existeix).";
            $tipus_missatge = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nou Producte - Empresa</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
    <?php include '../components/header.php'; ?>

    <main class="contenidor">
        <div class="vidre" style="max-width: 600px; margin: 0 auto;">
            <h2>Afegir Nou Producte</h2>
            
            <?php if ($missatge): ?>
                <div class="alerta alerta-<?php echo $tipus_missatge; ?>"><?php echo $missatge; ?></div>
            <?php endif; ?>

            <form action="crear_producte.php" method="POST">
                <div class="grup-input">
                    <label for="id_producte">ID del Producte (6 dígits)</label>
                    <input type="text" id="id_producte" name="id_producte" maxlength="6" placeholder="Ex: 000123" required>
                </div>

                <div class="grup-input">
                    <label for="nom_producte">Nom del Producte</label>
                    <input type="text" id="nom_producte" name="nom_producte" required>
                </div>

                <div class="grup-input">
                    <label for="preu_producte">Preu (€)</label>
                    <input type="number" step="0.01" id="preu_producte" name="preu_producte" required>
                </div>

                <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Desar Producte</button>
                    <a href="/dashboard_treballador.php" class="btn btn-outline">Tornar al Dashboard</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
