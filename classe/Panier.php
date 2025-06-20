<?php
//session_start();

class Panier {
    public function __construct() {
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }
    }

    public function ajouterProduit($id, $quantite) {
        if (isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id] += $quantite;
        } else {
            $_SESSION['panier'][$id] = $quantite;
        }
    }

    public function compterProduits() {
        return array_sum($_SESSION['panier']);
    }

    public function getPanier() {
        if (!isset($_SESSION['client'])) {
            return [];
        }
    
        $id_client = $_SESSION['client']['id_client'];
        $sql = "SELECT id_produit, quantite FROM panier WHERE id_client = ?";
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([$id_client]);
    
        $produits = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $produits[$row['id_produit']] = $row['quantite'];
        }
    
        return $produits;
    }

    public function viderPanier() {
        $_SESSION['panier'] = [];
    }

    public function diminuerQuantite($id) {
        if (isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id]--;
            if ($_SESSION['panier'][$id] <= 0) {
                unset($_SESSION['panier'][$id]);
            }
        }
    }

    public function supprimerProduit($id) {
        unset($_SESSION['panier'][$id]);
    }
    

}