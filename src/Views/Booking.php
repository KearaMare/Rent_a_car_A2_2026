<?php ob_start(); ?>

<h1>Reservation</h1>
<div>
    <div>
        <div>
            <div>
                <h2>BMW</h2>
                <p><span>$25</span>/ day</p>
            </div>
            <img src="/assets/Img.svg" alt="voiture">
        </div>
        <!-- list image -->
    </div>
    <input type="date"/>
    <form action="" method="POST">
        <input type="text" placeholder="Select a start Date">
        <input type="text" placeholder="Select a return Date">
        <input type="text" placeholder="Email">
        <div>
            <input type="radio" id="Cruise_Control" checked/>
            <label for="Cruise_Control">Total price</label>
        </div>
        <button>Book Now</button>
    </form>
</div>
<div>
    <div>
        <div>
            <h2>Looking for a car?</h2>
            <h3>+537 547-6401</h3>
            <p>Amet cras hac orci lacus. Faucibus ipsum arcu lectus nibh sapien bibendum ullamcorper in...</p>
        </div>
        <button><a href="">Book now</a></button>
    </div>
    <img src="" alt="">
</div>
<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';