// Laravel Config
const ASSET_URL = window.ASSET_URL || "/";

// Data
const carData = [
    {
        id: 1,
        brand: "Mercedes",
        price: "$25",
        type: "Sedan",
        period: "per day",
        transmission: "Automat",
        fuel: "Essence",
        ac: "Air Conditioner",
        image: "image/TemplateCar.png",
        detailsUrl: "/car/1",
    },
    {
        id: 2,
        brand: "BMW",
        price: "$38",
        type: "SUV",
        period: "per day",
        transmission: "Manual",
        fuel: "Diesel",
        ac: "Climatization",
        image: "image/TemplateCar.png",
        detailsUrl: "/car/2",
    },
    {
        id: 3,
        brand: "BMW",
        price: "$38",
        type: "SUV",
        period: "per day",
        transmission: "Manual",
        fuel: "Diesel",
        ac: "Climatization",
        image: "image/TemplateCar.png",
        detailsUrl: "/car/2",
    },
];

/**
 * Crée un élément carte à partir des données
 */
function createCarCard(car) {
    const card = document.createElement("div");
    card.className = "cards";
    card.dataset.id = car.id; // Utile pour les événements futurs
    let airConditioning =
        car.air_conditioning === 1 ? "Air Conditioner" : "Air non Conditioner";
    card.innerHTML = `
    <div class="cardsUp">
      <img src="../${car.image_url}" alt="${escapeHtml(car.brand)}" loading="lazy">
    </div>
    <div class="cardsDown">
      <div class="baseInfo">
        <h3>${escapeHtml(car.brand)}</h3>
        <p>${escapeHtml(car.price_per_day)}</p>
        <p>${escapeHtml(car.year)}</p>
        <p>Per Day</p>
      </div>
      <div class="CarType">
        <div>
          <img src="${ASSET_URL}image/svg/gear-shift.svg" alt="Transmission">
          <p>${escapeHtml(car.transmission)}</p>
        </div>
        <div>
          <img src="${ASSET_URL}image/svg/power.svg" alt="Carburant">
          <p>${escapeHtml(car.fuel_type)}</p>
        </div>
        <div>
          <img src="${ASSET_URL}image/svg/AirConditioner.svg" alt="Climatisation">
          <p>${escapeHtml(airConditioning)}</p>
        </div>
      </div>
      <a href="/car/${car.id}" class="viewDetails">View Details</a>
    </div>
  `;

    return card;
}

/**
 * Nettoie les données pour éviter les failles XSS
 */
function escapeHtml(text) {
    if (text == null) return "";
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

/**
 * Rend la liste complète des voitures
 */
function renderCarList(
    cars = [],
    name = "",
    ViewAll = 0,
) {
    const container = document.querySelector(".carList");
    const h2 = document.querySelector("#Name");
    const Link = document.querySelector("#View");

    if (!container) {
        console.warn("Conteneur .carList introuvable");
        return;
    }

    if (cars === []) {
        cars = carData;
    }

    h2.textContent = name;

    if (!ViewAll) {
        Link.remove();
    }

    // Nettoie le conteneur (optionnel)
    container.innerHTML = "";

    const fragment = document.createDocumentFragment();
    cars.forEach((car) => fragment.appendChild(createCarCard(car)));

    container.appendChild(fragment);
}
if (typeof window !== "undefined") {
    window.renderCarList = renderCarList;
}
