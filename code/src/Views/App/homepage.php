<?php
ob_start();
?>

<main>
    <h1>Véhicules</h1>
    
    <?php if (!empty($vehicules)): ?>
        <ul>
            <?php foreach ($vehicules as $vehicule): ?>
                <li><?php echo escape($vehicule['brand']); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Aucun véhicule disponible.</p>
    <?php endif; ?>
</main>

<?php

$content = ob_get_clean();
require VIEWS . 'layout.php';