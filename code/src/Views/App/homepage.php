<?php
ob_start();
?>
<link rel="stylesheet" href="./style/homepage.css">
<main>
    <h1>Véhicules</h1>
    <section>
        <?php if (!empty($vehicules)): ?>
                <?php foreach ($vehicules as $vehicule): ?>
                    <p><?php echo escape($vehicule['brand']); ?></p>
                <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun véhicule disponible.</p>
        <?php endif; ?>
    </section>
</main>

<?php

$content = ob_get_clean();
require VIEWS . 'layout.php';
