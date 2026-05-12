<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cardVehicle.css">
    <title>Document</title>
    <link rel="stylesheet" href="/layout.css">
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <header>
        <nav class="navLayout">
            <div class="car">
                <img src="/assets/logo.svg" alt="logo">
                <p>Car Rental</p>
            </div>
            <div class="page">
                <a href="/">Home</a>
                <a href="/vehicles">Vehicles</a>
            </div>
            <div class="tel">
                <img src="/assets/phoneHelp.svg" alt="phone">
                <div>
                    <p>Need help?</p>
                    <p class="gras">+996 247-1680</p>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <?= $content; ?>
    </main>
    <footer>
        <p class="truc"> © Copyright Car Rental  2024. Design by Figma. guru</p>
        <div class="footer">
            <div>
                <img src="/assets/logo.svg" alt="logo">
                <p>Car Rental</p>
            </div>
            <div>
                <img src="/assets/local.svg" alt="local">
                <div class="text">
                    <p>Address</p>
                    <p>Oxford Ave. Cary, NC 27511</p>
                </div>
            </div>
            <div>
                <img src="/assets/email.svg" alt="email">
                <div class="text">
                    <p>Email</p>
                    <p>wiger@yahoo.com</p>
                </div>
            </div>
            <div>
                <img src="/assets/tel.svg" alt="tel">
                <div class="text">
                    <p>Phone</p>
                    <p>+537 547-6401</p>
                </div>
            </div>
        </div>
        <p class="truc"> © Copyright Car Rental  2024. Design by Figma. guru</p>
    </footer>
</body>
</html>