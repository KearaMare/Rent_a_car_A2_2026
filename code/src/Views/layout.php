<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>— Rent a Car —</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/style/style.css">
    <link rel="stylesheet" href="/style/layout.css">
</head>

<body>
    <main>

        <nav>
            <div class="left-nav">
                <img src="/images/car(3) 1.svg" alt="">
                <a href="/">Car Rental</a>
            </div>
            <div class="center-nav">
                <a href="/">Home</a>
                <a href="/vehicules">Vehicles</a>
                <a href="/">Details</a>
            </div>
            <div class="right-nav">
                <img src="/images/nav-phone.svg" alt="" style="height: 40px; width: 40px;">
                <div>
                    <span>Need help?</span>
                    <a href="tel:+996 247-1680">+996 247-1680</a>
                </div>
            </div>
        </nav>
        <?php echo $content;
        ?>
    </main>
    <footer>
        <section class="top-footer">
            <div class="div-title-footer">
                <img src="/images/car.svg" alt="car">
                <p class="logo-title">Car Rental</p>
            </div>
            <div class="contact-div">
                <img src="/images/address.svg" alt="address" style="height: 40px; width: 40px;">
                <div class="f-c">
                    <p class="first-para">Address</p>
                    <p class="bold-para">Oxford Ave. Cary, NC 27511</p>
                </div>
            </div>
            <div class="contact-div">
                <img src="/images/mail.svg" alt="mail" style="height: 40px; width: 40px;">
                <div class="f-c">
                    <p class="first-para">Email</p>
                    <p class="bold-para">nwiger@yahoo.com</p>
                </div>
            </div>
            <div class="contact-div">
                <img src="/images/phone.svg" alt="phone" style="height: 40px; width: 40px;">
                <div class="f-c">
                    <p class="first-para">Phone</p>
                    <p class="bold-para">+537 547-6401</p>
                </div>
            </div>
        </section>
        <section class="bottom-footer">
            <p class="para-copyright"> © Copyright Car Rental 2026. Developped for Olivier Rollet</p>
        </section>
    </footer>
</body>

</html>
<?php
unset($_SESSION['error']);
unset($_SESSION['old']);
