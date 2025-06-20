<?php
require_once __DIR__ . '/../include/database.php';
class Favorie{
    private $id;
    private $id_client;
    private $id_produit;
    private $date_creation;

    function __construct() {
        $database = new Database();
        $this->connexion = $database->getConnexion();
    }

    function getId() {
        return $this->id;
    }

    function setId($id) {
        $this->id = $id;
    }

    function getIdProduit(){
        return $this->id_produit;
    }

    function setIdProduit($id_produit) {
        $this->id_produit = $id_produit;
    }

    function getIdclient(){
        return $this->id_client;
    }

    function setIdClient($id_client) {
        $this->id_client = $id_client;
    }


    function ajouterFavorie($id_client, $id_produit) {
        $sql = "INSERT IGNORE INTO souhait (id_client, id_produit) VALUES (?, ?)";
        $stmt = $this->connexion->prepare($sql);
        return $stmt->execute([$id_client, $id_produit]);
    }

    function compterFavorie($id_client) {
        $sql = "SELECT COUNT(*) FROM souhait WHERE id_client = ?";
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([$id_client]);
        return $stmt->fetchColumn();
    }

    function getTousProduits($id_client) {
        $sql = "SELECT p.* FROM produit p
                INNER JOIN souhait s ON p.id = s.id_produit
                WHERE s.id_client = ?";
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([$id_client]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function supprimerFavorie($id_client, $id_produit) {
        $sql = "DELETE FROM souhait WHERE id_client = ? AND id_produit = ?";
        $stmt = $this->connexion->prepare($sql);
        return $stmt->execute([$id_client, $id_produit]);
    }
    
    

}
?>