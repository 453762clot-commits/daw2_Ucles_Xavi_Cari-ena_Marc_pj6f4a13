<?php
require_once '../config/sessio.php';
require_once '../config/db.php';
requerir_treballador();

$missatge = "";
$tipus_missatge = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $metode = isset($_POST['_method']) ? strtoupper($_POST['_method']) : 'POST';
    
    if ($metode === 'PUT') {
        $id_producte = sanejar_entrada($_POST['id_producte']);
        $camp = sanejar_entrada($_POST['camp']);
        $valor = sanejar_entrada($_POST['valor']);

        if (empty($id_producte) || empty($camp) || empty($valor)) {
            $missatge = "Tots els camps són obligatoris.";
            $tipus_missatge = "error";
        } else {
            // Comprovar si existeix el producte
            $check = $connexio->prepare("SELECT id_producte FROM Productes WHERE id_producte = ?");
            $check->bind_param("i", $id_producte);
            $check->execute();
            
            if ($check->get_result()->num_rows === 0) {
                $missatge = "No s'ha trobat cap producte amb aquest ID.";
                $tipus_missatge = "error";
            } else {
                $camps_permesos = ['nom_producte', 'preu_producte'];
                if (in_array($camp, $camps_permesos)) {
                    $sql = "UPDATE Productes SET $camp = ? WHERE id_producte = ?";
                    $stmt = $connexio->prepare($sql);
                    
                    // Si és preu, vincular com a double/decimal
                    if ($camp == 'preu_producte') {
                        $stmt->bind_param("di", $valor, $id_producte);
                    } else {
                        $stmt->bind_param("si", $valor, $id_producte);
                    }
                    
                    if ($stmt->execute()) {
                        $missatge = "Producte actualitzat correctament.";
                        $tipus_missatge = "exit";
                    } else {
                        $missatge = "Error en actualitzar el producte.";
                        $tipus_missatge = "error";
                    }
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
    <title>Modificar Producte - Empresa</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
    <?php include '../components/header.php'; ?>

    <main class="contenidor">
        <div class="vidre" style="max-width: 600px; margin: 0 auto;">
            <h2>Modificar Dada del Producte</h2>
            
            <?php if ($missatge): ?>
                <div class="alerta alerta-<?php echo $tipus_missatge; ?>"><?php echo $missatge; ?></div>
            <?php endif; ?>

            <form action="modificar_producte.php" method="POST">
                <input type="hidden" name="_method" value="PUT">
                <div class="grup-input">
                    <label for="id_producte">ID del Producte a modificar (6 dígits)</label>
                    <input type="text" id="id_producte" name="id_producte" maxlength="6" required>
                </div>

                <div class="grup-input">
                    <label for="camp">Dada a modificar</label>
                    <select id="camp" name="camp" required>
                        <option value="nom_producte">Nom del Producte</option>
                        <option value="preu_producte">Preu (€)</option>
                    </select>
                </div>

                <div class="grup-input">
                    <label for="valor">Nou Valor</label>
                    <input type="text" id="valor" name="valor" required>
                </div>

                <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Actualitzar Producte</button>
                    <a href="/dashboard_treballador.php" class="btn btn-outline">Tornar al Dashboard</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
