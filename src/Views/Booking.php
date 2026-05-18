<?php ob_start(); ?>
<link rel="stylesheet" href="/booking.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<h1>Reservation</h1>
<!-- liste des dates pour la réservation -->
<div class="grid">
    <div class="booking-card">
        <div>
            <h2><?= htmlspecialchars($car['brand'] . ' ' . $car['model']) ?></h2>
            <p><span>$<?= number_format($car['price_per_day'], 0) ?></span>/ day</p>
        </div>
        <img src="<?= htmlspecialchars('/' . ltrim($car['image_url'], '/')) ?>" alt="<?= htmlspecialchars($car['brand'] . ' ' . $car['model']) ?>" class="main-image">
        <div class="booking-thumbnails">
            <?php
            $thumbnails = [];
            if (!empty($car['photos'])) {
                foreach ($car['photos'] as $photo) {
                    $thumbnails[] = $photo['image_url'];
                    if (count($thumbnails) >= 3) {
                        break;
                    }
                }
            }
            if (empty($thumbnails)) {
                $thumbnails = [
                    $car['image_url'],
                    $car['image_url'],
                    $car['image_url'],
                ];
            }
            foreach ($thumbnails as $thumb): ?>
                <img src="<?= htmlspecialchars('/' . ltrim($thumb, '/')) ?>" alt="Thumbnail <?= htmlspecialchars($car['brand']) ?>" class="thumbnail">
            <?php endforeach; ?>
        </div>
    </div>
    <input type="date" class="date"/>
    <form action="" method="POST"> 
        <!-- inputs pour la réservation -->
        <input class="textinput" type="date" placeholder="Select a start Date">
        <input class="textinput" type="date" placeholder="Select a return Date">
        <input class="textinput" type="email" placeholder="Email">
        <div class="label">
            <input type="radio" id="Cruise_control" checked/>
            <label for="Cruise_control">Total price</label>
        </div>
        <!-- resever la voiture -->
        <button type="submit"><a href="/">Book Now</a></button>
    </form>
</div>
    <div class="divLooking">
        <div class="court">
            <h2>Looking for a car?</h2>
            <h3>+537 547-6401</h3>
            <p>Amet cras hac orci lacus. Faucibus ipsum arcu lectus nibh sapien bibendum ullamcorper in...</p>
        </div>
        <!-- redirect vers la page de home -->
        <button><a href="/">Book now</a></button>
    </div>
<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';