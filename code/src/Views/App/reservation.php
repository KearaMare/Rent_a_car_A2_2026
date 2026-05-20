<?php
ob_start();

use MVC\Models\Vehicule;
<<<<<<< HEAD

require_once __DIR__ . '/../../Models/Vehicule.php';

$vehiculeId = isset($vehicule['id']) ? (int) $vehicule['id'] : 0;
=======
>>>>>>> 935fb6e8e71d66c346b8b9745f46e31d45ebf55b
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="/style/detail.css">
<link rel="stylesheet" href="/style/reservation.css">

<main>
    <h1>Réservation</h1>
    <article class="a">
        <section class="sec1">
            <!-- Vehicle Image -->
            <?php if (!empty($vehicule)): ?>
                <?php $imageUrl = preg_replace('/^\.\//', '/', $vehicule['photo_url']); ?>

                <span><?php echo escape($vehicule['brand']); ?></span>

                <div>
                    <p>
                        €<?php echo escape($vehicule['price_per_day']); ?>
                        <span>/ jour</span>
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
            <div class="booking-panel">
                <label for="dateRange">Sélectionnez la période</label>
                <input type="text" id="dateRange" placeholder="Choisissez des dates" readonly>
                <div id="calendarFeedback" class="calendar-feedback"></div>

                <div class="booking-form">
                    <input type="email" id="email" placeholder="Email" autocomplete="email">
                    <div class="total-price" id="totalPriceDisplay"></div>
                    <button class="rent-btn" type="button" id="bookBtn">Réserver maintenant</button>
                </div>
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

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    const vehiculeId = <?php echo json_encode($vehiculeId); ?>;
    const pricePerDay = <?php echo json_encode((float) ($vehicule['price_per_day'] ?? 0)); ?>;
    const reservedDatesUrl = '/api/reserved-dates.php?id=' + vehiculeId;

    const dateRangeInput = document.getElementById('dateRange');
    const emailInput = document.getElementById('email');
    const feedback = document.getElementById('calendarFeedback');
    const totalPriceDisplay = document.getElementById('totalPriceDisplay');
    const bookBtn = document.getElementById('bookBtn');

    let disabledDates = [];
    let selectedStart = '';
    let selectedEnd = '';

    function formatDate(date) {
        return date.toISOString().slice(0, 10);
    }

    function getDateRangeArray(start, end) {
        const dates = [];
        let current = new Date(start);
        const last = new Date(end);
        while (current <= last) {
            dates.push(formatDate(current));
            current.setDate(current.getDate() + 1);
        }
        return dates;
    }

    function updateBookingDisplay() {
        if (!selectedStart || !selectedEnd) {
            totalPriceDisplay.textContent = '';
            return;
        }

        const start = new Date(selectedStart);
        const end = new Date(selectedEnd);
        if (end <= start) {
            totalPriceDisplay.textContent = 'La date de fin doit être après la date de début.';
            return;
        }

        const selectedDates = getDateRangeArray(selectedStart, selectedEnd);
        const invalidDate = selectedDates.find(date => disabledDates.includes(date));

        if (invalidDate) {
            totalPriceDisplay.textContent = 'La période choisie contient une date déjà réservée.';
            return;
        }

        const days = selectedDates.length;
        const total = (days * pricePerDay).toFixed(2);
        totalPriceDisplay.textContent = `Total : €${total} (${days} jour${days > 1 ? 's' : ''})`;
    }

    async function loadReservedDates() {
        try {
            const response = await fetch(reservedDatesUrl);
            if (!response.ok) {
                throw new Error('Impossible de charger les dates réservées.');
            }
            disabledDates = await response.json();
            flatpickr(dateRangeInput, {
                mode: 'range',
                dateFormat: 'Y-m-d',
                minDate: 'today',
                disable: disabledDates,
                onChange: function(selectedDates) {
                    if (selectedDates.length === 2) {
                        selectedStart = formatDate(selectedDates[0]);
                        selectedEnd = formatDate(selectedDates[1]);
                    } else {
                        selectedStart = '';
                        selectedEnd = '';
                    }
                    updateBookingDisplay();
                }
            });
        } catch (error) {
            feedback.textContent = error.message;
            feedback.style.color = 'red';
        }
    }

    bookBtn.addEventListener('click', async () => {
        feedback.textContent = '';

        if (!selectedStart || !selectedEnd) {
            alert('Veuillez sélectionner une période de réservation valide.');
            return;
        }

        if (!emailInput.value.trim()) {
            alert('Veuillez saisir votre email.');
            return;
        }

        const selectedDates = getDateRangeArray(selectedStart, selectedEnd);
        const invalidDate = selectedDates.find(date => disabledDates.includes(date));
        if (invalidDate) {
            alert('La période contient une date déjà réservée.');
            return;
        }

        const response = await fetch(window.location.pathname, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                startDate: selectedStart,
                endDate: selectedEnd,
                email: emailInput.value.trim()
            })
        });

        const message = await response.text();
        alert(message);

        if (response.ok) {
            window.location.reload();
        }
    });

    loadReservedDates();
</script>

<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
