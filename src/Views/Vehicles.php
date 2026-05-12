<?php
ob_start();
?>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="vehicles.css">
<link rel="stylesheet" href="cardVehicle.css">

<section class="vehicles-section">
    <article class="vehicles-header">
        <h2 class="h2Select">Select a vehicle group</h2>
    </article>

    <article class="filter-row">
        <div class="filter-buttons">
            <button class="filter-btn filter-btn--active">All vehicles</button>
            <button class="filter-btn">Sedan</button>
            <button class="filter-btn">Cabriolet</button>
            <button class="filter-btn">Pickup</button>
            <button class="filter-btn">Suv</button>
            <button class="filter-btn">Minivan</button>
        </div>
    </article>

    <article class="filter-row">
        <div class="filter-buttons">
            <button class="filter-btn filter-btn--active">All Energy type</button>
            <button class="filter-btn">Essence</button>
            <button class="filter-btn">Electric</button>
            <button class="filter-btn">Hybride</button>
            <button class="filter-btn">Diesel</button>
        </div>
    </article>

    <article class="filter-row">
        <div class="filter-buttons">
            <button class="filter-btn filter-btn--active">All Type of gear</button>
            <button class="filter-btn">Automatique</button>
            <button class="filter-btn">Manual</button>
        </div>
    </article>
</section>
<div class="divGridCar">

    <div class="divInfo">
        <img src="" alt="voiture">
        <div>
            <hgroup>
                <h3>Mercedes</h3>
                <p class="prix">$25</p>
            </hgroup>
            <div class="divInfoName">
                <p>Sedan</p>
                <p>per day</p>
            </div>
        </div>
        <div class="divAllInfoPrecis">
            <div class="divInfoPrecis">
                <img src="/assets/gear.svg" alt="gear">
                <p>automat</p>
            </div>
            <div class="divInfoPrecis">
                <img src="/assets/essence.svg" alt="essence">
                <p>PB 95</p>
            </div>
            <div class="divInfoPrecis">
                <img src="/assets/glacon.svg" alt="glacon">
                <p>Air Conditioner</p>
            </div>
        </div>
        <button class="btnDetails">View Details</button>
    </div>

</div>

<div class="divAllMarque">
    <img src="/assets/Toyota.svg" alt="marque de voiture">
    <img src="/assets/Ford.svg" alt="marque de voiture">
    <img src="/assets/Mercedes.svg" alt="marque de voiture">
    <img src="/assets/Jeep.svg" alt="marque de voiture">
    <img src="/assets/BMW.svg" alt="marque de voiture">
    <img src="/assets/Audi.svg" alt="marque de voiture">
</div>