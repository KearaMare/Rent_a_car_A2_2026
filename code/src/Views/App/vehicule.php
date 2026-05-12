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

<main>
    <section id="psychedelic-wrapper" class="vehicleSelection">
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
    </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('filterForm');
            const wrapper = document.getElementById('psychedelic-wrapper');
            const buttons = form.querySelectorAll('button[type="submit"]');
            const preserveFields = ['type', 'energy', 'gear'];
            let running = false;

            const currentParams = new URLSearchParams(window.location.search);

            buttons.forEach(button => {
                button.addEventListener('click', function (event) {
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

                    document.body.classList.remove('psychedelic-active');
                    document.body.offsetWidth;
                    document.body.classList.add('psychedelic-active');
                    wrapper.classList.remove('psychedelic-active');
                    void wrapper.offsetWidth;
                    wrapper.classList.add('psychedelic-active');

                    buttons.forEach(btn => btn.disabled = true);

                    setTimeout(() => {
                        form.submit();
                    }, 5000);
                });
            });
        });
    </script>

<?php

$content = ob_get_clean();
require VIEWS . 'layout.php';