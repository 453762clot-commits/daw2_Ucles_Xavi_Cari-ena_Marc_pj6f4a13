<?php
require_once 'config/sessio.php';
requerir_admin();
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrador - Empresa</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="contenidor">
        <h1 style="margin-top: 1rem;">Panell de Control de l'Administració</h1>
        <p style="color: var(--text-muted);">Benvingut, <?php echo htmlspecialchars($_SESSION['usuari_nom']); ?>. Gestió del personal de l'empresa.</p>

        <section class="dashboard-grid">
            <a href="/admin/consulta_treballador.php" class="card">
                <div class="card-icon">🔎</div>
                <h3>Consulta</h3>
                <p>Veure dades detallades d'un treballador en format PDF.</p>
            </a>
            <a href="/admin/llista_treballadors.php" class="card">
                <div class="card-icon">👥</div>
                <h3>Llistat Complet</h3>
                <p>Generar un informe PDF amb tots els treballadors de l'empresa.</p>
            </a>
            <a href="/admin/crear_treballador.php" class="card">
                <div class="card-icon">👤+</div>
                <h3>Nou Treballador</h3>
                <p>Donar d'alta un nou usuari al sistema (treballador o administrador).</p>
            </a>
            <a href="/admin/modificar_treballador.php" class="card">
                <div class="card-icon">⚙️</div>
                <h3>Modificar</h3>
                <p>Actualitzar les dades existents d'un membre del personal.</p>
            </a>
            <a href="/admin/esborrar_treballador.php" class="card">
                <div class="card-icon">🚫</div>
                <h3>Baixa de Personal</h3>
                <p>Eliminar un treballador de la base de dades permanentment.</p>
            </a>
        </section>
        
        <div style="margin-top: 2rem;">
            <a href="/index.php" class="btn btn-outline">Tornar a l'Inici</a>
        </div>
    </main>

    <footer style="margin-top: auto; padding: 2rem; text-align: center; color: var(--text-muted); font-size: 0.8rem;">
        &copy; 2026 Grup 9 - Administració de Sistemes
    </footer>
</body>
</html>
