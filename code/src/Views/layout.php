<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>— Template —</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./style/style.css">
    <link rel="stylesheet" href="./style/layout.css">
</head>

<body>
    <main>

        <nav>
            <div class="left-nav">
                <img src="./images/car(3) 1.svg" alt="">
                <a href="/">Car Rental</a>

            </div>
            <div class="center-nav">
                <a href="/">Home</a>
                <a href="/">Vehicles</a>
                <a href="/">Details</a>
                <a href="/">About Us</a>
            </div>
            <div class="right-nav">
                <img src="./images/Icon+bg.svg" alt="">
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
        <section>
            <div>
                <img src="./images/car.svg" alt="car">
                <p class="logo-title">Car Rental</p>
            </div>
            <div class="contact-div">
                <div class="orange-cirlce">

                </div>
                <div class="f-c">

                </div>
            </div>
            <div class="contact-div"></div>
            <div class="contact-div"></div>
        </section>
        <section></section>
    </footer>
</body>

</html>
<?php
unset($_SESSION['error']);
unset($_SESSION['old']);
