<?php ob_start(); ?>
<link rel="stylesheet" href="./style/detail.css">
<main>
    <h1><?php echo escape($vehicule['brand']); ?></h1>
    <section class="detail">
        <?php if (!empty($vehicule['photo_url'])): ?>
            <?php $imageUrl = preg_replace('/^\.\//', '/', $vehicule['photo_url']); ?>
            <img src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($vehicule['brand']); ?>">
        <?php endif; ?>

        <p>Type : <?php echo escape($vehicule['type_name']); ?></p>
        <p>Prix : <?php echo escape($vehicule['price_per_day']); ?> / jour</p>
        <p>Transmission : <?php echo escape($vehicule['transmission']); ?></p>
        <p>Carburant : <?php echo escape($vehicule['fuel_type']); ?></p>
        <p>Climatisation : <?php echo $vehicule['air_conditioning'] ? 'Oui' : 'Non'; ?></p>
    </section>
</main>
<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
