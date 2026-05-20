<?php
ob_start();

use MVC\Models\Vehicule;

$vehicleTypes = Vehicule::getVehicleTypes();
$energyTypes = Vehicule::getEnergyTypes();
$gearTypes = Vehicule::getGearTypes();
?>
<link rel="stylesheet" href="./style/homepage.css">
<link rel="stylesheet" href="./style/vehicule.css">
<main>
    <article class="first-art">
        <section>
            <h1>Experience the road like never before</h1>
            <p>Rent a car in just a few taps. Fast, flexible, and affordable, your next ride is always ready, wherever and whenever you need it.</p>
            <button><a href="/vehicules">View all cars</a></button>
        </section>
        <section class="sect-form">
            <h2>Book your car</h2>
            <form>
                <label>
                    <!-- Vehicle type -->
                    <select>
                        <option value="">Vehicule type</option>
                        <?php foreach($vehicleTypes as $type): ?>
                            <option value="<?php echo htmlspecialchars($type['name']) ?>"><?php echo htmlspecialchars($type['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <!-- Energy type -->
                    <select>
                        <option value="">Energy type</option>
                        <?php foreach($energyTypes as $energy): ?>
                            <option value="<?php echo htmlspecialchars($energy) ?>"><?php echo htmlspecialchars($energy) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <!-- Gear type -->
                    <select>
                        <option value="">Type of gear</option>
                        <?php foreach($gearTypes as $gear): ?>
                            <option value="<?php echo htmlspecialchars($gear) ?>"><?php echo htmlspecialchars($gear) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button type="submit">Book now</button>
            </form>
        </section>
    </article>
    <article class="sec-art">
        <section>
            <img src="/images/location.svg" alt="location" style="height: 64px; width: 64px;">
            <h3>Avaibility</h3>
            <p>A wide range of vehicles, available anytime, wherever you need them.</p>
        </section>
        <section>
            <img src="/images/comfort.svg" alt="comfort" style="height: 64px; width: 64px;">
            <h3>Comfort</h3>
            <p>
                Enjoy a smooth, relaxing drive with clean, modern, well-equipped cars.
            </p>
        </section>
        <section>
            <img src="/images/wallet.svg" alt="wallet" style="height: 64px; width: 64px;">
            <h3>Savings</h3>
            <p>Smart prices, no hidden fees — only pay when you actually drive.</p>
        </section>
    </article>
    <div class="choose-div">
        <p>Choose the car that suits you</p>
        <a href="/vehicules">View All <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <section class="vehicule-section">
        <!-- Vehicle cards -->
        <?php if (!empty($vehicules)): ?>
            <?php foreach ($vehicules as $vehicule): ?>
                <div class="container">
                    <?php if (!empty($vehicule['photo_url']) || !empty($vehicule['image_url'])): ?>
                        <?php $imageUrl = preg_replace('/^\.\//', '/', $vehicule['photo_url'] ?? $vehicule['image_url']); ?>
                        <img src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($vehicule['brand']); ?>">
                    <?php endif; ?>
                    <div class="container-name-car">
                        <div class="name-car">
                            <p class="title-car"><?php echo escape($vehicule['brand']); ?></p>
                            <p class="type-car"><?php echo escape($vehicule['type_name']); ?></p>
                        </div>
                        <div class="name-car">
                            <p>$<?php echo escape($vehicule['price_per_day']); ?></p>
                            <span>per day</span>
                        </div>
                    </div>
                    <div class="specifications-div">
                        <p><img src="./images/gear-shift.svg" alt="gear-shift" class="img-height"> <?php echo escape($vehicule['transmission']); ?></p>
                        <p> <img src="./images/essence.svg" alt="essence" class="img-height"><?php echo escape($vehicule['fuel_type']); ?></p>
                        <p> <img src="./images/air.svg" alt="air" class="img-height"><?php echo escape($vehicule['air_conditioning'] ? 'Air Conditioner' : 'no'); ?></p>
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
