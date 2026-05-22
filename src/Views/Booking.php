<?php ob_start(); ?>
<link rel="stylesheet" href="/booking.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<h1>Reservation</h1>

<?php if (!empty($bookingError)): ?>
    <div style="background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; border-radius:10px; padding:12px 20px; max-width:500px; margin:0 auto; text-align:center;">
        <?php echo htmlspecialchars($bookingError); ?>
    </div>
<?php endif; ?>

<?php
    // Image principale depuis vehicle.image_url
    $mainImage = '/' . ltrim($car['image_url'] ?? '', '/');

    // Miniatures depuis vehicle_photo (max 2)
    $thumbs = array_slice($car['photos'] ?? [], 0, 2);
?>

<div class="grid">
    <div class="booking-card">
        <div>
            <h2><?php echo htmlspecialchars($car['brand'] ?? ''); ?> <?php echo htmlspecialchars($car['model'] ?? ''); ?></h2>
            <p><span>€<?php echo htmlspecialchars($car['price_per_day'] ?? ''); ?></span> / day</p>
        </div>

        <!-- Grande image principale (carousel) -->
        <img id="mainCarImg"
             src="<?php echo htmlspecialchars($mainImage); ?>"
             alt="<?php echo htmlspecialchars($car['brand'] ?? ''); ?>"
             class="main-image">

        <!-- Miniatures cliquables -->
        <?php if (!empty($thumbs)): ?>
        <div class="booking-thumbnails">
            <!-- La miniature "principale" = image de vehicle -->
            <img src="<?php echo htmlspecialchars($mainImage); ?>"
                 alt="principal"
                 class="thumbnail active-thumb"
                 onclick="switchImg(this, '<?php echo htmlspecialchars($mainImage); ?>')">
            <!-- Les miniatures de vehicle_photo -->
            <?php foreach ($thumbs as $photo): ?>
                <?php $thumbUrl = '/' . ltrim($photo['image_url'], '/'); ?>
                <img src="<?php echo htmlspecialchars($thumbUrl); ?>"
                     alt="photo"
                     class="thumbnail"
                     onclick="switchImg(this, '<?php echo htmlspecialchars($thumbUrl); ?>')">
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <div id="inlineCalendar"></div>

    <form action="" method="POST">
        <input id="startDate" name="startDate" type="hidden">
        <input id="endDate"   name="endDate"   type="hidden">
        <input class="textinput" name="email" type="email" placeholder="Email">
        <div class="label">
            <input type="radio" id="totalPriceRadio" />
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
    <button><a href="/">Book now</a></button>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
// Carousel : change la grande image au clic sur une miniature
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

<?php
$content = ob_get_clean();
require VIEWS . 'Layout.php';
