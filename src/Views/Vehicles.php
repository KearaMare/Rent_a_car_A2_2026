<?php
ob_start();
require SRC . 'config/database.php';

$vehicleModel = new App\Models\VehicleModel($pdo);

// Récupération des filtres depuis l'URL (/vehicles/:type/:fuel/:transmission)
$type         = $type ?? null;
$fuel         = $fuel ?? null;
$transmission = $transmission ?? null;

if ($type === 'all' || $type === 'All')               $type = null;
if ($fuel === 'all' || $fuel === 'All')               $fuel = null;
if ($transmission === 'all' || $transmission === 'All') $transmission = null;

$cars         = $vehicleModel->getCarBySearch(
    $type ? (int)$type : null,
    $fuel,
    $transmission
);
$vehicleTypes = $vehicleModel->getVehicleTypes();
$gears        = $vehicleModel->getGears();
$fuels        = $vehicleModel->getFuels();

// ── Helper : résout image_url → chemin web /assets/xxx ──────
function resolveCarImage(string $imageUrl, string $fallback = '/assets/Img.svg'): string {
    $imageUrl = ltrim($imageUrl, '/');
    if (empty($imageUrl)) return $fallback;
    if (!str_starts_with($imageUrl, 'assets/')) {
        $imageUrl = 'assets/' . basename($imageUrl);
    }
    return '/' . $imageUrl;
}
?>

<link rel="stylesheet" href="/style.css">
<link rel="stylesheet" href="/vehicles.css">
<link rel="stylesheet" href="/cardVehicle.css">

<section class="vehicles-section">

    <article class="vehicles-header">
        <h1 class="h2Select">Select a vehicle group</h1>
    </article>

    <!-- Filtre par type de véhicule -->
    <div class="filter-row">
        <div class="filter-buttons">
            <a href="/vehicles/all/<?= $fuel ?? 'all' ?>/<?= $transmission ?? 'all' ?>"
               class="filter-btn <?= !$type ? 'filter-btn--active' : '' ?>">All vehicles</a>

            <?php foreach ($vehicleTypes as $vt): ?>
                <a href="/vehicles/<?= $vt['vehicle_type_id'] ?>/<?= $fuel ?? 'all' ?>/<?= $transmission ?? 'all' ?>"
                   class="filter-btn <?= ($type == $vt['vehicle_type_id']) ? 'filter-btn--active' : '' ?>">
                    <?= htmlspecialchars($vt['vehicle_type_name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Filtre par carburant -->
    <div class="filter-row">
        <div class="filter-buttons">
            <a href="/vehicles/<?= $type ?? 'all' ?>/all/<?= $transmission ?? 'all' ?>"
               class="filter-btn <?= !$fuel ? 'filter-btn--active' : '' ?>">All Energy type</a>

            <?php foreach ($fuels as $f): ?>
                <a href="/vehicles/<?= $type ?? 'all' ?>/<?= $f['fuel_type'] ?>/<?= $transmission ?? 'all' ?>"
                   class="filter-btn <?= ($fuel === $f['fuel_type']) ? 'filter-btn--active' : '' ?>">
                    <?= ucfirst(htmlspecialchars($f['fuel_type'])) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Filtre par boîte de vitesse -->
    <div class="filter-row">
        <div class="filter-buttons">
            <a href="/vehicles/<?= $type ?? 'all' ?>/<?= $fuel ?? 'all' ?>/all"
               class="filter-btn <?= !$transmission ? 'filter-btn--active' : '' ?>">All Type of gear</a>

            <?php foreach ($gears as $g): ?>
                <a href="/vehicles/<?= $type ?? 'all' ?>/<?= $fuel ?? 'all' ?>/<?= $g['transmission'] ?>"
                   class="filter-btn <?= ($transmission === $g['transmission']) ? 'filter-btn--active' : '' ?>">
                    <?= ucfirst(htmlspecialchars($g['transmission'])) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Grille des véhicules -->
    <div class="divGridCar">

        <?php if (empty($cars)): ?>
            <p style="text-align:center; padding:60px; font-size:1.2rem;">
                Aucune voiture ne correspond à vos filtres.
            </p>

        <?php else: ?>
            <?php foreach ($cars as $car):
                $webPath = resolveCarImage($car['image_url'] ?? '');
            ?>
                <div class="divInfo">

                    <img class="imgVoiture"
                         src="<?= htmlspecialchars($webPath) ?>"
                         alt="<?= htmlspecialchars($car['brand'] . ' ' . $car['model']) ?>">

                    <div>
                        <hgroup>
                            <h3><?= htmlspecialchars($car['brand']) ?> <?= htmlspecialchars($car['model']) ?></h3>
                            <p class="prix">$<?= number_format($car['price_per_day'], 0) ?></p>
                        </hgroup>
                        <div class="divInfoName">
                            <p><?= htmlspecialchars($car['vehicle_type_name']) ?></p>
                            <p>per day</p>
                        </div>
                    </div>

                    <div class="divAllInfoPrecis">
                        <div class="divInfoPrecis">
                            <img src="/assets/gear.svg" alt="gear">
                            <p><?= htmlspecialchars($car['transmission']) ?></p>
                        </div>
                        <div class="divInfoPrecis">
                            <img src="/assets/essence.svg" alt="fuel">
                            <p><?= htmlspecialchars($car['fuel_type']) ?></p>
                        </div>
                        <?php if (!empty($car['air_conditioning'])): ?>
                        <div class="divInfoPrecis">
                            <img src="/assets/glacon.svg" alt="AC">
                            <p>Air Conditioner</p>
                        </div>
                        <?php endif; ?>
                    </div>

                    <a href="/detail/<?= (int)$car['id'] ?>" class="btnDetails">View Details</a>

                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
        <div class="divBrand">
            <img src="assets/Toyota.svg" alt="brand">
            <img src="assets/Ford.svg" alt="brand">
            <img src="assets/Mercedes.svg" alt="brand">
            <img src="assets/Jeep.svg" alt="brand">
            <img src="assets/BMW.svg" alt="brand">
            <img src="assets/Audi.svg" alt="brand">
        </div>
</section>

<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
?>