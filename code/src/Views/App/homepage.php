<?php
ob_start();
?>
<link rel="stylesheet" href="./style/homepage.css">
<main>
    <h1>Véhicules</h1>
    <section>
        <?php if (!empty($vehicules)): ?>
            <?php foreach ($vehicules as $vehicule): ?>
                <div>
                    <?php if (!empty($vehicule['photo_url']) || !empty($vehicule['image_url'])): ?>
                        <img src="<?php echo escape($vehicule['photo_url'] ?? $vehicule['image_url']); ?>" alt="<?php echo escape($vehicule['brand']); ?>">
                    <?php endif; ?>
                    <p><?php echo escape($vehicule['brand']); ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun véhicule disponible.</p>
        <?php endif; ?>
    </section>
</main>

<?php

$content = ob_get_clean();
require VIEWS . 'layout.php';
