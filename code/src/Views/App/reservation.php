<?php
ob_start();

require_once __DIR__ . "/../../Models/Vehicule.php";

use MVC\Models\Vehicule;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $startDate = $_POST["startDate"] ?? null;
    $endDate = $_POST["endDate"] ?? null;
    $email = $_POST["email"] ?? null;

    if (!$startDate || !$endDate || !$email) {
        die("Champs manquants");
    }

    Vehicule::setReservation($startDate, $endDate, $email);

    echo "You reservation is confirmed";
}
?>
<link rel="stylesheet" href="/style/detail.css">
<link rel="stylesheet" href="/style/reservation.css">

<main>
    <h1>Reservation</h1>
    <article class="a">
        <section class="sec1">
            <?php if (!empty($vehicule)): ?>
                <?php $imageUrl = preg_replace('/^\.\//', '/', $vehicule['photo_url']); ?>

                <span><?php echo escape($vehicule['brand']); ?></span>

                <div>
                    <p>
                        €<?php echo escape($vehicule['price_per_day']); ?>
                        <span>/ day</span>
                    </p>
                </div>

                <div>
                    <img src="<?php echo escape($imageUrl); ?>"
                        alt="<?php echo escape($vehicule['brand']); ?>"
                        width="100%">
                </div>
            <?php else: ?>
                <p>Aucune voiture sélectionnée.</p>
            <?php endif; ?>
        </section>
        <section class="sec2">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
            <input type="text" id="myDate" />
            <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
            <script>
                const fp = flatpickr("#myDate", {
                    dateFormat: "Y-m-d"
                });
                fp.open();
            </script>
        </section>
        <section>
            <div class="booking-form">
                <input type="date" id="startDate" placeholder="Select a start Date" />
                <input type="date" id="returnDate" placeholder="Select a return Date" />
                <input type="email" id="email" placeholder="Email" />
                <div class="total-price" id="totalPriceToggle" style="cursor:pointer;">
                    <input type="radio" id="totalPriceRadio">
                    <span>Total price</span>
                    <span id="totalPriceDisplay" style="display:none; margin-left: 10px; font-weight: bold;"></span>
                </div>
                <button class="rent-btn" type="button" id="bookBtn">Book Now</button>
            </div>
        </section>

    </article>
    <article class="info">
        <h1 class="title">Looking for a car?</h1>
        <span class="tel">+537 547-6401</span>
        <p class="p">Amet cras hac orci lacus. Faucibus ipsum arcu lectus nibh sapien bibendum ullamcorper in...</p>
        <button class="book">Book now</button>
    </article>
</main>

<script>
    const pricePerDay = <?php echo json_encode((float) ($vehicule['price_per_day'] ?? 0)); ?>;

    function updateTotalPrice() {
        const startDate = document.getElementById('startDate').value;
        const returnDate = document.getElementById('returnDate').value;
        const display = document.getElementById('totalPriceDisplay');
        const radio = document.getElementById('totalPriceRadio');

        // Reset display if dates are not selected or invalid 
        // Validate that both dates are selected
        // Validate that return date is after start date 
        // Calculate total price based on number of days and price per day

        if (!startDate || !returnDate) {
            display.textContent = '';
            display.style.display = 'none';
            radio.checked = false;
            return;
        }

        const start = new Date(startDate);
        const end = new Date(returnDate);

        // Validate that return date is after start date

        if (end <= start) {
            display.textContent = 'Return date must be after start date.';
            display.style.display = 'inline';
            radio.checked = false;
            return;
        }

        const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
        const total = (days * pricePerDay).toFixed(2);

        // Display total price with correct pluralization
        display.textContent = `€${total} (${days} day${days > 1 ? 's' : ''})`;
        display.style.display = 'inline';
        radio.checked = true;
    }

    document.getElementById('startDate').addEventListener('change', updateTotalPrice);
    document.getElementById('returnDate').addEventListener('change', updateTotalPrice);
</script>
<script>
    document.getElementById("bookBtn").addEventListener("click", async function() {

        const startDate = document.getElementById("startDate").value;
        const endDate = document.getElementById("returnDate").value;
        const email = document.getElementById("email").value;

        const response = await fetch(window.location.pathname, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                startDate: startDate,
                endDate: endDate,
                email: email
            })
        });

        const result = await response.text();

        alert(result);
    });
</script>

<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
