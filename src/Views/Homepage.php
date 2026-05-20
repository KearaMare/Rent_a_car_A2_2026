<?php
ob_start();

// Connexion BDD et modèle
require SRC . 'config/database.php';

$vehicleModel = new App\Models\VehicleModel($pdo);

// Données de la page
$cars  = $vehicleModel->getAllCars();
$types = $vehicleModel->getVehicleTypes();
$gears = $vehicleModel->getGears();
$fuels = $vehicleModel->getFuels();
?>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="menu.css">
<link rel="stylesheet" href="cardVehicle.css">

<section>

    <!-- Hero : accroche + formulaire de recherche -->
    <article class="artHero">

        <div class="divH1">
            <h1>Experience the road like never before</h1>
            <p class="pH1Desc">Rent a car in just a few taps. Fast, flexible, and affordable, your next ride is always ready, wherever and whenever you need it.</p>
            <a class="btnViewAll" href="/vehicles">View all cars</a>
        </div>

        <form id="vehicleSearchForm" action="/vehicles" method="get">
            <h2 class="h2Form">Book your car</h2>

            <!-- Type de véhicule -->
            <select name="vehiculeType" id="vehiculeType">
                <option value="">Vehicle type</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?= htmlspecialchars($type['vehicle_type_id']) ?>">
                        <?= htmlspecialchars($type['vehicle_type_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Carburant -->
            <select name="EnergyType" id="EnergyType">
                <option value="">Energy type</option>
                <?php foreach ($fuels as $fuel): ?>
                    <option value="<?= htmlspecialchars($fuel['fuel_type'] ?? '') ?>">
                        <?= htmlspecialchars($fuel['fuel_type'] ?? '') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Boîte de vitesse -->
            <select name="gear" id="gear">
                <option value="">Type of gear</option>
                <?php foreach ($gears as $gear): ?>
                    <option value="<?= htmlspecialchars($gear['transmission'] ?? '') ?>">
                        <?= htmlspecialchars($gear['transmission'] ?? '') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input class="inputSubmit" type="submit" value="Book now">
        </form>
        <script>
            document.getElementById('vehicleSearchForm').addEventListener('submit', function(event) {
                event.preventDefault();

                const type = document.getElementById('vehiculeType').value || 'all';
                const fuel = document.getElementById('EnergyType').value || 'all';
                const transmission = document.getElementById('gear').value || 'all';

                window.location.href = '/vehicles/' + encodeURIComponent(type) + '/' + encodeURIComponent(fuel) + '/' + encodeURIComponent(transmission);
            });
        </script>

    </article>

<section>
    <!-- 3 arguments clés -->
    <article class="artAboutUs">

        <div>
            <img src="/assets/loc.svg" alt="Localisation">
            <h3>Availability</h3>
            <p>A wide range of vehicles, available anytime, wherever you need them.</p>
        </div>

        <div>
            <img src="/assets/comfort.svg" alt="Confort">
            <h3>Comfort</h3>
            <p>Enjoy a smooth, relaxing drive with clean, modern, well-equipped cars.</p>
        </div>

        <div>
            <img src="/assets/wallet.svg" alt="Économies">
            <h3>Savings</h3>
            <p>Smart prices, no hidden fees — only pay when you actually drive.</p>
        </div>

    </article>


    <!-- Grille des véhicules -->
    <article>
        <hgroup class="hgroupChoose">
            <h2>Choose the car that suits you</h2>
            <a href="/vehicles" class="view">View all <img src="/assets/arrow-right.svg" alt="arrow right"></a>
        </hgroup>

        <div class="divGridCar">

            <?php foreach ($cars as $car): ?>

                <div class="divInfo">

                    <img class="imgVoiture" src="<?= htmlspecialchars($car['image_url']) ?>" alt="Photo du véhicule">

                    <!-- Marque, modèle et prix -->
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

                    <!-- Boîte, carburant, clim -->
                    <div class="divAllInfoPrecis">

                        <div class="divInfoPrecis">
                            <img src="/assets/gear.svg" alt="Boîte de vitesse">
                            <p><?= htmlspecialchars($car['transmission']) ?></p>
                        </div>

                        <div class="divInfoPrecis">
                            <img src="/assets/essence.svg" alt="Carburant">
                            <p><?= htmlspecialchars($car['fuel_type']) ?></p>
                        </div>

                        <div class="divInfoPrecis">
                            <img src="/assets/glacon.svg" alt="Climatisation">
                            <?php
                                if (isset($car['air_conditioning'])) {
                                    $acLabel = $car['air_conditioning'] ? 'Air Conditioning' : 'No Air Conditioning';
                                } else {
                                    $acLabel = 'N/A';
                                }
                            ?>
                            <p><?= htmlspecialchars($acLabel) ?></p>
                        </div>
                    </div>
                    <a class="btnDetails" href="/detail/<?= htmlspecialchars($car['id']) ?>">View Details</a>
                </div>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
?>