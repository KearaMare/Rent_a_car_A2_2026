<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css'])
    @stack("css")
    <title>@yield('title')</title>
</head>
<body>
<header>
    <a href="/"><div class="car_rental"><img src="{{asset("image/svg/car/FrontCar.svg")}}" alt=""><b>Car Rental</b></div></a>
    <nav>
        <a class="{{$page == "accueil"?"active": ""}}" href="/">Home</a>
        <a class="{{$page == "catalogue"?"active":""}}" href="/catalogue">Vehicles</a>
    </nav>
    <div class="header_phone">
        <img src="{{asset("image/svg/phone.svg")}}" alt="">
        <span><p>Phone</p><b>+537 547-6401</b></span>
    </div>
</header>
<main>
    @yield('content') <!-- affichage du contenu de la page en fonction de l'url -->
</main>
<footer>
    <div class="footer_row">
        <a href="/"><div class="car_rental"><img src="{{asset("image/svg/car/FrontCar.svg")}}" alt=""><b>Car Rental</b></div></a>
        <div class="footer_info">
            <div class="img"><img src="{{asset("image/svg/location-2.svg")}}" alt=""></div>
            <span><p>Adress</p><b>Oxford Ave. Cary, NC 27511</b></span>
        </div>
        <div class="footer_info">
            <div class="img"><img src="{{asset("image/svg/mail.svg")}}" alt=""></div>
            <span><p>Email</p><b>nwiger@yahoo.com</b></span>
        </div>
        <div class="footer_info">
            <img src="{{asset("image/svg/phone.svg")}}" alt="">
            <span><p>Phone</p><b>+537 547-6401</b></span>
        </div>
    </div>
    <p class="copyright"> © Copyright Car Rental  2024. Design by Figma. guru</p>
</footer>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>
    @vite(['resources/js/app.js'])
    @stack("js")
</body>
</html>
