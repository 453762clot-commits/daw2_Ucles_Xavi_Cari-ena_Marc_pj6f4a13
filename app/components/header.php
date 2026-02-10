<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/sessio.php';
?>
<header class="header-vidre">
    <div class="header-contingut">
        <a href="/index.php" style="text-decoration: none;">
            <div class="logo">G9 <span style="color: var(--accent);">Hostaleria</span></div>
        </a>
        <nav>
            <a href="/index.php">Inici</a>
            <a href="/productes.php">Botiga</a>
            <a href="/informacio.php">Sobre Nosaltres</a>
            
            <?php if (esta_loguejat()): ?>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <a href="/carrito.php" class="btn btn-outline" style="border: none; position: relative; padding: 0.5rem;">
                        🛒 
                        <?php if(!empty($_SESSION['carrito'])): ?>
                            <span style="position: absolute; top: 0; right: 0; background: #ef4444; color: white; font-size: 0.6rem; padding: 0.2rem 0.4rem; border-radius: 50%;">
                                <?php echo count($_SESSION['carrito']); ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <div class="usuari-dropdown">
                        <span class="btn btn-outline" style="font-size: 0.8rem;">
                            👤 <?php echo htmlspecialchars($_SESSION['usuari_login']); ?> (<?php echo ucfirst($_SESSION['usuari_tipus']); ?>)
                        </span>
                        <div class="dropdown-contingut">
                            <?php if ($_SESSION['usuari_tipus'] == 'administrador'): ?>
                                <a href="/dashboard_admin.php">Admin Panel</a>
                            <?php elseif ($_SESSION['usuari_tipus'] == 'treballador'): ?>
                                <a href="/dashboard_treballador.php">Worker Panel</a>
                            <?php else: ?>
                                <a href="/dashboard_client.php">El meu Perfil</a>
                            <?php endif; ?>
                            <a href="/logout.php" style="color: #ef4444;">Tancar Sessió</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <a href="/login.php" class="btn btn-outline">Accés</a>
                <a href="/registre.php" class="btn btn-primary" style="background: var(--accent);">Registrar-me</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
