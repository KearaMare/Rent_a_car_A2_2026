<?php
ob_start();
require SRC . 'config/database.php';
$vehicleModel = new App\Models\VehicleModel($pdo);

// Récupération a parti du controller pour les données
$cars = $vehicleModel->getAllCars();
$types = $vehicleModel->getVehicleTypes();
$gears = $vehicleModel->getGears();
$fuels = $vehicleModel->getFuels();
?>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="menu.css">
<link rel="stylesheet" href="cardVehicle.css">
        <section>
            <article class="artHero">
                <div class="divH1">
                    <h1>Experience the road like never before</h1>
                    <p class="pH1Desc">Rent a car in just a few taps. Fast, flexible, and affordable, your next ride is always ready, wherever and whenever you need it.</p>
                    <a class="btnViewAll" href="/vehicles">View all cars</a>
                </div>
                <form action="">
                    <h2 class="h2Form">Book your car</h2>
                    <select name="vehiculeType" id="vehiculeType">
                        <option value="">vehicule type</option>
                        <?php foreach($types as $type): ?>
                            <option value="<?php echo htmlspecialchars($type['vehicle_type_id']); ?>">
                                <?php echo htmlspecialchars($type['vehicle_type_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <select name="EnergyType" id="EnergyType">
                        <option value="">Energy Type</option>
                        <?php foreach($fuels as $fuel): ?>
                            <option value="<?php echo htmlspecialchars($fuel['fuel_type'] ?? ''); ?>">
                                <?php echo htmlspecialchars($fuel['fuel_type'] ?? ''); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <select name="Type of gear" id="gear">
                        <option value="">Type of gear</option>
                        <?php foreach($gears as $gear): ?>
                            <option value="<?php echo htmlspecialchars($gear['transmission'] ?? ''); ?>">
                                <?php echo htmlspecialchars($gear['transmission'] ?? ''); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input class="inputSubmit" type="submit" value="Book now">
                </form>
            </article>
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
                    <p class="view">View all -></p>
                </hgroup>
                <div class="divGridCar">


                <?php foreach($cars as $car):?>
                    <div class="divInfo">
                        <img src="<?php echo htmlspecialchars($car['image_url']); ?>" alt="voiture image">
                        <div>
                            <hgroup>
                                <h3><?php echo htmlspecialchars($car['brand']); ?></h3>
                                <p class="prix">$<?php echo htmlspecialchars($car['price_per_day']); ?></p>
                            </hgroup>
                            <div class="divInfoName">
                                <p><?php echo htmlspecialchars($car['model']); ?></p>
                                <p>per day</p>
                            </div>
                        </div>
                        <div class="divAllInfoPrecis">
                            <div class="divInfoPrecis">
                                <img src="/assets/gear.svg" alt="gear">
                                <p><?php echo htmlspecialchars($car['transmission']); ?></p>
                            </div>
                            <div class="divInfoPrecis">
                                <img src="/assets/essence.svg" alt="essence">
                                <p><?php echo htmlspecialchars($car['fuel_type']); ?></p>
                            </div>
                            <div class="divInfoPrecis">
                                <img src="/assets/glacon.svg" alt="glacon">
                                <p><?php echo htmlspecialchars(isset($car['air_conditioning']) ? ($car['air_conditioning'] ? 'Air Conditioning' : 'No Air Conditioning') : 'N/A'); ?></p>
                            </div>
                        </div>
                        <a class="btnDetails" href="/detail/<?php echo htmlspecialchars($car['id']); ?>">View Details</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </article>
        </section>
<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
?>