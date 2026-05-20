<?php ob_start(); ?>
<link rel="stylesheet" href="/style/detail.css">
<link rel="stylesheet" href="/style/vehicule.css">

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
                <!-- Main image -->
                <?php if (!empty($vehicule['photo_url'])): ?>
                    <?php $imageUrl = preg_replace('/^\.\//', '/', $vehicule['photo_url']); ?>
                    <div class="main-image-wrap">
                        <img class="main-image" src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($vehicule['brand']); ?>">
                    </div>

                    <!-- Thumbnail images -->
                    <div class="thumbs">
                        <img class="thumb active" src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($vehicule['brand']); ?>">
                        <img class="thumb" src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($vehicule['brand']); ?>">
                        <img class="thumb" src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($vehicule['brand']); ?>">
                    </div>
                <?php endif; ?>
            </div>

            <aside class="vehicle-sidebar">
                <h2>Technical Specification</h2>

                <!-- Specification cards -->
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
    <div class="div-others">
        <h2>Other cars</h2>
        <a href="/vehicules">View All <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <!-- Other Vehicles Section -->
    <section class="vehicule-section">
        <?php if (!empty($vehicules)): ?>
            <?php foreach ($vehicules as $v): ?>
                <div class="container">
                    <?php if (!empty($v['photo_url']) || !empty($v['image_url'])): ?>
                        <?php $imageUrl = preg_replace('/^\.\//', '/', $v['photo_url'] ?? $v['image_url']); ?>
                        <img src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($v['brand']); ?>">
                    <?php endif; ?>
                    <div class="container-name-car">
                        <div class="name-car">
                            <p class="title-car"><?php echo escape($v['brand']); ?></p>
                            <p class="type-car"><?php echo escape($v['type_name']); ?></p>
                        </div>
                        <div class="name-car">
                            <p>$<?php echo escape($v['price_per_day']); ?></p>
                            <span>per day</span>
                        </div>
                    </div>
                    <div class="specifications-div">
                        <p><img src="/images/gear-shift.svg" alt="gear-shift" class="img-height"> <?php echo escape($v['transmission']); ?></p>
                        <p><img src="/images/essence.svg" alt="essence" class="img-height"> <?php echo escape($v['fuel_type']); ?></p>
                        <p><img src="/images/air.svg" alt="air" class="img-height"> <?php echo escape($v['air_conditioning'] ? 'Air Conditioner' : 'no'); ?></p>
                    </div>
                    <a href="/vehicules/<?php echo escape($v['id']); ?>">
                        <button>View Details</button>
                    </a>
                </div>
            <?php endforeach; ?>
            <section class="vehicule-section">
            <?php else: ?>
                <p>Aucun véhicule disponible.</p>
            <?php endif; ?>
</main>

<script>
    // JavaScript pour la galerie d'images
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
