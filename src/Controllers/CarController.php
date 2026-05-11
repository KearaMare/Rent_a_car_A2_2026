<?php

namespace Hotel\Controllers;

use Hotel\Models\ClientModel;
use Hotel\Models\ChambreModel;

class hotelController
{

public function index(): void
{
    require SRC . 'config/database.php';
    $clientModel = new ClientModel($pdo);

$voirSansChambre = $_GET['sans_chambre'] ?? false;

if ($voirSansChambre){
    $search = $_GET['search'] ?? '';
    $clients = $clientModel->getClientsWithoutChambre($search);
} else {
    $clients = $clientModel->getClientsWithChambre();
}

    $chambres = $clientModel->getAvailableChambres();
    require VIEWS . 'hotel/client.php';
}

public function updateClient(): void
{
    require SRC . 'config/database.php';
    $clientModel = new ClientModel($pdo);

    $clientModel->updateClient(
        $_POST['id_client'],
        $_POST['prenom'],
        $_POST['nom'],
        $_POST['email'],
        $_POST['id_chambre'] ?? null,
        $_POST['date_debut_reservation'] ?? null,
        $_POST['date_fin_reservation'] ?? null
    );

    header("Location: /");
    exit;
}
    public function chambre(): void
    {
        require SRC . 'config/database.php';
        $chambreModel = new ChambreModel($pdo);
        $chambres = $chambreModel->getAllChambres();
        require VIEWS . 'hotel/chambre.php';
    }

    public function restaurant(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $menus      = $clientModel->getMenus();
        $commandes  = $clientModel->getCommandes();
        $clients    = $clientModel->getAllClients();
        $total_jour = $clientModel->getTotalCommandesAujourdhui();
        require VIEWS . 'hotel/restaurant.php';
    }

    public function bar(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $boissons   = $clientModel->getBoissons();
        $commandes  = $clientModel->getCommandesBar();
        $clients    = $clientModel->getAllClients();
        $total_jour = $clientModel->getTotalBarAujourdhui();
        require VIEWS . 'hotel/bar.php';
    }

    public function reservation(): void
    {
        require VIEWS . 'hotel/reservation.php';
    }

    public function piscine(): void
    {
        require VIEWS . 'hotel/piscine.php';
    }

    public function facture(): void
    {
        require VIEWS . 'hotel/facture.php';
    }

    public function store(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $client_id = $clientModel->createClient($_POST['nom'], $_POST['prenom'], $_POST['email']);
        $clientModel->createReservation($client_id, $_POST['id_chambre'], $_POST['date_debut_reservation'], $_POST['date_fin_reservation']);
        header("Location: /");
    }

    public function storeMenu(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $clientModel->storeMenu($_POST['name'], $_POST['description'], $_POST['prix_un']);
        header("Location: /restaurant");
    }

    public function updateMenu(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $clientModel->updateMenu($_POST['id_menu'], $_POST['name'], $_POST['description'], $_POST['prix_un']);
        header("Location: /restaurant");
    }

    public function deleteMenu(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $clientModel->deleteMenu($_POST['id_menu']);
        header("Location: /restaurant");
    }

    public function storeCommande(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $clientModel->storeCommande($_POST['id_client'], $_POST['id_menu'], $_POST['quantite'], $_POST['date']);
        header("Location: /restaurant");
    }

    public function updateCommande(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $clientModel->updateCommande($_POST['id_client'], $_POST['id_menu'], $_POST['date'], $_POST['quantite']);
        header("Location: /restaurant");
    }

    public function deleteCommande(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $clientModel->deleteCommande($_POST['id_client'], $_POST['id_menu'], $_POST['date']);
        header("Location: /restaurant");
    }

    public function storeBoisson(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $clientModel->storeBoisson($_POST['name'], $_POST['description'], $_POST['prix_un']);
        header("Location: /bar");
    }

    public function updateBoisson(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $clientModel->updateBoisson($_POST['id_boisson'], $_POST['name'], $_POST['description'], $_POST['prix_un']);
        header("Location: /bar");
    }

    public function deleteBoisson(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $clientModel->deleteBoisson($_POST['id_boisson']);
        header("Location: /bar");
    }

    public function storeCommandeBar(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $clientModel->storeCommandeBar($_POST['id_client'], $_POST['id_boisson'], $_POST['quantite'], $_POST['date']);
        header("Location: /bar");
    }

    public function updateCommandeBar(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $clientModel->updateCommandeBar($_POST['id_client'], $_POST['id_boisson'], $_POST['date'], $_POST['quantite']);
        header("Location: /bar");
    }

    public function deleteCommandeBar(): void
    {
        require SRC . 'config/database.php';
        $clientModel = new ClientModel($pdo);
        $clientModel->deleteCommandeBar($_POST['id_client'], $_POST['id_boisson'], $_POST['date']);
        header("Location: /bar");
    }
}