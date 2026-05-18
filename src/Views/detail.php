<?php
ob_start();
require SRC . 'config/database.php';

$vehicleModel = new App\Models\VehicleModel($pdo);

$car = $vehicleModel->getFullCar((int)$id);
$otherCars = $vehicleModel->getAllCars();
?>

<link rel="stylesheet" href="/style.css">
<link rel="stylesheet" href="/detail.css">

<section class="detail-section">
<!-- information sur la voiture -->
    <div class="P1">
        <div>
            <div>
                <div class="main-info">
                    <h1><?= htmlspecialchars($car['brand']) ?> <?= htmlspecialchars($car['model']) ?></h1>
                    <p><span class="prix-big">$<?= number_format($car['price_per_day'], 0) ?></span> / day</p>
                </div>
                <img src="<?= htmlspecialchars('/' . ltrim($car['image_url'], '/')) ?>" 
                     alt="<?= htmlspecialchars($car['brand'] . ' ' . $car['model']) ?>" 
                     class="main-image">
            </div>

            <!-- Galerie miniatures -->
            <div class="thumbnails">
                <?php if (!empty($car['photos'])): ?>
                    <?php foreach ($car['photos'] as $photo): ?>
                        <img src="<?= htmlspecialchars('/' . ltrim($photo['image_url'], '/')) ?>" 
                             alt="Photo <?= htmlspecialchars($car['brand']) ?>" 
                             class="thumbnail">
                    <?php endforeach; ?>
                <?php else: ?>
                    <img src="<?= htmlspecialchars('/' . ltrim($car['image_url'], '/')) ?>" alt="" class="thumbnail">
                    <img src="<?= htmlspecialchars('/' . ltrim($car['image_url'], '/')) ?>" alt="" class="thumbnail">
                    <img src="<?= htmlspecialchars('/' . ltrim($car['image_url'], '/')) ?>" alt="" class="thumbnail">
                <?php endif; ?>
            </div>
        </div>

        <div class="specif">
            <h2>Technical Specification</h2>
            
            <div class="grid">
                <div class="categori">
                    <img src="/assets/gear.svg" alt="">
                    <div>
                        <p>Gear Box</p>
                        <p><?= htmlspecialchars(ucfirst($car['transmission'])) ?></p>
                    </div>
                </div>
                <div class="categori">
                    <img src="/assets/energy.svg" alt="">
                    <div>
                        <p>Energy type</p>
                        <p><?= htmlspecialchars(ucfirst($car['fuel_type'])) ?></p>
                    </div>
                </div>
                <div class="categori">
                    <img src="/assets/car-type.svg" alt="">
                    <div>
                        <p>Type</p>
                        <p><?= htmlspecialchars($car['vehicle_type_name']) ?></p>
                    </div>
                </div>
                <div class="categori">
                    <img src="/assets/doors.svg" alt="">
                    <div>
                        <p>Doors</p>
                        <p><?= htmlspecialchars($car['doors']) ?></p>
                    </div>
                </div>
                <div class="categori">
                    <img src="/assets/glacon.svg" alt="">
                    <div>
                        <p>Air Conditioner</p>
                        <p><?= $car['air_conditioning'] ? 'Yes' : 'No' ?></p>
                    </div>
                </div>
                <div class="categori">
                    <img src="/assets/seats.svg" alt="">
                    <div>
                        <p>Seats</p>
                        <p><?= htmlspecialchars($car['seats']) ?></p>
                    </div>
                </div>
            </div>

            <button>
                <!-- redirect vers la page de booking -->
                <a class="aBooking" href="/booking/<?= (int)$car['id'] ?>">Rent this car</a>
            </button>

            <div>
                <!-- liste des équipements -->
                <p class="equip">Car Equipment</p>
                <div class="flex">
                    <?php if (!empty($car['equipments'])): ?>
                        <?php foreach (array_chunk($car['equipments'], 3) as $chunk): ?>
                            <div>
                                <?php foreach ($chunk as $equip): ?>
                                    <div>
                                        <input type="checkbox" checked disabled>
                                        <label><?= htmlspecialchars($equip) ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Aucun équipement disponible.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Other Cars -->
    <div class="P2">
        <div class="other">
            <h2>Other cars you may like</h2>
            <a href="/vehicles" class="flech">
                View All 
                <img src="/assets/arrow-right.svg" alt="">
            </a>
        </div>

        <div class="grid">
            <!-- liste des autres voitures -->
            <?php 
            $count = 0;
            foreach ($otherCars as $other): 
                if ((int)$other['id'] === (int)$car['id']) continue;
                if ($count >= 4) break;
                $count++;
            ?>
                <div class="categori centre">
                    <img src="<?= htmlspecialchars('/' . ltrim($other['image_url'], '/')) ?>" alt="<?= htmlspecialchars($other['brand'] . ' ' . $other['model']) ?>" class="voiture">
                    <div class="group">
                        <hgroup>
                            <h3><?= htmlspecialchars($other['brand']) ?> <?= htmlspecialchars($other['model']) ?></h3>
                            <p class="prix">$<?= number_format($other['price_per_day'], 0) ?></p>
                        </hgroup>
                        <div class="divInfoName">
                            <p><?= htmlspecialchars($other['vehicle_type_name']) ?></p>
                            <p>per day</p>
                        </div>
                    </div>
                    <div class="divAllInfoPrecis">
                        <div class="divInfoPrecis">
                            <img src="/assets/gear.svg" alt="gear">
                            <p><?= htmlspecialchars($other['transmission']) ?></p>
                        </div>
                        <div class="divInfoPrecis">
                            <img src="/assets/essence.svg" alt="essence">
                            <p><?= htmlspecialchars($other['fuel_type']) ?></p>
                        </div>
                        <?php if (!empty($other['air_conditioning'])): ?>
                        <div class="divInfoPrecis">
                            <img src="/assets/glacon.svg" alt="glacon">
                            <p>Air Conditioner</p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <a href="/detail/<?= (int)$other['id'] ?>" class="btnDetails">View Details</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</section>

<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
?>