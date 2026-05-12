<?php ob_start(); ?>
<link rel="stylesheet" href="/detail.css">
<div class="P1">
    <div>
        <div>
            <div>
                <h1>BMW</h1>
                <p><span>$25</span>/ day</p>
            </div>
            <img src="/assets/Img.svg" alt="">
        </div>
        <div>
            <!-- list image --> 
             <img src="/assets/test.svg" alt="">
             <img src="/assets/test.svg" alt="">
             <img src="/assets/test.svg" alt="">
        </div>
    </div>
    <div>
        <h2>Technical Specification</h2>
        <div>
            <div>
                <img src="/assets/gear.svg" alt="">
                <div>
                    <p>Gear Box</p>
                    <p>Automat</p>
                </div>
            </div>
            <div>
                <img src="/assets/energy.svg" alt="">
                <div>
                    <p>Energy type</p>
                    <p>Essence</p>
                </div>
            </div>
            <div>
                <img src="/assets/.svg" alt="">
                <div>
                    <p>Type</p>
                    <p>SUV</p>
                </div>
            </div>
            <div>
                <img src="/assets/doors.svg" alt="">
                <div>
                    <p>Doors</p>
                    <p>2</p>
                </div>
            </div>
            <div>
                <img src="/assets/gear.svg" alt="">
                <div>
                    <p>Air Conditioner</p>
                    <p>Yes</p>
                </div>
            </div>
            <div>
                <img src="/assets/seats.svg" alt="">
                <div>
                    <p>Seats</p>
                    <p>5</p>
                </div>
            </div>
        </div>
        <button><a href="">Rent a car</a></button>
        <div>
            <p>Car Equipment</p>
            <div>
                <div>
                    <input type="radio" id="ABS" checked/>
                    <label for="ABS">ABS</label>
                </div>
                <div>
                    <input type="radio" id="Air_Bags" checked/>
                    <label for="Air_Bags">Air Bags</label>
                </div>
                <div>
                    <input type="radio" id="Cruise_Control" checked/>
                    <label for="Cruise_Control">Cruise Control</label>
                </div>
            </div>
            <div>
                <div>
                    <input type="radio" id="ABS" checked/>
                    <label for="ABS">ABS</label>
                </div>
                <div>
                    <input type="radio" id="Air_Bags" checked/>
                    <label for="Air_Bags">Air Bags</label>
                </div>
                <div>
                    <input type="radio" id="Air_Conditioner" checked/>
                    <label for="Air_Conditioner">Air Conditioner</label>
                </div>
            </div>
        </div>
    </div>
</div>
<div>
    <div>
        <h2>Other cars</h2>
        <div>
            <p>View All</p>
            <img src="" alt="">
        </div>
    </div>
    <div class="divInfo">
        <img src="" alt="voiture">
        <div>
            <hgroup>
                <h3>Mercedes</h3>
                <p class="prix">$25</p>
            </hgroup>
            <div class="divInfoName">
                <p>Sedan</p>
                <p>per day</p>
            </div>
        </div>
        <div class="divAllInfoPrecis">
            <div class="divInfoPrecis">
                <img src="/assets/gear.svg" alt="gear">
                <p>automat</p>
            </div>
            <div class="divInfoPrecis">
                <img src="/assets/essence.svg" alt="essence">
                <p>PB 95</p>
            </div>
            <div class="divInfoPrecis">
                <img src="/assets/glacon.svg" alt="glacon">
                <p>Air Conditioner</p>
            </div>
        </div>
        <button class="btnDetails">View Details</button>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
?>