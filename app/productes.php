<?php
require_once 'config/db.php';
require_once 'config/sessio.php';

$sql = "SELECT id_producte, nom_producte, preu_producte FROM Productes";
$resultat = $connexio->query($sql);
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catàleg Professional - G9 Hostaleria</title>
    <link rel="stylesheet" href="/css/estils.css">
    <style>
        .grid-productes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2.5rem;
            margin-top: 3rem;
        }
        .v-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
        }
        .v-card:hover {
            transform: scale(1.02);
            background: rgba(255, 255, 255, 0.06);
            border-color: #f59e0b;
        }
        .v-img {
            height: 200px;
            background: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
        }
        .v-content {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .v-price {
            font-size: 1.8rem;
            color: #f59e0b;
            font-weight: 700;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="contenidor">
        <div class="vidre" style="background: transparent; border: none; box-shadow: none;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h1 style="font-size: 3rem; margin-bottom: 0.5rem;">Catàleg Professional</h1>
                <p style="color: var(--text-muted);">Equipament de màxima qualitat per al sector de la restauració.</p>
            </div>

            <div class="grid-productes">
                <?php if ($resultat && $resultat->num_rows > 0): ?>
                    <?php while ($fila = $resultat->fetch_assoc()): ?>
                        <div class="v-card">
                            <div class="v-img">🍴</div>
                            <div class="v-content">
                                <div style="display: flex; justify-content: space-between; align-items: start;">
                                    <h3 style="margin: 0;"><?php echo htmlspecialchars($fila['nom_producte']); ?></h3>
                                    <span style="font-size: 0.7rem; background: rgba(255,255,255,0.1); padding: 0.2rem 0.5rem; border-radius: 5px;">
                                        REF: <?php echo str_pad($fila['id_producte'], 6, '0', STR_PAD_LEFT); ?>
                                    </span>
                                </div>
                                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 1rem; flex-grow: 1;">
                                    <?php echo htmlspecialchars($fila['descripcio'] ?? 'Producte professional d\'alt rendiment dissenyat per a cuines d\'alta activitat.'); ?>
                                </p>
                                <div class="v-price"><?php echo number_format($fila['preu_producte'], 2, ',', '.'); ?> €</div>
                                
                                <form action="afegeix_carrito.php" method="POST">
                                    <input type="hidden" name="id_producte" value="<?php echo $fila['id_producte']; ?>">
                                    <div style="display: flex; gap: 0.5rem;">
                                        <input type="number" name="quantitat" value="1" min="1" style="width: 60px; text-align: center; background: rgba(255,255,255,0.1); border: none; color: white; border-radius: 8px;">
                                        <button type="submit" class="btn btn-primary" style="flex-grow: 1; background: #f59e0b; font-weight: 700;">
                                            Afegir al Carretó
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 6rem;">
                        <p style="font-size: 1.5rem; color: var(--text-muted);">Estem actualitzant el catàleg. Torna aviat!</p>
                        <a href="index.php" class="btn btn-outline" style="margin-top: 2rem;">Tornar a l'Inici</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
