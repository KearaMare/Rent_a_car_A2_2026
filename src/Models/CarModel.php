<?php

namespace Hotel\Models;

use PDO;

class ClientModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // ─── CLIENTS ──────────────────────────────────────────────────────────────

    public function getClients()
    {
        $stmt = $this->pdo->query("
            SELECT 
                c.id_client, c.nom, c.prenom, c.email,
                cc.id_chambre, cc.date_debut_reservation,
                cc.date_fin_reservation,
                DATEDIFF(cc.date_fin_reservation, cc.date_debut_reservation) AS sejour
            FROM Client c
            INNER JOIN Client_Chambre cc ON c.id_client = cc.id_client
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtenir clients sans réservation
    public function getClientsWithoutChambre($search = '')
    {
        $query = "
            SELECT id_client, nom, prenom, email
            FROM Client
            WHERE id_client NOT IN (SELECT id_client FROM Client_Chambre)
        ";
        if ($search) {
            $query .= " AND CONCAT(prenom,' ',nom) LIKE :search";
        }

        $stmt = $this->pdo->prepare($query);
        if ($search) $stmt->execute(['search' => "%$search%"]);
        else $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllClients()
    {
        $stmt = $this->pdo->query("
            SELECT id_client, CONCAT(prenom, ' ', nom) AS full_name
            FROM Client ORDER BY nom ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAvailableChambres()
    {
        $stmt = $this->pdo->query("SELECT id_chambre FROM Chambre WHERE occupe = FALSE");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createClient($nom, $prenom, $email)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO Client (nom, prenom, email, mdp) VALUES (?, ?, ?, 'default123')
        ");
        $stmt->execute([$nom, $prenom, $email]);
        return $this->pdo->lastInsertId();
    }

    public function createReservation($id_client, $id_chambre, $date_debut, $date_fin)
    {
        $num = rand(1000, 9999);
        $stmt = $this->pdo->prepare("
            INSERT INTO Client_Chambre
                (id_client, id_chambre, date_debut_reservation, date_fin_reservation, num_reservation, status)
            VALUES (?, ?, ?, ?, ?, 'confirmé')
        ");
        $stmt->execute([$id_client, $id_chambre, $date_debut, $date_fin, $num]);

        $stmt = $this->pdo->prepare("UPDATE Chambre SET occupe = TRUE WHERE id_chambre = ?");
        $stmt->execute([$id_chambre]);
    }

    // ─── MENUS ────────────────────────────────────────────────────────────────

    public function getMenus()
    {
        // Modifier client
        $stmt=$this->pdo->prepare("
            UPDATE Client SET prenom=?, nom=?, email=? WHERE id_client=?
        ");
        $stmt->execute([$prenom,$nom,$email,$id]);

        // Modifier réservation si fournie
        if($id_chambre && $date_debut && $date_fin){
            // libérer l'ancienne chambre si différente
            $old = $this->pdo->prepare("SELECT id_chambre FROM Client_Chambre WHERE id_client=?");
            $old->execute([$id]);
            $oldChambre = $old->fetchColumn();
            if($oldChambre && $oldChambre != $id_chambre){
                $upd = $this->pdo->prepare("UPDATE Chambre SET occupe = FALSE WHERE id_chambre=?");
                $upd->execute([$oldChambre]);
            }

            $stmt = $this->pdo->prepare("
                INSERT INTO Client_Chambre (id_client,id_chambre,date_debut_reservation,date_fin_reservation,num_reservation,status)
                VALUES (?, ?, ?, ?, ?, 'confirmé')
                ON DUPLICATE KEY UPDATE id_chambre=VALUES(id_chambre), date_debut_reservation=VALUES(date_debut_reservation), date_fin_reservation=VALUES(date_fin_reservation)
            ");
            $num = rand(1000,9999);
            $stmt->execute([$id,$id_chambre,$date_debut,$date_fin,$num]);

            $stmt2 = $this->pdo->prepare("UPDATE Chambre SET occupe = TRUE WHERE id_chambre=?");
            $stmt2->execute([$id_chambre]);
        }
    }

    public function deleteClient($id)
    {
        $stmt=$this->pdo->prepare("DELETE FROM Client_Chambre WHERE id_client=?");
        $stmt->execute([$id]);

        $stmt=$this->pdo->prepare("DELETE FROM Client WHERE id_client=?");
        $stmt->execute([$id]);
    }

    // ─── COMMANDES RESTAURANT ─────────────────────────────────────────────────

    public function getCommandes()
    {
        $stmt = $this->pdo->query("
            SELECT
                cm.id_client, cm.id_menu, cm.quantite, cm.date,
                CONCAT(c.prenom, ' ', c.nom) AS client_name,
                m.name                        AS menu_name,
                m.prix_un,
                (cm.quantite * m.prix_un)     AS total
            FROM Client_Menu cm
            JOIN Client c ON cm.id_client = c.id_client
            JOIN Menu   m ON cm.id_menu   = m.id_menu
            ORDER BY cm.date DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function storeCommande($id_client, $id_menu, $quantite, $date)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO Client_Menu (id_client, id_menu, quantite, date)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE quantite = quantite + VALUES(quantite)
        ");
        $stmt->execute([$id_client, $id_menu, $quantite, $date]);
    }

    public function updateCommande($id_client, $id_menu, $date, $quantite)
    {
        $stmt = $this->pdo->prepare("
            UPDATE Client_Menu SET quantite = ?
            WHERE id_client = ? AND id_menu = ? AND date = ?
        ");
        $stmt->execute([$quantite, $id_client, $id_menu, $date]);
    }

    public function deleteCommande($id_client, $id_menu, $date)
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM Client_Menu WHERE id_client = ? AND id_menu = ? AND date = ?
        ");
        $stmt->execute([$id_client, $id_menu, $date]);
    }

    public function getTotalCommandesAujourdhui()
    {
        $stmt = $this->pdo->query("
            SELECT COALESCE(SUM(cm.quantite * m.prix_un), 0)
            FROM Client_Menu cm
            JOIN Menu m ON cm.id_menu = m.id_menu
            WHERE cm.date = CURDATE()
        ");
        return $stmt->fetchColumn();
    }

    // ─── BOISSONS ─────────────────────────────────────────────────────────────

    public function getBoissons()
    {
        $stmt = $this->pdo->query("SELECT id_boisson, name, description, prix_un FROM Boisson ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function storeBoisson($name, $description, $prix)
    {
        $stmt = $this->pdo->prepare("INSERT INTO Boisson (name, description, prix_un) VALUES (?, ?, ?)");
        $stmt->execute([$name, $description, $prix]);
    }

    public function updateBoisson($id, $name, $description, $prix)
    {
        $stmt = $this->pdo->prepare("UPDATE Boisson SET name = ?, description = ?, prix_un = ? WHERE id_boisson = ?");
        $stmt->execute([$name, $description, $prix, $id]);
    }

    public function deleteBoisson($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM Boisson WHERE id_boisson = ?");
        $stmt->execute([$id]);
    }

    // ─── COMMANDES BAR ────────────────────────────────────────────────────────

    public function getCommandesBar()
    {
        $stmt = $this->pdo->query("
            SELECT
                cb.id_client, cb.id_boisson, cb.quantite, cb.date,
                CONCAT(c.prenom, ' ', c.nom) AS client_name,
                b.name                        AS boisson_name,
                b.prix_un,
                (cb.quantite * b.prix_un)     AS total
            FROM Client_Boisson cb
            JOIN Client  c ON cb.id_client  = c.id_client
            JOIN Boisson b ON cb.id_boisson = b.id_boisson
            ORDER BY cb.date DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function storeCommandeBar($id_client, $id_boisson, $quantite, $date)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO Client_Boisson (id_client, id_boisson, quantite, date)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE quantite = quantite + VALUES(quantite)
        ");
        $stmt->execute([$id_client, $id_boisson, $quantite, $date]);
    }

    public function updateCommandeBar($id_client, $id_boisson, $date, $quantite)
    {
        $stmt = $this->pdo->prepare("
            UPDATE Client_Boisson SET quantite = ?
            WHERE id_client = ? AND id_boisson = ? AND date = ?
        ");
        $stmt->execute([$quantite, $id_client, $id_boisson, $date]);
    }

    public function deleteCommandeBar($id_client, $id_boisson, $date)
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM Client_Boisson WHERE id_client = ? AND id_boisson = ? AND date = ?
        ");
        $stmt->execute([$id_client, $id_boisson, $date]);
    }

    public function getTotalBarAujourdhui()
    {
        $stmt = $this->pdo->query("
            SELECT COALESCE(SUM(cb.quantite * b.prix_un), 0)
            FROM Client_Boisson cb
            JOIN Boisson b ON cb.id_boisson = b.id_boisson
            WHERE cb.date = CURDATE()
        ");
        return $stmt->fetchColumn();
    }
}