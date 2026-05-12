<?php ob_start(); ?>

<div>
    <div>
        <div>
            <div>
                <h2>BMW</h2>
                <p><span>$25</span>/ day</p>
            </div>
            <img src="" alt="">
        </div>
        <!-- list image -->
    </div>
    <div>
        <p>Technical Specification</p>
        <div>
            <div>
                <img src="" alt="">
                <div>
                    <p>Gear Box</p>
                    <p>Automat</p>
                </div>
            </div>
            <div>
                <img src="" alt="">
                <div>
                    <p>Energy type</p>
                    <p>Essence</p>
                </div>
            </div>
            <div>
                <img src="" alt="">
                <div>
                    <p>Type</p>
                    <p>SUV</p>
                </div>
            </div>
            <div>
                <img src="" alt="">
                <div>
                    <p>Doors</p>
                    <p>2</p>
                </div>
            </div>
            <div>
                <img src="" alt="">
                <div>
                    <p>Air Conditioner</p>
                    <p>Yes</p>
                </div>
            </div>
            <div>
                <img src="" alt="">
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
    <div>
        <img src="" alt="">
        <div>
            <div>
                <p>Mercedes</p>
                <p>SUV</p>
            </div>
            <div>
                <p>$25</p>
                <p>per day</p>
            </div>
        </div>
        <div>
            <div>
                <img src="" alt="">
                <p>Automat</p>
            </div>
            <div>
                <img src="" alt="">
                <p>PB 95</p>
            </div>
            <div>
                <img src="" alt="">
                <p>Air Conditioner</p>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';