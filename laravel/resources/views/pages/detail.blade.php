@extends('layout')

@section('title','vehicules')
@push('css')
    @vite(['resources/css/pages/detail.css'])
    @vite(['resources/css/components/carCards.css'])
@endpush
@push('js')
    @vite(['resources/js/components/carCards.js'])
@endpush
@section('content')
    <div class="detail">
        <div class="left_detail">
            <h2>{{$dataVehicule->brand}}</h2>
            <span class="price"><p>{{$dataVehicule->price_per_day}}</p>/day</span>
            <div class="CarInfo zoomable-image">
                <img src="" alt="Car Image">
                <div class="imgesList zoomable-image">
                    <!-- Images populated by JS -->
                </div>
            </div>
            <div class="asset_car">

            </div>
        </div>
        <div class="right_detail">
            <h2>Technical specification</h2>
            <div class="grid_specification">
                <div class="card_grid_specification">
                    <img src="{{asset("image/svg/gear-shift.svg")}}" alt=""><br>
                    <b>Gear Box</b>
                    <p>{{$dataVehicule->transmission}}</p>
                </div>
                <div class="card_grid_specification">
                    <img src="{{asset("image/svg/gear-shift.svg")}}" alt=""><br>
                    <b>Energy type</b>
                    <p>{{$dataVehicule->fuel_type}}</p>
                </div>
                <div class="card_grid_specification">
                    <img src="{{asset("image/svg/car/".$dataVehicule->name.".svg")}}" alt=""><br>
                    <b>Type</b>
                    <p>{{$dataVehicule->name}}</p>
                </div>
                <div class="card_grid_specification">
                    <img src="{{asset("image/svg/door.svg")}}" alt=""><br>
                    <b>Doors</b>
                    <p>{{$dataVehicule->doors}}</p>
                </div>
                <div class="card_grid_specification">
                    <img src="{{asset("image/svg/AirConditioner.svg")}}" alt=""><br>
                    <b>Air Conditioner</b>
                    <p>{{ $dataVehicule->air_conditioning == 1 ? 'yes' : 'no' }}</p>
                </div>
                <div class="card_grid_specification">
                    <img src="{{asset("image/svg/seat.svg")}}" alt=""><br>
                    <b>Seats</b>
                    <p>{{$dataVehicule->seats}}</p>
                </div>
            </div>

            <a href='/reservation/{{$dataVehicule->id}}'><button class="btn_rent">Rent a car</button></a>

            <h2>Car Equipment</h2>
            <div class="grid_equipment">
                <!-- affichage de chaque équipement de la voiture -->
                @foreach ($dataEquipements as $equipment)
                    <div class="equipment">
                    <img src="{{ asset('image/svg/v.svg') }}" alt="equipment">
                    <p>{{$equipment->name}}</p>
                </div>
                @endforeach
            </div>
        </div>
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
        const dataAllVehicule = @json($dataAllVehicule ?? []); //récupère la liste de tout les véhicules
        const DataJSON = @json($dataVehicule ?? []); //récupère les détails de la voiure sélectionnée
        const DataEquipment = @json($dataEquipements ?? []); //récupère les équipements de la voiture sélectionnée
        const IMGJSON = @json($dataPhotos ?? []); //récupère les images de la voiture sélectionnée

        document.addEventListener('DOMContentLoaded', () => {
            renderCarList(dataAllVehicule, "Other cars", 1)

            // Gallery Logic
            const CarInfoIMG = document.querySelector('.CarInfo > img');
            const IMGList = document.querySelector('.imgesList');

            if (IMGJSON && IMGJSON.length > 0) {
                // Set main image
                CarInfoIMG.src = `/${IMGJSON[0].image_url}`;
                
                // Populate gallery list
                IMGList.innerHTML = "";
                for (let i = 1; i < IMGJSON.length; ++i) {
                    IMGList.innerHTML += `<img src="/${IMGJSON[i].image_url}" alt="Car Images">`;
                }
            }
        })



    </script>

    <div class="foot_vehicule">
        <img src="{{asset("image/svg/company/ico1.svg")}}" alt="">
        <img src="{{asset("image/svg/company/ico2.svg")}}" alt="">
        <img src="{{asset("image/svg/company/ico3.svg")}}" alt="">
        <img src="{{asset("image/svg/company/ico4.svg")}}" alt="">
        <img src="{{asset("image/svg/company/ico5.svg")}}" alt="">
        <img src="{{asset("image/svg/company/ico6.svg")}}" alt="">
    </div>
@endsection
