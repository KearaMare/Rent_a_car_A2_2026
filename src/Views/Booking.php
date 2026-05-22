<?php
ob_start();

// ── Helper : résout image_url → chemin web /assets/xxx ──────
function resolveCarImage(string $imageUrl, string $fallback = '/assets/Img.svg'): string {
    $imageUrl = ltrim($imageUrl, '/');
    if (empty($imageUrl)) return $fallback;
    if (!str_starts_with($imageUrl, 'assets/')) {
        $imageUrl = 'assets/' . basename($imageUrl);
    }
    return '/' . $imageUrl;
}

$mainCarImg = resolveCarImage($car['image_url'] ?? '');

// Miniatures : image principale + vehicle_photos
$thumbPhotos = array_slice($car['photos'] ?? [], 0, 2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/layout.css">
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet" href="/menu.css">
    <link rel="stylesheet" href="/booking.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <title>Reservation</title>
    <style>
        .active-thumb {
            filter: none !important;
            opacity: 1 !important;
            outline: 2px solid #5937e0;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navLayout">
            <div class="car">
                <img src="/assets/logo.svg" alt="logo">
                <p>Car Rental</p>
            </div>
            <div class="page">
                <a href="/">Home</a>
                <a href="/vehicles">Vehicles</a>
            </div>
            <div class="tel">
                <img src="/assets/phoneHelp.svg" alt="phone">
                <div>
                    <p>Need help?</p>
                    <p class="gras">+996 247-1680</p>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <h1>Reservation</h1>

        <div class="grid">

            <!-- Colonne 1 : voiture -->
            <div class="booking-car">
                <div class="booking-car__header">
                    <h2><?= htmlspecialchars(($car['brand'] ?? '') . ' ' . ($car['model'] ?? '')) ?></h2>
                    <p><span>$<?= htmlspecialchars($car['price_per_day'] ?? '0') ?></span> / day</p>
                </div>

                <img id="mainCarImg"
                     src="<?= htmlspecialchars($mainCarImg) ?>"
                     alt="<?= htmlspecialchars(($car['brand'] ?? '') . ' ' . ($car['model'] ?? '')) ?>"
                     style="width:100%; border-radius:16px; background:#f5f5f5; object-fit:contain;">

                <div class="booking-thumbnails">
                    <!-- 1re miniature = image principale -->
                    <img class="thumbnail active-thumb"
                         src="<?= htmlspecialchars($mainCarImg) ?>"
                         alt="principal"
                         onclick="switchImg(this, '<?= htmlspecialchars($mainCarImg) ?>')">

                    <?php foreach ($thumbPhotos as $photo):
                        $thumbUrl = resolveCarImage($photo['image_url'] ?? '');
                    ?>
                        <img class="thumbnail"
                             src="<?= htmlspecialchars($thumbUrl) ?>"
                             alt="photo"
                             onclick="switchImg(this, '<?= htmlspecialchars($thumbUrl) ?>')">
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Colonne 2 : calendrier inline -->
            <div id="inlineCalendar"></div>

            <!-- Colonne 3 : formulaire -->
            <form method="POST">
                <input id="startDate" name="startDate" type="hidden">
                <input id="endDate"   name="endDate"   type="hidden">

                <input class="textinput" name="startDateDisplay" type="text"
                       placeholder="Select a start Date" readonly
                       onclick="document.getElementById('inlineCalendar').scrollIntoView()">

                <input class="textinput" name="endDateDisplay" type="text"
                       placeholder="Select a return Date" readonly
                       onclick="document.getElementById('inlineCalendar').scrollIntoView()">

                <input class="textinput" name="email" type="email" placeholder="Email">

                <div class="label">
                    <input type="radio" id="totalPriceRadio">
                    <label for="totalPriceRadio">Total price</label>
                    <span id="totalPriceDisplay" style="display:none; font-weight:bold; color:#5937e0;"></span>
                </div>

                <button type="submit">Book Now</button>
            </form>
        </div>

        <!-- Bannière "Looking for a car?" -->
        <div class="divLooking">
            <div class="court">
                <h2>Looking for a car?</h2>
                <h3>+537 547-6401</h3>
                <p>Amet cras hac orci lacus. Faucibus ipsum arcu lectus nibh sapien bibendum ullamcorper in...</p>
            </div>
            <a href="/" class="btn">Book now</a>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        function switchImg(thumb, url) {
            document.getElementById('mainCarImg').src = url;
            document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active-thumb'));
            thumb.classList.add('active-thumb');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const pricePerDay    = <?= json_encode((float)($car['price_per_day'] ?? 0)) ?>;
            const reservedRanges = <?= json_encode($reservedDates ?? []) ?>;

            function updateTotalPrice(selectedDates) {
                const display = document.getElementById('totalPriceDisplay');
                const radio   = document.getElementById('totalPriceRadio');
                if (selectedDates.length < 2) {
                    display.style.display = 'none';
                    radio.checked = false;
                    return;
                }
                const days  = Math.ceil((selectedDates[1] - selectedDates[0]) / 86400000);
                const total = (days * pricePerDay).toFixed(2);
                display.textContent = '$' + total + ' (' + days + ' day' + (days > 1 ? 's' : '') + ')';
                display.style.display = 'inline';
                radio.checked = true;
            }

            const fp = flatpickr('#inlineCalendar', {
                inline: true,
                mode: 'range',
                minDate: 'today',
                dateFormat: 'Y-m-d',
                disableMobile: true,
                disable: reservedRanges.map(r => ({ from: r.from, to: r.to })),
                onChange: function (selectedDates, dateStr, instance) {
                    const fmt = d => d.toISOString().split('T')[0];
                    const fmtDisplay = d => d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });

                    if (selectedDates[0]) {
                        document.getElementById('startDate').value = fmt(selectedDates[0]);
                        document.querySelector('[name="startDateDisplay"]').value = fmtDisplay(selectedDates[0]);
                    }
                    if (selectedDates[1]) {
                        document.getElementById('endDate').value = fmt(selectedDates[1]);
                        document.querySelector('[name="endDateDisplay"]').value = fmtDisplay(selectedDates[1]);
                    }
                    updateTotalPrice(selectedDates);
                }
            });
        });
    </script>
</body>
</html>
<?php
$content = ob_get_clean();
require VIEWS . 'Layout.php';
?>