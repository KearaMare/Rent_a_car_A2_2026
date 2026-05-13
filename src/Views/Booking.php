<?php ob_start(); ?>
<link rel="stylesheet" href="/booking.css">
<h1>Reservation</h1>
<!-- liste des dates pour la réservation -->
<div class="grid">
    <div>
        <div>
            <h2>BMW</h2>
            <p><span>$25</span>/ day</p>
        </div>
        <img src="/assets/Img.svg" alt="voiture">
        <div>
            <!-- list image --> 
             <img src="/assets/test.svg" alt="">
             <img src="/assets/test.svg" alt="">
             <img src="/assets/test.svg" alt="">
        </div>
    </div>
    <input type="date" class="date"/>
    <form action="" method="POST"> 
        <!-- inputs pour la réservation -->
        <input class="textinput" type="date" placeholder="Select a start Date">
        <input class="textinput" type="date" placeholder="Select a return Date">
        <input class="textinput" type="email" placeholder="Email">
        <div class="label">
            <input type="radio" id="Cruise_control" checked/>
            <label for="Cruise_control">Total price</label>
        </div>
        <!-- resever la voiture -->
        <button type="submit"><a href="/">Book Now</a></button>
    </form>
</div>
    <div class="divLooking">
        <div class="court">
            <h2>Looking for a car?</h2>
            <h3>+537 547-6401</h3>
            <p>Amet cras hac orci lacus. Faucibus ipsum arcu lectus nibh sapien bibendum ullamcorper in...</p>
        </div>
        <!-- redirect vers la page de home -->
        <button><a href="/">Book now</a></button>
    </div>
<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';