@extends('layout')

@section('title','vehicules')
@push('css')
@vite(['resources/css/pages/vehicules.css'])
@vite(['resources/css/components/carCards.css'])
@endpush
@push('js')
@vite(['resources/js/components/carCards.js'])
@endpush
@section('content')
<div class="head_vehicule">
    <h1>Select a vehicle group</h1>
    <div id="grid_buttons">
        <div class="first_row filterCar">
            <button data-searchtype="allCars" class="purple">All vehicles</button>
            <button data-searchtype="sedan" class="gray"><img src="{{asset("image/svg/car/Sedan.svg")}}" alt=""> Sedan</button>
            <button data-searchtype="cabriolet" class="gray"><img src="{{asset("image/svg/car/Cabriolet.svg")}}" alt=""> Cabriolet</button>
            <button data-searchtype="pickup" class="gray"><img src="{{asset("image/svg/car/Pickup.svg")}}" alt=""> Pickup</button>
            <button data-searchtype="suv" class="gray"><img src="{{asset("image/svg/car/Suv.svg")}}" alt=""> Suv</button>
            <button data-searchtype="minivan" class="gray"><img src="{{asset("image/svg/car/Minivan.svg")}}" alt=""> Minivan</button>
        </div>

        <div class="second_row filterEnergy">
            <button data-searchtype="allEnergy"  class="purple">All Energy type</button>
            <button data-searchtype="essence" class="gray"><img src="{{asset("image/svg/power.svg")}}" alt=""> Essence</button>
            <button data-searchtype="electric" class="gray"><img src="{{asset("image/svg/power.svg")}}" alt=""> Electric</button>
            <button data-searchtype="hybride" class="gray"><img src="{{asset("image/svg/power.svg")}}" alt=""> Hybride</button>
            <button data-searchtype="diesel" class="gray"><img src="{{asset("image/svg/power.svg")}}" alt=""> Diesel</button>
        </div>

        <div class="third_row filterGear">
            <button data-searchtype="allgear" class="purple">All type of gear</button>
            <button data-searchtype="automatique" class="gray"><img src="{{asset("image/svg/gear-shift.svg")}}" alt=""> Automatique</button>
            <button data-searchtype="manuelle" class="gray"><img src="{{asset("image/svg/gear-shift.svg")}}" alt=""> Manuelle</button>
        </div>
    </div>
</div>

<section class="ChoosCar">
    <div class="CarHeader">
        <h2 id="Name">Choose the car that suits you</h2>
        <a href="" id="View"><span>View All</span><img src="{{ asset('image/svg/arrow-right.svg') }}" alt="arrow right"></a>
    </div>
    <div class="carList">
    </div>
</section>

<div class="foot_vehicule">
    <img src="{{asset("image/svg/company/ico1.svg")}}" alt="">
    <img src="{{asset("image/svg/company/ico2.svg")}}" alt="">
    <img src="{{asset("image/svg/company/ico3.svg")}}" alt="">
    <img src="{{asset("image/svg/company/ico4.svg")}}" alt="">
    <img src="{{asset("image/svg/company/ico5.svg")}}" alt="">
    <img src="{{asset("image/svg/company/ico6.svg")}}" alt="">
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const container = document.querySelector('.ChoosCar');
        const dataVehicules = @json($dataVehicule);

        // Use relative URL - Laravel will handle the base path
        const API_BASE = '/v1/catalogue';

        // Render initial list
        renderCarList(dataVehicules, "", );

        // Filter elements
        const filterCar = document.querySelectorAll(".filterCar button");
        const filterEnergy = document.querySelectorAll(".filterEnergy button");
        const filterGear = document.querySelectorAll(".filterGear button");

        // Setup event listeners
        setupFilter(filterCar, "allCars");
        setupFilter(filterEnergy, "allEnergy");
        setupFilter(filterGear, "allgear");

        // Appliquer les filtres depuis l'URL au chargement
        applyUrlFilters();

        // --- Functions ---

        function applyUrlFilters() {
            const params = new URLSearchParams(window.location.search);

            const filterMap = {
                'typevehicule': { buttons: filterCar, allType: "allCars" },
                'typeEnergie': { buttons: filterEnergy, allType: "allEnergy" },
                'typeOfGear': { buttons: filterGear, allType: "allgear" }
            };

            let hasFilter = false;

            for (const [param, config] of Object.entries(filterMap)) {
                const value = params.get(param);
                if (value) {
                    const targetBtn = [...config.buttons].find(btn => btn.dataset.searchtype === value);
                    if (targetBtn) {
                        // Activer le bouton spécifique
                        config.buttons.forEach(btn => btn.classList.remove("purple"));
                        targetBtn.classList.add("purple");
                        targetBtn.classList.remove("gray");
                        hasFilter = true;
                    }
                }
            }

            if (hasFilter) {
                updateQuery();
            }
        }

        function setupFilter(buttons, allType) {
            for (const button of buttons) {
                button.addEventListener('click', (e) => {
                    const clicked = e.currentTarget;

                    if (clicked.dataset.searchtype === allType) {
                        buttons.forEach(btn => btn.classList.remove("purple", "gray"));
                        clicked.classList.add("purple");
                    } else {
                        buttons.forEach(btn => {
                            if (btn.dataset.searchtype === allType) btn.classList.remove("purple");
                        });
                        if (clicked.classList.contains("purple")) {
                            clicked.classList.replace("purple", "gray");
                        } else {
                            clicked.classList.replace("gray", "purple");
                        }
                    }
                    updateQuery();
                });
            }
        }

        function getActiveFilters(buttons) {
            return [...buttons]
                .filter(btn => btn.classList.contains("purple"))
                .map(btn => btn.dataset.searchtype);
        }
        async function updateQuery() {
            const query = {
                cars: getActiveFilters(filterCar),
                energy: getActiveFilters(filterEnergy),
                gear: getActiveFilters(filterGear),
            };
            await buildRequest(query);
        }

        async function buildRequest(querys) {
            // Build query string properly with URLSearchParams
            const params = new URLSearchParams();
            for (const [key, value] of Object.entries(querys)) {
                if (Array.isArray(value) && value.length > 0) {
                    params.append(key, value.join("+"));
                }
            }
            const queryString = params.toString() ? `?${params.toString()}` : '';

            try {
                // ✅ Use relative URL + Laravel's CSRF token for safety
                const response = await fetch(`${API_BASE}${queryString}`, {
                    method: "GET",
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        // Add CSRF token if your API needs it for state-changing requests
                        // 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                    }
                });

                if (!response.ok) {
                    throw new Error(`Erreur HTTP : ${response.status}`);
                }

                const data = await response.json();

                const arrowIcon = `{{ asset('image/svg/arrow-right.svg') }}`;

                container.innerHTML = `
                    <div class="CarHeader">
                        <h2 id="Name"></h2>
                        <a href="" id="View">
                        </a>
                    </div>
                    <div class="carList"></div>
                `;

                renderCarList(data.cars, "", 0);

            } catch(error) {
                console.error('Fetch error:', error);
                container.innerHTML = `<p class="error">Failed to load cars.</p>`;
            }
        }
    });

    function SetupBase(veicule, energy, gear) {

    }
</script>
@endsection
