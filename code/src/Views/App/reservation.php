<?php ob_start(); ?>
<link rel="stylesheet" href="./style/detail.css">
<link rel="stylesheet" href="./style/reservation.css">
<main>
    <h1>Reservation</h1>
    <article>
        <section class="sec1">
            <span>BMW</span>
            <div>
                <p>25$<span>/ day</span></p>
            </div>
            <div>
                <img src="./images/Ford-F-150.png" alt="" width="100%">
            </div>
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

                <div class="total-price">
                    <input type="radio">
                    <span>Total price</span>
                </div>

                <button class="rent-btn">Book Now</button>
            </div>
        </section>
    </article>
</main>
<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
