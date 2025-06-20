<?php

require_once __DIR__ . '/../include/database.php';
class Commande {
    private $connexion;
    private $id;
    private $id_client;
    private $total;
    private $date_creation;
    private $etat;
    
    function __construct() {
        $database = new Database();
        $this->connexion = $database->getConnexion();
    }

    
    function creerCommande($id_client, $total) {
        $sql = "INSERT INTO commande (id_client, total, date_creation) VALUES (?, ?, NOW())";
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([$id_client, $total]);

        return $this->connexion->lastInsertId();
    }

    
    function getId() {
        return $this->id;
    }

    
    function getIdClient() {
        return $this->id_client;
    }


    function getTotal() {
        return $this->total;
    }

    
    function getDateCreation() {
        return $this->date_creation;
    }

    
    function getEtatCommande() {
        return $this->etat;
    }


    function getAllCommandes() {
    $query = "SELECT * FROM commande";
    $stmt = $this->connexion->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    function changerEtatCommande($id_commande, $etat) {
    
    $query = "UPDATE commande SET etat = ? WHERE id = ?";
    $stmt = $this->connexion->prepare($query);
    
    return $stmt->execute([$etat, $id_commande]);
}

// compte le nombre total de commandes
    function getNombreTotalCommandes() {
    $stmt = $this->connexion->query("SELECT COUNT(*) AS total FROM commande");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['total'];
}

//  statistiques par mois
    function getCommandesParMois() {
    $stmt = $this->connexion->query("
        SELECT DATE_FORMAT(date_creation, '%Y-%m') AS mois, COUNT(*) AS nombre
        FROM commande
        GROUP BY mois
        ORDER BY mois ASC
    ");

    $data = ['mois' => [], 'nombre' => []];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data['mois'][] = $row['mois'];
        $data['nombre'][] = $row['nombre'];
    }

    return $data;
}



}
?>
