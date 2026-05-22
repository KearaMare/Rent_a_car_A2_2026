@extends('layout')

@section('title','reservation')
@push('css')
    @vite(['resources/css/pages/reservation.css'])
@endpush
@push('js')
    @vite(['resources/js/pages/reservation.js'])
@endpush
@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <h1>Reservation</h1>
    <section class="CarBaseInfo">
        <h2 class="CarName">{{$dataVehicule->brand}}</h2>
        <p><span id="Price" class="Price">${{$dataVehicule->price_per_day}}</span>/ day</p>
        <div class="Reservation">
            <div class="CarInfo zoomable-image">
                <img src="../images/bmw_4series_cab_1.jpg" alt="Car Image">
                <div class="imgesList zoomable-image">
                    <img src="../images/bmw_4series_cab_1.jpg" alt="Car Images">
                    <img src="../images/bmw_4series_cab_1.jpg" alt="Car Images">
                    <img src="../images/bmw_4series_cab_1.jpg" alt="Car Images">
                </div>
            </div>
            <div class="ReservationForm">
                <form id="reservationForm">
                    <input type="text" id="Start-date-picker" name="start_date" placeholder="Select a start Date">
                    <input type="text" id="End-date-picker" name="end_date" placeholder="Select a return Date">
                    <input type="email" id="Email" name="email" placeholder="Email">
                    <div>
                        <input type="checkbox" id="TotalPrice">
                        <p id="TotalPriceText">Total Price</p>
                    </div>
                    <button type="submit">Book Now</button>
                </form>
            </div>
        </div>
    </section>

    <section class="Looking">
        <div class="LookUp">
            <div>
                <h2>Looking for a car?</h2>
                <h3>+537 547-6401</h3>
                <p>
                    Amet cras hac orci lacus. Faucibus ipsum arcu lectus nibh sapien bibendum ullamcorper in...
                </p>
            </div>
            <a href="">Book new</a>
        </div>
        <img src="/image/car.png" alt="Car Image">
    </section>
    <script>
        const DataJSON = @json($dataReservation ?? []);
        const IMGJSON = @json($dataPhotos ?? []);
        const VeciculeInfo = @json($dataVehicule ?? []);
        const ChekBox = document.querySelector('#TotalPrice');

        // 1. Process Reservations Data
        let JSON_ranges = [];
        for (let i = 0; i < DataJSON.length; ++i) {
            JSON_ranges.push({"start": DataJSON[i]["start_date"], "to": DataJSON[i]["end_date"]});
        }

        // 2. Process Images Data
        let IMGJSON_ranges = [];
        for (let i = 0; i < IMGJSON.length; ++i) {
            IMGJSON_ranges.push(IMGJSON[i]["image_url"]);
        }

        // 3. Gallery Logic
        const CarInfoIMG = document.querySelector('.CarInfo > img');
        const IMGList = document.querySelector('.imgesList');
        const form = document.querySelector('form');
        let url = window.location.href;
        url = url.slice(url.lastIndexOf('/') + 1);

        if (IMGJSON_ranges.length > 0) {
            CarInfoIMG.src = `/${IMGJSON_ranges[0]}`;
            IMGList.innerHTML = "";
            for (let i = 1; i < IMGJSON_ranges.length; ++i) {
                IMGList.innerHTML += `<img src="/${IMGJSON_ranges[i]}" alt="Car Images">`;
            }
        }


        // 4. Initialize Date Picker
        window.addEventListener('DOMContentLoaded', () => {
            if (typeof window.InitReservation === 'function') {
                window.InitReservation(JSON_ranges);
            }
        });

        // Fonction pour calculer et afficher le nombre de jours
        const calculateDays = () => {
            const TotalPrice = document.querySelector('#TotalPriceText');
            if (!ChekBox.checked) {
                TotalPrice.textContent = "Total Price";
                return;
            }

            const StartDateStr = document.querySelector('#Start-date-picker').value;
            const EndDateStr = document.querySelector('#End-date-picker').value;

            if (!StartDateStr || !EndDateStr) return;

            const parseDate = (dateStr) => {
                const [day, month, year] = dateStr.split('/');
                return new Date(`${year}-${month}-${day}`);
            };

            const date1 = parseDate(StartDateStr);
            const date2 = parseDate(EndDateStr);

            const diffMs = Math.abs(date2 - date1);
            const diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));

            TotalPrice.textContent = `Total Price: $${diffDays * VeciculeInfo.price_per_day}`;
        };

        // Mise à jour quand on coche/décoche la case
        ChekBox.addEventListener('change', calculateDays);

        // Mise à jour quand on change les dates (si la case est cochée)
        document.querySelector('#Start-date-picker').addEventListener('change', calculateDays);
        document.querySelector('#End-date-picker').addEventListener('change', calculateDays);

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            // On ajoute l'ID du véhicule récupéré depuis l'URL
            data.vehicule_id = url;

            try {
                const response = await fetch('/v1/reservation', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify(data),
                });

                if (response.ok) {
                    const result = await response.json();
                    alert(result.message || 'Réservation réussie !');
                    form.reset();
                } else {
                    // On tente de récupérer le message d'erreur du serveur
                    const errorData = await response.json().catch(() => ({}));
                    console.error('Server Error:', errorData);
                    alert(`Erreur ${response.status}: ${errorData.message || 'Une erreur est survenue sur le serveur.'}`);
                }
            } catch (error) {
                console.error('Fetch Error:', error);
                alert('Erreur de connexion au serveur.');
            }
        })
    </script>
@endsection
