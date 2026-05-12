<?php ob_start(); ?>
<link rel="stylesheet" href="/style/detail.css">

<main class="vehicle-page">
    <section class="vehicle-hero">
        <div class="vehicle-header">
            <h1><?php echo escape($vehicule['brand']); ?></h1>
            <p class="price">
                €<?php echo escape($vehicule['price_per_day']); ?>
                <span>/ day</span>
            </p>
        </div>

        <div class="vehicle-layout">
            <div class="vehicle-gallery">
                <?php if (!empty($vehicule['photo_url'])): ?>
                    <?php $imageUrl = preg_replace('/^\.\//', '/', $vehicule['photo_url']); ?>
                    <div class="main-image-wrap">
                        <img class="main-image" src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($vehicule['brand']); ?>">
                    </div>

                    <div class="thumbs">
                        <img class="thumb active" src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($vehicule['brand']); ?>">
                        <img class="thumb" src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($vehicule['brand']); ?>">
                        <img class="thumb" src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($vehicule['brand']); ?>">
                    </div>
                <?php endif; ?>
            </div>

            <aside class="vehicle-sidebar">
                <h2>Technical Specification</h2>

                <div class="spec-grid">
                    <div class="spec-card">
                        <span class="spec-label">Type</span>
                        <strong><?php echo escape($vehicule['type_name']); ?></strong>
                    </div>
                    <div class="spec-card">
                        <span class="spec-label">Transmission</span>
                        <strong><?php echo escape($vehicule['transmission']); ?></strong>
                    </div>
                    <div class="spec-card">
                        <span class="spec-label">Fuel</span>
                        <strong><?php echo escape($vehicule['fuel_type']); ?></strong>
                    </div>
                    <div class="spec-card">
                        <span class="spec-label">Air Conditioning</span>
                        <strong><?php echo $vehicule['air_conditioning'] ? 'Yes' : 'No'; ?></strong>
                    </div>
                    <div class="spec-card">
                        <span class="spec-label">Doors</span>
                        <strong>4</strong>
                    </div>
                    <div class="spec-card">
                        <span class="spec-label">Seats</span>
                        <strong>5</strong>
                    </div>
                </div>

                <a href="/vehicules/<?php echo escape($vehicule['id']); ?>/reservation" class="rent-btn">
                    Rent a car
                </a>
                <div class="equipment">
                    <h3>Car Equipment</h3>
                    <ul>
                        <li>ABS</li>
                        <li>Air Bags</li>
                        <li>Cruise Control</li>
                        <li>Air Conditioner</li>
                    </ul>
                </div>
            </aside>
        </div>
    </section>
</main>

<script>
    (() => {
        const main = document.querySelector('.main-image');
        const thumbs = document.querySelectorAll('.thumb');
        if (!main || !thumbs.length) return;

        thumbs.forEach(thumb => {
            thumb.addEventListener('click', () => {
                thumbs.forEach(t => t.classList.remove('active'));
                thumb.classList.add('active');
                main.src = thumb.src;
                main.alt = thumb.alt || main.alt;
            });
        });
    })();
</script>

<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
