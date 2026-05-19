<?php ob_start(); ?>
<link rel="stylesheet" href="/booking.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<h1>Reservation</h1>

<div class="grid">
    <div>
        <div>
            <h2><?php echo escape($vehicule['brand'] ?? 'BMW'); ?></h2>
            <p><span>€<?php echo escape($vehicule['price_per_day'] ?? '25'); ?></span> / day</p>
        </div>
        <?php
            $imageUrl = isset($vehicule['photo_url'])
                ? preg_replace('/^\.\//', '/', $vehicule['photo_url'])
                : '/assets/Img.svg';
        ?>
        <img src="<?php echo escape($imageUrl); ?>" alt="<?php echo escape($vehicule['brand'] ?? 'voiture'); ?>" width="100%">
        <div>
            <img src="/assets/test.svg" alt="">
            <img src="/assets/test.svg" alt="">
            <img src="/assets/test.svg" alt="">
        </div>
    </div>

    <div id="inlineCalendar"></div>

    <form action="" method="POST">
        <input class="textinput" id="startDate" type="date" name="startDate">
        <input class="textinput" id="endDate" type="date" name="endDate">
        <input class="textinput" type="email" placeholder="Email">
        <div class="label">
            <input type="radio" id="totalPriceRadio" />
            <label for="totalPriceRadio">Total price</label>
            <span id="totalPriceDisplay" style="display:none; font-weight:bold; color:#5937e0;"></span>
        </div>
        <button type="submit"><a href="/">Book Now</a></button>
    </form>
</div>

<div class="divLooking">
    <div class="court">
        <h2>Looking for a car?</h2>
        <h3>+537 547-6401</h3>
        <p>Amet cras hac orci lacus. Faucibus ipsum arcu lectus nibh sapien bibendum ullamcorper in...</p>
    </div>
    <button><a href="/">Book now</a></button>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const pricePerDay = <?php echo json_encode((float) ($vehicule['price_per_day'] ?? 25)); ?>;

        function updateTotalPrice(selectedDates) {
            const display = document.getElementById('totalPriceDisplay');
            const radio   = document.getElementById('totalPriceRadio');

            if (selectedDates.length < 2) {
                display.textContent = '';
                display.style.display = 'none';
                radio.checked = false;
                return;
            }

            const start = selectedDates[0];
            const end   = selectedDates[1];
            const days  = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
            const total = (days * pricePerDay).toFixed(2);

            display.textContent = `€${total} (${days} day${days > 1 ? 's' : ''})`;
            display.style.display = 'inline';
            radio.checked = true;
        }

        // Plages de dates déjà réservées (venant du controller PHP)
        const reservedRanges = <?php echo json_encode($reservedDates ?? []); ?>;

        flatpickr("#inlineCalendar", {
            inline: true,
            mode: "range",
            minDate: "today",
            dateFormat: "Y-m-d",
            disableMobile: true,
            // Désactive chaque date incluse dans une réservation existante
            disable: reservedRanges.map(function(range) {
                return { from: range.from, to: range.to };
            }),
            onChange: function(selectedDates, dateStr) {
                if (selectedDates[0]) {
                    document.getElementById('startDate').value = selectedDates[0].toISOString().split('T')[0];
                }
                if (selectedDates[1]) {
                    document.getElementById('endDate').value = selectedDates[1].toISOString().split('T')[0];
                }
                updateTotalPrice(selectedDates);
            }
        });
    });
</script>

<?php
$content = ob_get_clean();
require VIEWS . 'Layout.php';
