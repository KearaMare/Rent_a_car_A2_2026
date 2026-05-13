<?php
ob_start();
require SRC . 'config/database.php';

$vehicleModel = new App\Models\VehicleModel($pdo);

$cars  = $vehicleModel->getAllCars();
$types = $vehicleModel->getVehicleTypes();
$gears = $vehicleModel->getGears();
$fuels = $vehicleModel->getFuels();
?>

<link rel="stylesheet" href="/style.css">
<link rel="stylesheet" href="/menu.css">
<link rel="stylesheet" href="/cardVehicle.css">

<section>
    <article class="artHero">
        <div class="divH1">
            <h1>Experience the road like never before</h1>
            <p class="pH1Desc">Rent a car in just a few taps. Fast, flexible, and affordable, your next ride is always ready, wherever and whenever you need it.</p>
            <a class="btnViewAll" href="/vehicles">View all cars</a>
        </div>

        <!-- Formulaire avec URLs en / -->
        <form id="searchForm" action="" method="GET">
            <h2 class="h2Form">Book your car</h2>
            
            <select id="vehiculeType" name="vehiculeType">
                <option value="all">vehicule type</option>
                <?php foreach($types as $type): ?>
                    <option value="<?= htmlspecialchars($type['vehicle_type_id']) ?>">
                        <?= htmlspecialchars($type['vehicle_type_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select id="EnergyType" name="EnergyType">
                <option value="all">Energy Type</option>
                <?php foreach($fuels as $fuel): ?>
                    <option value="<?= htmlspecialchars($fuel['fuel_type']) ?>">
                        <?= ucfirst(htmlspecialchars($fuel['fuel_type'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select id="gear" name="gear">
                <option value="all">Type of gear</option>
                <?php foreach($gears as $gear): ?>
                    <option value="<?= htmlspecialchars($gear['transmission']) ?>">
                        <?= ucfirst(htmlspecialchars($gear['transmission'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input class="inputSubmit" type="button" value="Book now" onclick="submitSearch()">
        </form>
    </article>

    <!-- Le reste de ta page reste identique -->
    <article class="artAboutUs">
        <div>
            <img src="/assets/loc.svg" alt="loc">
            <h3>Availability</h3>
            <p>A wide range of vehicles, available anytime, wherever you need them.</p>
        </div>
        <div>
            <img src="/assets/comfort.svg" alt="comfort">
            <h3>Comfort</h3>
            <p>Enjoy a smooth, relaxing drive with clean, modern, well-equipped cars.</p>
        </div>
        <div>
            <img src="/assets/wallet.svg" alt="wallet">
            <h3>Savings</h3>
            <p>Smart prices, no hidden fees — only pay when you actually drive.</p>
        </div>
    </article>

    <article>
        <hgroup>
            <h2>Choose the car that suits you</h2>
            <a href="/vehicles" class="view">View all →</a>
        </hgroup>
        <div class="divGridCar">
            <?php foreach($cars as $car): ?>
                <div class="divInfo">
                    <img src="<?= htmlspecialchars($car['image_url']) ?>" alt="voiture image">
                    <div>
                        <hgroup>
                            <h3><?= htmlspecialchars($car['brand']) ?></h3>
                            <p class="prix">$<?= htmlspecialchars($car['price_per_day']) ?></p>
                        </hgroup>
                        <div class="divInfoName">
                            <p><?= htmlspecialchars($car['model']) ?></p>
                            <p>per day</p>
                        </div>
                    </div>
                    <div class="divAllInfoPrecis">
                        <div class="divInfoPrecis">
                            <img src="/assets/gear.svg" alt="gear">
                            <p><?= htmlspecialchars($car['transmission']) ?></p>
                        </div>
                        <div class="divInfoPrecis">
                            <img src="/assets/essence.svg" alt="essence">
                            <p><?= htmlspecialchars($car['fuel_type']) ?></p>
                        </div>
                        <div class="divInfoPrecis">
                            <img src="/assets/glacon.svg" alt="glacon">
                            <p><?= !empty($car['air_conditioning']) ? 'Air Conditioning' : 'No Air Conditioning' ?></p>
                        </div>
                    </div>
                    <a class="btnDetails" href="/detail/<?= (int)$car['id'] ?>">View Details</a>
                </div>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<script>
// Soumission du formulaire en URLs propres avec /
function submitSearch() {
    const type  = document.getElementById('vehiculeType').value || 'all';
    const fuel  = document.getElementById('EnergyType').value || 'all';
    const gear  = document.getElementById('gear').value || 'all';

    const url = `/vehicles/${type}/${fuel}/${gear}`;
    window.location.href = url;
}
</script>

<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
?>