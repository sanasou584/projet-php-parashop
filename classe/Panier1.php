<?php

require_once '../include/database.php';

class Panier1 {
    private $connexion;
    private $id;
    private $id_client;
    private $id_produit;
    private $quantite;
    private $date_creation;

    function __construct($id_client) {
        $database = new Database();
        $this->connexion = $database->getConnexion();
        $this->id_client = $id_client;
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }
    }

    function ajouterProduit($id_produit, $quantite) {
        //s
        if (isset($_SESSION['panier'][$id_produit])) {
            $_SESSION['panier'][$id_produit] += $quantite;
        } else {
            $_SESSION['panier'][$id_produit] = $quantite;
        }

        //d
        if ($this->id_client) {
            $sql = "SELECT * FROM panier WHERE id_client = ? AND id_produit = ?";
            $stmt = $this->connexion->prepare($sql);
            $stmt->execute([$this->id_client, $id_produit]);
            $resultat = $stmt->fetch();

            if ($resultat) {
                $sql = "UPDATE panier SET quantite = quantite + ? WHERE id_client = ? AND id_produit = ?";
                $stmt = $this->connexion->prepare($sql);
                $stmt->execute([$quantite, $this->id_client, $id_produit]);
            } else {
                $sql = "INSERT INTO panier (id_client, id_produit, quantite, date_creation) VALUES (?, ?, ?, NOW())";
                $stmt = $this->connexion->prepare($sql);
                $stmt->execute([$this->id_client, $id_produit, $quantite]);
            }
        }
    }

    
    function compterProduits() {
        if (!$this->id_client) {
            return 0;
        }
    
        $sql = "SELECT SUM(quantite) AS total FROM panier WHERE id_client = ?";
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([$this->id_client]);
        $result = $stmt->fetch();
    
        if (isset($result['total'])) {
            return $result['total'];
        } else {
            return 0;
}

    }
    

    function getPanier() {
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


    function viderPanier() {
        $_SESSION['panier'] = [];

        if ($this->id_client) {
            $sql = "DELETE FROM panier WHERE id_client = ?";
            $stmt = $this->connexion->prepare($sql);
            $stmt->execute([$this->id_client]);
        }
    }


    function diminuerQuantite($id_produit) {
        if (isset($_SESSION['panier'][$id_produit])) {
            $_SESSION['panier'][$id_produit]--;

            if ($_SESSION['panier'][$id_produit] <= 0) {
                unset($_SESSION['panier'][$id_produit]);
            }

            if ($this->id_client) {
                if (isset($_SESSION['panier'][$id_produit])) {
                    $sql = "UPDATE panier SET quantite = ? WHERE id_client = ? AND id_produit = ?";
                    $stmt = $this->connexion->prepare($sql);
                    $stmt->execute([$_SESSION['panier'][$id_produit], $this->id_client, $id_produit]);
                } else {
                    $sql = "DELETE FROM panier WHERE id_client = ? AND id_produit = ?";
                    $stmt = $this->connexion->prepare($sql);
                    $stmt->execute([$this->id_client, $id_produit]);
                }
            }
        }
    }


    function supprimerProduit($id_produit) {
        unset($_SESSION['panier'][$id_produit]);

        if ($this->id_client) {
            $sql = "DELETE FROM panier WHERE id_client = ? AND id_produit = ?";
            $stmt = $this->connexion->prepare($sql);
            $stmt->execute([$this->id_client, $id_produit]);
        }
    }
}