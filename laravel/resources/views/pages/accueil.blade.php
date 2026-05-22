@extends('layout')

@section('title','accueil')
@push('css')
    @vite(['resources/css/pages/accueil.css'])
    @vite(['resources/css/components/carCards.css'])

@endpush
@push('js')
    @vite(['resources/js/components/carCards.js'])
@endpush
@section('content')
    <div class="headerPage_container_accueil">

        <div class="content">
            <div class="headedPage_container_accueil">
                <div class="headPage_accueil_left_side">
                    <hgroup>
                        <h1>Experience the road like never before</h1>
                        <p>Rent a car in just a few taps. Fast, flexible, and affordable, your next ride is always ready, wherever and whenever you need it.</p>
                    </hgroup>
                    <a class="button_catalogue_head" href="/catalogue">View all cars</a>
                </div>
                <div class="headerPage_accueil_right_side">
                    <h3>Book your car</h3>
                    <form id="bookCarFormAccueil" class="right_side_select_option_section_car">
                        <select name="typevehicule" id="typevehicule" class="option_accueil">
                            <option value="">Vehicule type</option>
                            <option value="sedan">Sedan</option>
                            <option value="cabriolet">Cabriolet</option>
                            <option value="pickup">Pickup</option>
                            <option value="suv">Suv</option>
                            <option value="minivan">Minivan</option>
                        </select>
                        <select name="typeEnergie" id="typeEnergie" class="option_accueil">
                            <option value="">Energy type</option>
                            <option value="essence">Essence</option>
                            <option value="electric">Electric</option>
                            <option value="hybride">Hybride</option>
                            <option value="diesel">Diesel</option>
                        </select>
                        <select name="typeOfGear" id="typeOfGear" class="option_accueil">
                            <option value="">Type of gear</option>
                            <option value="automatique">Automatique</option>
                            <option value="manuelle">Manuelle</option>
                        </select>
                        <button type="submit">Book now</button>
                    </form>
                </div>
            </div>
            <div class="grid-card-ability">
                <div class="card_ability">
                    <img class="logo_ability_accueil" src="{{asset('image/svg/location-1.svg')}}" alt="location"/>
                    <div class="bottom_card_ability">
                        <h4>Availability</h4>
                        <p>A wide range of vehicles, available anytime, wherever you need them</p>
                    </div>
                </div>
                <div class="card_ability">
                    <img class="logo_ability_accueil" src="{{asset('image/svg/car/2dFaceCar.svg')}}"/>
                    <div class="bottom_card_ability">
                        <h4>Comfort</h4>
                        <p>Enjoy a smooth, relaxing drive with clean, modern, well-equipped cars...</p>
                    </div>
                </div>
                <div class="card_ability">
                    <img class="logo_ability_accueil" src="{{asset('image/svg/bil.svg')}}"/>
                    <div class="bottom_card_ability">
                        <h4>Savings</h4>
                        <p>Smart prices, no hidden fees - only pay when you actually drive.</p>
                    </div>
                </div>
                    <section class="ChoosCar">
    </section>
            </div>
            <section class="ChoosCar">
                <div class="CarHeader">
                    <h2 id="Name">Choose the car that suits you</h2>
                    <a href="/catalogue" id="View"><span>View All</span><img src="{{ asset('image/svg/arrow-right.svg') }}" alt="arrow right"></a>
                </div>
                <div class="carList">
                </div>
            </section>

            <script>
                const Form = document.querySelector('#bookCarFormAccueil');
                const FormItems = document.querySelectorAll('#bookCarFormAccueil > select');

                // Attend l'envoi du formulaire
                Form.addEventListener('submit', (e) => {
                    //empêche le rechargement de la page
                    e.preventDefault();

                    // vérifie si le paramètre existe
                    function TestIfExist(name, data) {
                        if (data !== "") {
                            return `${name}=${encodeURIComponent(data)}`;
                        }
                        return "";
                    }

                    // Récupérer les valeurs du formulaire
                    const typevehicule = FormItems[0].value; // Type de véhicule
                    const typeEnergie = FormItems[1].value; // type d'energie utilisée
                    const typeOfGear = FormItems[2].value; // type de boite de vitesse

                    // Construire l'URL dynamiquement
                    const params = [];

                    const param1 = TestIfExist("typevehicule", typevehicule);
                    if (param1) params.push(param1);

                    const param2 = TestIfExist("typeEnergie", typeEnergie);
                    if (param2) params.push(param2);

                    const param3 = TestIfExist("typeOfGear", typeOfGear);
                    if (param3) params.push(param3);

                    const url = "/catalogue?" + params.join("&");

                    //redirection vers la page catalogue
                    window.location.href = url;
                });
                // une fois les données chargées
                document.addEventListener('DOMContentLoaded',() => {
                    const dataVehicules = @json($dataVehicule ?? []);

                    // affichage de la liste de véhicules
                    renderCarList(dataVehicules, "Choose the car that suits you", 1)
                })
            </script>
@endsection
