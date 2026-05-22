<?php ob_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cardVehicle.css">
    <link rel="stylesheet" href="/layout.css">
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet" href="/menu.css">
    <link rel="stylesheet" href="/booking.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <title>Reservation</title>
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
            <div>
                <div>
                    <h2>BMW</h2>
                    <p><span>€<?php echo htmlspecialchars($car['price_per_day'] ?? '25'); ?></span> / day</p>
                </div>
                <img id="mainCarImg" src="/assets/Img.svg" alt="voiture" style="width:100%">
                <div>
                    <?php foreach (($car['images'] ?? []) as $img): ?>
                        <img class="thumbnail"
                             src="<?php echo htmlspecialchars($img); ?>"
                             alt=""
                             onclick="switchImg(this, '<?php echo htmlspecialchars($img); ?>')">
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="inlineCalendar"></div>

            <form method="POST">
                <input id="startDate" name="startDate" type="hidden">
                <input id="endDate"   name="endDate"   type="hidden">
                <input class="textinput" name="email" type="email" placeholder="Email">
                <div class="label">
                    <input type="radio" id="totalPriceRadio">
                    <label for="totalPriceRadio">Total price</label>
                    <span id="totalPriceDisplay" style="display:none; font-weight:bold; color:#5937e0;"></span>
                </div>
                <button type="submit">Book Now</button>
            </form>
        </div>

        <div class="divLooking">
            <div class="court">
                <h2>Looking for a car?</h2>
                <h3>+537 547-6401</h3>
                <p>Amet cras hac orci lacus. Faucibus ipsum arcu lectus nibh sapien bibendum ullamcorper in...</p>
            </div>
            <a href="/" class="btn">Book now</a>
        </div>
    </main>

    <footer>
        <div class="footer">
            <div>
                <img src="/assets/logo.svg" alt="logo">
                <p>Car Rental</p>
            </div>
            <div>
                <img src="/assets/local.svg" alt="local">
                <div class="text">
                    <p>Address</p>
                    <p>Oxford Ave. Cary, NC 27511</p>
                </div>
            </div>
            <div>
                <img src="/assets/email.svg" alt="email">
                <div class="text">
                    <p>Email</p>
                    <p>wiger@yahoo.com</p>
                </div>
            </div>
            <div>
                <img src="/assets/tel.svg" alt="tel">
                <div class="text">
                    <p>Phone</p>
                    <p>+537 547-6401</p>
                </div>
            </div>
        </div>
        <p class="truc">© Copyright Car Rental 2024. Design by Figma.guru</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        function switchImg(thumb, url) {
            document.getElementById('mainCarImg').src = url;
            document.querySelectorAll('.thumbnail').forEach(function(t) {
                t.classList.remove('active-thumb');
            });
            thumb.classList.add('active-thumb');
        }

        document.addEventListener("DOMContentLoaded", function () {
            const pricePerDay    = <?php echo json_encode((float)($car['price_per_day'] ?? 0)); ?>;
            const reservedRanges = <?php echo json_encode($reservedDates ?? []); ?>;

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
                display.textContent = "EUR " + total + " (" + days + " day" + (days > 1 ? "s" : "") + ")";
                display.style.display = 'inline';
                radio.checked = true;
            }

            flatpickr("#inlineCalendar", {
                inline: true,
                mode: "range",
                minDate: "today",
                dateFormat: "Y-m-d",
                disableMobile: true,
                disable: reservedRanges.map(function(r) { return { from: r.from, to: r.to }; }),
                onChange: function(selectedDates) {
                    if (selectedDates[0]) document.getElementById('startDate').value = selectedDates[0].toISOString().split('T')[0];
                    if (selectedDates[1]) document.getElementById('endDate').value   = selectedDates[1].toISOString().split('T')[0];
                    updateTotalPrice(selectedDates);
                }
            });
        });
    </script>
    <style>
        .active-thumb {
            filter: none !important;
            opacity: 1 !important;
            outline: 2px solid #5937e0;
        }
    </style>
</body>
</html>
<?php
$content = ob_get_clean();
require VIEWS . 'Layout.php';