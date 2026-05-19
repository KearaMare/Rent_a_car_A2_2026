<?php ob_start(); ?>
<link rel="stylesheet" href="/booking.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<h1>Reservation</h1>

<div class="grid">
    <div>
        <div>
            <h2>BMW</h2>
            <p><span>$25</span>/ day</p>
        </div>
        <img src="/assets/Img.svg" alt="voiture">
        <div>
            <img src="/assets/test.svg" alt="">
            <img src="/assets/test.svg" alt="">
            <img src="/assets/test.svg" alt="">
        </div>
    </div>

    <form action="" method="POST">
        <input id="startDate" class="textinput" type="text" placeholder="Select a start Date">
        <input id="endDate" class="textinput" type="text" placeholder="Select a return Date">
        <input class="textinput" type="email" placeholder="Email">
        <div class="label">
            <input type="radio" id="Cruise_control" checked />
            <label for="Cruise_control">Total price</label>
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
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/rangePlugin.js"></script>
<script>
    flatpickr("#startDate", {
        minDate: "today",
        dateFormat: "Y-m-d",
        plugins: [new rangePlugin({ input: "#endDate" })]
    });
</script>

<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';