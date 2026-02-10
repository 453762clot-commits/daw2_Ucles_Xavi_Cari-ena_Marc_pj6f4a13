<?php
require_once 'config/sessio.php';
requerir_treballador();
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Treballador - Empresa</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="contenidor">
        <h1 style="margin-top: 1rem;">Panell de Gestió del Catàleg</h1>
        <p style="color: var(--text-muted);">Benvingut, <?php echo htmlspecialchars($_SESSION['usuari_nom']); ?>. Gestió del catàleg de productes.</p>

        <section class="dashboard-grid">
            <a href="/treballador/consulta_producte.php" class="card">
                <div class="card-icon">🔍</div>
                <h3>Detalls Producte</h3>
                <p>Consultar informació específica d'un producte en format PDF.</p>
            </a>
            <a href="/treballador/llista_productes.php" class="card">
                <div class="card-icon">📋</div>
                <h3>Catàleg Complet</h3>
                <p>Generar un informe PDF amb tots els productes disponibles.</p>
            </a>
            <a href="/treballador/crear_producte.php" class="card">
                <div class="card-icon">➕</div>
                <h3>Afegir Producte</h3>
                <p>Introduir una nova referència al catàleg de l'empresa.</p>
            </a>
            <a href="/treballador/modificar_producte.php" class="card">
                <div class="card-icon">✏️</div>
                <h3>Actualitzar Producte</h3>
                <p>Modificar preus o noms dels productes existents.</p>
            </a>
            <a href="/treballador/esborrar_producte.php" class="card">
                <div class="card-icon">🗑️</div>
                <h3>Eliminar Producte</h3>
                <p>Treure un producte del catàleg de dades.</p>
            </a>
        </section>

        <div style="margin-top: 2rem;">
            <a href="/index.php" class="btn btn-outline">Tornar a l'Inici</a>
        </div>
    </main>

    <footer style="margin-top: auto; padding: 2rem; text-align: center; color: var(--text-muted); font-size: 0.8rem;">
        &copy; 2026 Grup 9 - Gestió de Producte
    </footer>
</body>
</html>
