<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informació - Gestió de dades de l'empresa</title>
    <link rel="stylesheet" href="/css/estils.css">
</head>
<body>
    <header>
        <div class="logo">Empresa G9</div>
        <a href="/index.php" class="btn btn-outline">Tornar a l'Inici</a>
    </header>

    <main class="contenidor">
        <section class="vidre">
            <h1>Com funciona l'aplicació?</h1>
            
            <div style="display: grid; gap: 2rem; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
                <div>
                    <h2 style="color: var(--primary);">Usuari Treballador</h2>
                    <p>Com a treballador, podràs gestionar el catàleg de productes de l'empresa:</p>
                    <ul style="margin: 1rem 0; padding-left: 1.5rem; color: var(--text-muted);">
                        <li>Consultar dades detallades de productes.</li>
                        <li>Veure el llistat complet de productes.</li>
                        <li>Donar d'alta nous productes al catàleg.</li>
                        <li>Modificar preus i noms existents.</li>
                        <li>Eliminar productes descatalogats.</li>
                    </ul>
                </div>

                <div>
                    <h2 style="color: var(--accent);">Usuari Administrador</h2>
                    <p>Com a administrador, tindràs control sobre el personal de l'empresa:</p>
                    <ul style="margin: 1rem 0; padding-left: 1.5rem; color: var(--text-muted);">
                        <li>Gestionar les fitxes dels treballadors.</li>
                        <li>Llistar el personal en format PDF oficial.</li>
                        <li>Crear nous usuaris per a l'aplicació.</li>
                        <li>Actualitzar dades de contacte i contrasenyes.</li>
                        <li>Donar de baixa treballadors.</li>
                    </ul>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--glass-border); margin: 2rem 0;">

            <h3>Accés i Seguretat</h3>
            <p style="color: var(--text-muted);">
                Per accedir a les funcionalitats, cal validar-se amb el nom d'usuari i la contrasenya a la pàgina de <strong>Login</strong>. 
                Recordeu tancar la sessió (<strong>Logout</strong>) quan hàgiu acabat la vostra tasca per mantenir la seguretat del sistema.
            </p>
            
            <div style="margin-top: 2rem;">
                <a href="/login.php" class="btn btn-primary">Anar al Login</a>
            </div>
        </section>
    </main>

    <footer style="margin-top: auto; padding: 2rem; text-align: center; color: var(--text-muted); font-size: 0.8rem;">
        &copy; 2026 Grup 9 - Escola del Clot
    </footer>
</body>
</html>
