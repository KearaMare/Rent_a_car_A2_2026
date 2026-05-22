@extends('layout')

@section('title','dev')
@push('css')
    @vite(['resources/css/components/carCards.css'])
@endpush
@push('js')
    @vite(['resources/js/components/carCards.js'])
@endpush
@section('content')
    <section class="ChoosCar">
        <div class="CarHeader">
            <h2 id="Name">Choose the car that suits you</h2>
            <a href="/catalogue" id="View"><span>View All</span><img src="{{ asset('image/svg/arrow-right.svg') }}" alt="arrow right"></a>
        </div>
        <div class="carList">
        </div>
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            renderCarList("", "Choose the car that suits you", 1)
        })
    </script>
@endsection
