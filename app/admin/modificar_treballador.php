<?php
require_once '../config/sessio.php';
require_once '../config/db.php';
requerir_admin();

$missatge = "";
$tipus_missatge = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $metode = isset($_POST['_method']) ? strtoupper($_POST['_method']) : 'POST';
    
    if ($metode === 'PUT') {
        $id_numeric = sanejar_entrada($_POST['id_numeric']);
        $camp = sanejar_entrada($_POST['camp']);
        $valor = $_POST['valor'];

        if (empty($id_numeric) || empty($camp) || empty($valor)) {
            $missatge = "Tots els camps són obligatoris.";
            $tipus_missatge = "error";
        } else {
            // Comprovar si existeix el treballador
            $check = $connexio->prepare("SELECT id_numeric FROM Treballadors WHERE id_numeric = ?");
            $check->bind_param("i", $id_numeric);
            $check->execute();
            if ($check->get_result()->num_rows === 0) {
                $missatge = "No s'ha trobat cap treballador amb aquest ID.";
                $tipus_missatge = "error";
            } else {
                $actualitzar = true;
                
                // Validacions específiques segons el camp
                if ($camp == 'contrasenya') {
                    if (strlen($valor) < 8 || !preg_match("/[A-Z]/", $valor) || !preg_match("/[a-z]/", $valor) || !preg_match("/[0-9]/", $valor)) {
                        $missatge = "La contrasenya ha de tenir almenys 8 caràcters, una majúscula, una minúscula i un número.";
                        $tipus_missatge = "error";
                        $actualitzar = false;
                    } else {
                        $valor = password_hash($valor, PASSWORD_DEFAULT);
                    }
                } else {
                    $valor = sanejar_entrada($valor);
                }

                if ($actualitzar) {
                    // Prepare query dinàmicament (només camps permesos)
                    $camps_permesos = ['nom_usuari', 'contrasenya', 'tipus', 'nom_cognoms', 'adreca_fisica', 'correu_electronic', 'telefon'];
                    if (in_array($camp, $camps_permesos)) {
                        $sql = "UPDATE Treballadors SET $camp = ? WHERE id_numeric = ?";
                        $stmt = $connexio->prepare($sql);
                        $stmt->bind_param("si", $valor, $id_numeric);
                        
                        if ($stmt->execute()) {
                            $missatge = "✅ Treballador modificat correctament.";
                            $tipus_missatge = "exit";
                        } else {
                            $missatge = "❌ Error detectat: " . $connexio->error . " (Codi: " . $connexio->errno . ")";
                            $tipus_missatge = "error";
                        }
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
    <title>Modificar Treballador - Empresa</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
    <?php include '../components/header.php'; ?>

    <main class="contenidor">
        <div class="vidre" style="max-width: 600px; margin: 0 auto;">
            <h2>Modificar Dades de Treballador</h2>
            
            <?php if ($missatge): ?>
                <div class="alerta alerta-<?php echo $tipus_missatge; ?>"><?php echo $missatge; ?></div>
            <?php endif; ?>

            <form action="modificar_treballador.php" method="POST">
                <input type="hidden" name="_method" value="PUT">
                <div class="grup-input">
                    <label for="id_numeric">ID del Treballador a modificar</label>
                    <input type="number" id="id_numeric" name="id_numeric" required>
                </div>

                <div class="grup-input">
                    <label for="camp">Dada a modificar</label>
                    <select id="camp" name="camp" required>
                        <option value="nom_usuari">Nom d'Usuari</option>
                        <option value="nom_cognoms">Nom i Cognoms</option>
                        <option value="tipus">Tipus d'Usuari</option>
                        <option value="contrasenya">Contrasenya</option>
                        <option value="adreca_fisica">Adreça Física</option>
                        <option value="correu_electronic">Correu Electrònic</option>
                        <option value="telefon">Telèfon</option>
                    </select>
                </div>

                <div class="grup-input">
                    <label for="valor">Nou Valor</label>
                    <input type="text" id="valor" name="valor" required>
                </div>

                <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Actualitzar Dada</button>
                    <a href="/dashboard_admin.php" class="btn btn-outline">Tornar al Dashboard</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
