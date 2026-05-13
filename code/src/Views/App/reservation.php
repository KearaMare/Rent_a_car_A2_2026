<?php ob_start(); ?>
<link rel="stylesheet" href="/style/detail.css">
<link rel="stylesheet" href="/style/reservation.css">

<main>
    <h1>Reservation</h1>
    <article class="a">
        <section class="sec1">
            <?php if (!empty($vehicule)): ?>
                <?php $imageUrl = preg_replace('/^\.\//', '/', $vehicule['photo_url']); ?>

                <span><?php echo escape($vehicule['brand']); ?></span>

                <div>
                    <p>
                        €<?php echo escape($vehicule['price_per_day']); ?>
                        <span>/ day</span>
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
    <article class="info">
        <h1 class="title">Looking for a car?</h1>
        <span class="tel">+537 547-6401</span>
        <p class="p">Amet cras hac orci lacus. Faucibus ipsum arcu lectus nibh sapien bibendum ullamcorper in...</p>
        <button class="book">Book now</button>
    </article>
</main>
<?php
$content = ob_get_clean();
require VIEWS . 'layout.php';
