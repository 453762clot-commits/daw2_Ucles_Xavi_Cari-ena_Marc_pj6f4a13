<?php
require_once 'config/db.php';
require_once 'config/sessio.php';

// Obtenir alguns productes destacats
$sql = "SELECT * FROM Productes LIMIT 6";
$destacats = $connexio->query($sql);
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grup 9 Hostaleria - Equipament i Subministraments</title>
    <link rel="stylesheet" href="/css/estils.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #f59e0b; /* Color Ambre/Daurat per Hostaleria */
            --primary-dark: #d97706;
            --secondary: #1e293b;
        }
        .hero {
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            border-radius: 0 0 50px 50px;
            margin-bottom: 4rem;
        }
        .hero-content h1 {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
        }
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        .section-title h2 {
            font-size: 2.5rem;
            color: white;
        }
        .section-title p {
            color: var(--text-muted);
        }
        .cat-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .cat-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-10px);
            border-color: var(--primary);
        }
        .cat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }
    </style>
</head>
<body>
    <header class="header-vidre">
        <div class="header-contingut">
            <h1 class="logo" style="color: var(--primary);">G9 <span style="color: white;">Hostaleria</span></h1>
            <nav>
                <a href="productes.php">Productes</a>
                <a href="informacio.php">Sobre Nosaltres</a>
                <?php if (esta_loguejat()): ?>
                    <div class="user-menu">
                        <a href="<?php 
                            if(es_admin()) echo 'dashboard_admin.php';
                            elseif(isset($_SESSION['usuari_tipus']) && $_SESSION['usuari_tipus'] == 'treballador') echo 'dashboard_treballador.php';
                            else echo 'dashboard_client.php'; 
                        ?>" class="btn btn-outline">El meu Perfil</a>
                        <a href="carrito.php" class="btn btn-primary" style="background: var(--primary);"><span class="icon">🛒</span></a>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Accedir</a>
                    <a href="registre.php" class="btn btn-primary" style="background: var(--primary);">Registrar-me</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Excel·lència en cada detall</h1>
            <p style="font-size: 1.5rem; margin-bottom: 2.5rem;">Tot el que el teu negoci d'hostaleria necessita per triomfar.</p>
            <div style="display: flex; gap: 1.5rem; justify-content: center;">
                <a href="productes.php" class="btn btn-primary" style="padding: 1rem 2.5rem; font-size: 1.2rem; background: var(--primary);">Veure Catàleg</a>
                <a href="registre.php" class="btn btn-outline" style="padding: 1rem 2.5rem; font-size: 1.2rem;">Fes-te Client</a>
            </div>
        </div>
    </section>

    <main class="contenidor">
        <section class="section-title">
            <h2>Les nostres categories</h2>
            <p>Escollim només el millor material professional per a tu.</p>
        </section>

        <div class="dashboard-grid">
            <div class="cat-card">
                <span class="cat-icon">🍳</span>
                <h3>Cuina Professional</h3>
                <p>Fogons, forns i utillatge d'alta resistència.</p>
            </div>
            <div class="cat-card">
                <span class="cat-icon">🍷</span>
                <h3>Celler i Bar</h3>
                <p>Copes de cristall, mobiliari i accessoris per a sommeliers.</p>
            </div>
            <div class="cat-card">
                <span class="cat-icon">🍽️</span>
                <h3>Muntatge de Taula</h3>
                <p>Vaixelles de disseny i coberteria premium.</p>
            </div>
        </div>

        <section class="section-title" style="margin-top: 6rem;">
            <h2>Productes Destacats</h2>
            <div class="producte-grid" style="margin-top: 3rem;">
                <?php if ($destacats && $destacats->num_rows > 0): ?>
                    <?php while ($p = $destacats->fetch_assoc()): ?>
                        <div class="vidre producte-card" style="padding: 1.5rem;">
                            <div style="height: 150px; background: rgba(255,255,255,0.05); border-radius: 10px; margin-bottom: 1rem; display: flex; align-items: center; justify-content: center; font-size: 4rem;">📦</div>
                            <h3><?php echo htmlspecialchars($p['nom_producte']); ?></h3>
                            <p style="color: var(--text-muted); font-size: 0.9rem; height: 3rem; overflow: hidden;"><?php echo htmlspecialchars($p['descripcio'] ?? 'Un producte imprescindible per al teu negoci.'); ?></p>
                            <span class="btn btn-accent" style="display: block; width: 100%; margin-top: 1rem; background: var(--primary);"><?php echo number_format($p['preu_producte'], 2, ',', '.'); ?> €</span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="grid-column: 1/-1; text-align: center;">Properament nous productes!</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer style="margin-top: 8rem; padding: 4rem 2rem; background: rgba(0,0,0,0.3); border-top: 1px solid rgba(255,255,255,0.05);">
        <div class="contenidor" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 4rem;">
            <div>
                <h3 style="color: var(--primary); margin-bottom: 1.5rem;">G9 Hostaleria</h3>
                <p style="font-size: 0.9rem; color: var(--text-muted);">Som proveïdors líders en el sector de l'hostaleria des del 2026. Qualitat garantida.</p>
            </div>
            <div>
                <h4>Explora</h4>
                <ul style="list-style: none; margin-top: 1rem;">
                    <li><a href="productes.php">Productes</a></li>
                    <li><a href="login.php">Accés Professional</a></li>
                    <li><a href="registre.php">Sol·licitar Compte</a></li>
                </ul>
            </div>
            <div>
                <h4>Contacte</h4>
                <p style="font-size: 0.9rem; color: var(--text-muted); margin-top: 1rem;">info@g9hostaleria.cat<br>+34 933 123 456</p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 4rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.05); font-size: 0.8rem; color: var(--text-muted);">
            &copy; 2026 Grup 9 Hostaleria. Tots els drets reservats.
        </div>
    </footer>
</body>
</html>
