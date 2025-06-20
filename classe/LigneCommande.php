<?php
class LigneCommande {
    private $connexion;
    private $id;
    private $id_commande;
    private $id_produit;
    private $prix;
    private $quantite;
    private $total;

    
    function __construct() {
        $database = new Database();
        $this->connexion = $database->getConnexion();
    }

    
    function ajouterLigneCommande($id_commande, $id_produit, $prix, $quantite, $total) {
        $sql = "INSERT INTO ligne_commande (id_commande, id_produit, prix, quantite, total) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([$id_commande, $id_produit, $prix, $quantite, $total]);
    }



    function getId() {
        return $this->id;
    }

    function getIdCommande() {
        return $this->id_commande;
    }

    function getIdProduit() {
        return $this->id_produit;
    }

    function getPrix() {
        return $this->prix;
    }

    function getQuantite() {
        return $this->quantite;
    }

    function getTotal() {
        return $this->total;
    }
}
?>
