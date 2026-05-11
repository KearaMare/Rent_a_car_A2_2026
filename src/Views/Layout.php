<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manager Hotel</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Kaushan+Script&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Pacifico&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    display:flex;
    font-family: Arial, Helvetica, sans-serif;
    font-family: 'Pacifico';
}

header{
    width:15%;
    height:100vh;
    padding:20px;
    gap:15px;
    display:flex;
    flex-direction:column;
    border-right:1px solid #ddd;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

h1{
    color:#3F90D3;
    font-size:32px;
    font-family:'Kaushan Script';
}

ul{
    list-style:none;
    margin-top:10px;
}

li{
    padding:10px;
    border-radius:8px;
    cursor:pointer;
    transition:0.2s;
}

li a{
    text-decoration:none;
    color:inherit;
}

.active{
    background:#3F90D3;
    color:white;
}

main{
    width:85%;
    height:100vh;
    background:#f5f7fb;
    display:flex;
    justify-content:center;
    align-items:center;
}
</style>
</head>

<body>

<header>
<h1>Manager Hotel</h1>
<hr>
<p>MODULES</p>

<ul>
<li class="<?= $active == 'client' ? 'active' : '' ?>">
<a href="/">Client</a>
</li>

<li class="<?= $active == 'chambre' ? 'active' : '' ?>">
<a href="/chambre">Chambre</a>
</li>

<li class="<?= $active == 'restaurant' ? 'active' : '' ?>">
<a href="/restaurant">Restaurant</a>
</li>

<li class="<?= $active == 'bar' ? 'active' : '' ?>">
<a href="/bar">Bar</a>
</li>

<li class="<?= $active == 'reservation' ? 'active' : '' ?>">
<a href="/reservation">Réservation</a>
</li>

<li class="<?= $active == 'piscine' ? 'active' : '' ?>">
<a href="/piscine">Piscine</a>
</li>

<li class="<?= $active == 'facture' ? 'active' : '' ?>">
<a href="/facture">Facture</a>
</li>

</ul>
</header>

<main>