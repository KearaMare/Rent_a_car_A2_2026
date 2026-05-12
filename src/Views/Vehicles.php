<?php
ob_start();
require SRC . 'config/database.php';
$vehicleModel = new App\Models\VehicleModel($pdo);

// Récupération a parti du controller pour les données
$vehicleTypes = $vehicleModel->getVehicleTypes();
$gears        = $vehicleModel->getGears();
$fuels        = $vehicleModel->getFuels();
?>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="vehicles.css">
<link rel="stylesheet" href="cardVehicle.css">

<section class="vehicles-section">
    <article class="vehicles-header">
        <h2 class="h2Select">Select a vehicle group</h2>
    </article>

    <!-- Filtres -->
    <form method="GET" action="/vehicles" id="filterForm">

        <!-- 1. Vehicle Type -->
        <article class="filter-row">
            <div class="filter-buttons">
                <button type="button" class="filter-btn <?= empty($_GET['vehicle_type_id']) ? 'filter-btn--active' : '' ?>" 
                        data-filter="vehicle_type_id" data-value="">All vehicles</button>
                
                <?php foreach ($vehicleTypes as $type): ?>
                    <button type="button" class="filter-btn <?= (isset($_GET['vehicle_type_id']) && $_GET['vehicle_type_id'] == $type['vehicle_type_id']) ? 'filter-btn--active' : '' ?>" 
                            data-filter="vehicle_type_id" data-value="<?= $type['vehicle_type_id'] ?>">
                        <?= htmlspecialchars($type['vehicle_type_name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </article>

        <!-- 2. Fuel Type -->
        <article class="filter-row">
            <div class="filter-buttons">
                <button type="button" class="filter-btn <?= empty($_GET['fuel_type']) ? 'filter-btn--active' : '' ?>" 
                        data-filter="fuel_type" data-value="">All Energy type</button>
                
                <?php foreach ($fuels as $fuel): ?>
                    <button type="button" class="filter-btn <?= (isset($_GET['fuel_type']) && $_GET['fuel_type'] === $fuel['fuel_type']) ? 'filter-btn--active' : '' ?>" 
                            data-filter="fuel_type" data-value="<?= htmlspecialchars($fuel['fuel_type']) ?>">
                        <?= ucfirst(htmlspecialchars($fuel['fuel_type'])) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </article>

        <!-- 3. Transmission -->
        <article class="filter-row">
            <div class="filter-buttons">
                <button type="button" class="filter-btn <?= empty($_GET['transmission']) ? 'filter-btn--active' : '' ?>" 
                        data-filter="transmission" data-value="">All Type of gear</button>
                
                <?php foreach ($gears as $gear): ?>
                    <button type="button" class="filter-btn <?= (isset($_GET['transmission']) && $_GET['transmission'] === $gear['transmission']) ? 'filter-btn--active' : '' ?>" 
                            data-filter="transmission" data-value="<?= htmlspecialchars($gear['transmission']) ?>">
                        <?= ucfirst(htmlspecialchars($gear['transmission'])) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </article>

        <!-- Hidden fields -->
        <input type="hidden" name="vehicle_type_id" id="vehicle_type_id" value="<?= htmlspecialchars($_GET['vehicle_type_id'] ?? '') ?>">
        <input type="hidden" name="fuel_type" id="fuel_type" value="<?= htmlspecialchars($_GET['fuel_type'] ?? '') ?>">
        <input type="hidden" name="transmission" id="transmission" value="<?= htmlspecialchars($_GET['transmission'] ?? '') ?>">
    </form>

    <!-- Grid des voitures -->
    <div class="divGridCar">
        <?php if (empty($cars)): ?>
            <p style="text-align:center; padding:50px;">Aucune voiture ne correspond à vos filtres.</p>
        <?php else: ?>
            <?php foreach ($cars as $car): ?>
                <div class="divInfo">
                    <img src="<?= htmlspecialchars($car['image_url']) ?>" alt="<?= $car['brand'] ?> <?= $car['model'] ?>">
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
                        <?php if ($car['air_conditioning']): ?>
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
</section>
<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
?>
<script>
// Gestion des filtres (clic sur les boutons)
document.querySelectorAll('.filter-btn').forEach(button => {
    button.addEventListener('click', function () {
        const filterType = this.getAttribute('data-filter');
        const value = this.getAttribute('data-value');

        // Mise à jour du champ caché
        document.getElementById(filterType).value = value;

        // Mise à jour visuelle
        document.querySelectorAll(`[data-filter="${filterType}"]`).forEach(btn => {
            btn.classList.remove('filter-btn--active');
        });
        this.classList.add('filter-btn--active');

        // Soumission du formulaire
        document.getElementById('filterForm').submit();
    });
});
</script>