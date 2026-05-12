<?php
ob_start();
?>
<link rel="stylesheet" href="./style/homepage.css">
<main>
    <h1>Véhicules</h1>
    <section>
        <?php if (!empty($vehicules)): ?>
            <?php foreach ($vehicules as $vehicule): ?>
                <div class="container">
                    <?php if (!empty($vehicule['photo_url']) || !empty($vehicule['image_url'])): ?>
                        <?php $imageUrl = preg_replace('/^\.\//', '/', $vehicule['photo_url'] ?? $vehicule['image_url']); ?>
                        <img src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($vehicule['brand']); ?>">
                    <?php endif; ?>
                    <div class="container-name-car">
                        <div class="name-car">
                            <p><?php echo escape($vehicule['brand']); ?></p>
                            <p><?php echo escape($vehicule['type_name']); ?></p>
                        </div>
                        <div class="name-car">
                            <p><?php echo escape($vehicule['price_per_day']); ?></p>
                            <span>per day</span>
                        </div>
                    </div>
                    <div class="specifications-div">
                        <p><img src="./images/gear-shift.svg" alt="gear-shift" class="img-height"> <?php echo escape($vehicule['transmission']); ?></p>
                        <p><?php echo escape($vehicule['fuel_type']); ?></p>
                        <p><?php echo escape($vehicule['air_conditioning'] ? 'Air Conditioner' : 'no'); ?></p>
                    </div>
                    <a href="/vehicules/<?php echo escape($vehicule['id']); ?>">
                        <button>View Details</button>
                    </a>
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
