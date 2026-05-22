<?php
ob_start();
require SRC . 'config/database.php';

$vehicleModel = new App\Models\VehicleModel($pdo);
$car          = $vehicleModel->getFullCar((int)$id);
$otherCars    = $vehicleModel->getAllCars();

// ── Helper : résout image_url → chemin web /assets/xxx ──────
function resolveCarImage(string $imageUrl, string $fallback = '/assets/Img.svg'): string {
    $imageUrl = ltrim($imageUrl, '/');
    if (empty($imageUrl)) return $fallback;
    if (!str_starts_with($imageUrl, 'assets/')) {
        $imageUrl = 'assets/' . basename($imageUrl);
    }
    return '/' . $imageUrl;
}

// Image principale + miniatures
$mainImage = resolveCarImage($car['image_url'] ?? '');
$thumbs    = array_slice($car['photos'] ?? [], 0, 2);
?>

<link rel="stylesheet" href="/style.css">
<link rel="stylesheet" href="/detail.css">
<style>
.active-thumb { filter: none !important; opacity: 1 !important; outline: 2px solid #5937e0; }
</style>

<section class="detail-section">
    <div class="P1">

        <!-- Colonne gauche : image + miniatures -->
        <div>
            <div>
                <div class="main-info">
                    <h1><?= htmlspecialchars($car['brand']) ?> <?= htmlspecialchars($car['model']) ?></h1>
                    <p><span class="prix-big">$<?= number_format($car['price_per_day'], 0) ?></span> / day</p>
                </div>
                <img id="mainCarImg"
                     src="<?= htmlspecialchars($mainImage) ?>"
                     alt="<?= htmlspecialchars($car['brand'] . ' ' . $car['model']) ?>"
                     class="main-image">
            </div>

            <div class="thumbnails">
                <!-- 1ère miniature = image principale -->
                <img src="<?= htmlspecialchars($mainImage) ?>"
                     alt="principal"
                     class="thumbnail active-thumb"
                     onclick="switchImg(this, '<?= htmlspecialchars($mainImage) ?>')">

                <!-- 2e et 3e = vehicle_photo -->
                <?php foreach ($thumbs as $photo):
                    $thumbUrl = resolveCarImage($photo['image_url'] ?? '');
                ?>
                    <img src="<?= htmlspecialchars($thumbUrl) ?>"
                         alt="photo"
                         class="thumbnail"
                         onclick="switchImg(this, '<?= htmlspecialchars($thumbUrl) ?>')">
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Colonne droite : spécifications -->
        <div class="specif">
            <h2>Technical Specification</h2>

            <div class="grid">
                <div class="categori">
                    <img src="/assets/gear.svg" alt="">
                    <div><p>Gear Box</p><p><?= htmlspecialchars(ucfirst($car['transmission'])) ?></p></div>
                </div>
                <div class="categori">
                    <img src="/assets/energy.svg" alt="">
                    <div><p>Energy type</p><p><?= htmlspecialchars(ucfirst($car['fuel_type'])) ?></p></div>
                </div>
                <div class="categori">
                    <img src="/assets/car-type.svg" alt="">
                    <div><p>Type</p><p><?= htmlspecialchars($car['vehicle_type_name']) ?></p></div>
                </div>
                <div class="categori">
                    <img src="/assets/doors.svg" alt="">
                    <div><p>Doors</p><p><?= htmlspecialchars($car['doors']) ?></p></div>
                </div>
                <div class="categori">
                    <img src="/assets/glacon.svg" alt="">
                    <div><p>Air Conditioner</p><p><?= $car['air_conditioning'] ? 'Yes' : 'No' ?></p></div>
                </div>
                <div class="categori">
                    <img src="/assets/seats.svg" alt="">
                    <div><p>Seats</p><p><?= htmlspecialchars($car['seats']) ?></p></div>
                </div>
            </div>

            <button>
                <a class="aBooking" href="/booking/<?= (int)$car['id'] ?>">Rent this car</a>
            </button>

            <div>
                <p class="equip">Car Equipment</p>
                <div class="flex">
                    <?php if (!empty($car['equipments'])): ?>
                        <?php foreach (array_chunk($car['equipments'], 3) as $chunk): ?>
                            <div class="divAllCheck">
                                <?php foreach ($chunk as $equip): ?>
                                    <div class="divCheck">
                                        <img src="/assets/checkbox.svg" alt="checkbox">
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
            <a href="/vehicles" class="flech">View All <img src="/assets/arrow-right.svg" alt=""></a>
        </div>

        <div class="grid">
            <?php
            $count = 0;
            foreach ($otherCars as $other):
                if ((int)$other['id'] === (int)$car['id']) continue;
                if ($count >= 4) break;
                $count++;
                $otherImg = resolveCarImage($other['image_url'] ?? '');
            ?>
                <div class="categori centre">
                    <img src="<?= htmlspecialchars($otherImg) ?>"
                         alt="<?= htmlspecialchars($other['brand'] . ' ' . $other['model']) ?>"
                         class="voiture">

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

<script>
function switchImg(thumb, url) {
    document.getElementById('mainCarImg').src = url;
    document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active-thumb'));
    thumb.classList.add('active-thumb');
}
</script>

<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
?>