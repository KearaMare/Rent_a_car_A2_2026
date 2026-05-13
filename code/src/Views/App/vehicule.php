<?php
ob_start();

use MVC\Models\Vehicule;

$selectedType = $_GET['type'] ?? null;
$selectedEnergy = $_GET['energy'] ?? null;
$selectedGear = $_GET['gear'] ?? null;
$selectedSort = $_GET['sort'] ?? null;

$vehicleTypes = Vehicule::getVehicleTypes();
$energyTypes = Vehicule::getEnergyTypes();
$gearTypes = Vehicule::getGearTypes();

$vehicles = Vehicule::getFilteredVehicles($selectedType, $selectedEnergy, $selectedGear, $selectedSort);
?>
<link rel="stylesheet" href="./style/vehicule.css">
<link rel="stylesheet" href="./style/vehicules.css">
<main>
    <section class="vehicleSelection">
        <h1>Select a vehicle group</h1>

        <!-- Vehicle Type Filter -->
        <div class="filter-group">
            <form id="filterForm" method="GET">
                <div class="filter-row">
                    <button type="submit" name="type" value="" class="filter-btn <?php echo !$selectedType ? 'active' : ''; ?>">
                        All vehicles
                    </button>
                    <?php foreach ($vehicleTypes as $type): ?>
                        <button type="submit" name="type" value="<?php echo $type['id']; ?>" class="filter-btn <?php echo $selectedType == $type['id'] ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($type['name']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- Energy Type Filter -->
                <div class="filter-row">
                    <button type="submit" name="energy" value="" class="filter-btn <?php echo !$selectedEnergy ? 'active' : ''; ?>">
                        All Energy type
                    </button>
                    <?php foreach ($energyTypes as $energy): ?>
                        <button type="submit" name="energy" value="<?php echo htmlspecialchars($energy); ?>" class="filter-btn <?php echo $selectedEnergy == $energy ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($energy); ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- Gear Type Filter -->
                <div class="filter-row">
                    <button type="submit" name="gear" value="" class="filter-btn <?php echo !$selectedGear ? 'active' : ''; ?>">
                        All Type of gear
                    </button>
                    <?php foreach ($gearTypes as $gear): ?>
                        <button type="submit" name="gear" value="<?php echo htmlspecialchars($gear); ?>" class="filter-btn <?php echo $selectedGear == $gear ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($gear); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </form>
        </div>

        <!-- Display Vehicles -->
        <div class="vehicles-container">
            <?php foreach ($vehicles as $vehicle): ?>
                <div class="vehicle-card">
                    <?php if ($vehicle['photo_url']): ?>
                        <img src="<?php echo htmlspecialchars($vehicle['photo_url']); ?>" alt="<?php echo htmlspecialchars($vehicle['type_name']); ?>" class="vehicle-image">
                    <?php endif; ?>
                    <h3><?php echo htmlspecialchars($vehicle['type_name']); ?></h3>
                </div>
            <?php endforeach; ?>
        </div>

        <section class="vehicule-section">
            <?php if (!empty($vehicules2)): ?>
                <?php foreach ($vehicules2 as $vehicule): ?>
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
        <section class="logo-brands">
            <img src="/images/Logo.svg" alt="">
            <img src="/images/Logo-1.svg" alt="">
            <img src="/images/Logo-2.svg" alt="">
            <img src="/images/Logo-3.svg" alt="">
            <img src="/images/Logo-4.svg" alt="">
            <img src="/images/Logo-5.svg" alt="">
        </section>
        <div id="miku-overlay" class="miku-overlay">
            <img src="https://media.tenor.com/XxQd8QPJMl8AAAAC/hatsune-miku-dance.gif" alt="Hatsune Miku dancing">
        </div>

    </section>
   </main>

</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('filterForm');
        const overlay = document.getElementById('miku-overlay');
        const buttons = form.querySelectorAll('button[type="submit"]');
        const preserveFields = ['type', 'energy', 'gear'];
        let running = false;

        const currentParams = new URLSearchParams(window.location.search);

        buttons.forEach(button => {
            button.addEventListener('click', function(event) {
                if (running) return;
                event.preventDefault();
                running = true;

                const clickName = button.name;
                const clickValue = button.value;

                // preserve current filter state, then set the clicked button value
                preserveFields.forEach(name => {
                    const existing = form.querySelector('input[name="' + name + '"]');
                    if (existing) {
                        existing.remove();
                    }

                    const value = name === clickName ? clickValue : currentParams.get(name) || '';
                    if (value !== null && value !== undefined) {
                        const hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = name;
                        hidden.value = value;
                        form.appendChild(hidden);
                    }
                });

                form.submit();
            });
        });
    });
</script>

<?php

$content = ob_get_clean();
require VIEWS . 'layout.php';
