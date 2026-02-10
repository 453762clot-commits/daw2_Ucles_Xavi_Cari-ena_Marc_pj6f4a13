<?php
require_once 'config/sessio.php';
require_once 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_producte = intval($_POST['id_producte']);
    $quantitat = isset($_POST['quantitat']) ? intval($_POST['quantitat']) : 1;

    // Inicialitzar carrito si no existeix
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }

    // Comprovar si el producte existeix
    $sql = "SELECT * FROM Productes WHERE id_producte = ?";
    $stmt = $connexio->prepare($sql);
    $stmt->bind_param("i", $id_producte);
    $stmt->execute();
    $resultat = $stmt->get_result();

    if ($resultat->num_rows > 0) {
        $producte = $resultat->fetch_assoc();
        
        // Si ja és al carrito, augmentar quantitat
        if (isset($_SESSION['carrito'][$id_producte])) {
            $_SESSION['carrito'][$id_producte]['quantitat'] += $quantitat;
        } else {
            $_SESSION['carrito'][$id_producte] = [
                'nom' => $producte['nom_producte'],
                'preu' => $producte['preu_producte'],
                'quantitat' => $quantitat
            ];
        }
        header("Location: carrito.php");
    } else {
        header("Location: productes.php?error=no_existeix");
    }
    exit();
}
?>
