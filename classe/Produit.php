<?php
    require_once __DIR__ . '/../include/database.php';
    class Produit {
        private $libelle;
        private $prix;
        private $discount;
        private $categorie;
        private $description;
        private $image;
        private $connexion;

        function __construct() {
        
            
            $db = new Database();
            $this->connexion = $db->getConnexion();
        }


        function getLibelle() {
            return $this->libelle;
        }
    
        function setLibelle($libelle) {
            $this->libelle = $libelle;
        }
    
        function getPrix() {
            return $this->prix;
        }
    
        function setPrix($prix) {
            $this->prix = $prix;
        }
    
        function getDiscount() {
            return $this->discount;
        }
    
        function setDiscount($discount) {
            $this->discount = $discount;
        }
    
        function getCategorie() {
            return $this->categorie;
        }
    
        function setCategorie($categorie) {
            $this->categorie = $categorie;
        }
    
        function getDescription() {
            return $this->description;
        }
    
        function setDescription($description) {
            $this->description = $description;
        }
    
        function getImage() {
            return $this->image;
        }
    
        function setImage($image) {
            $this->image = $image;
        }

            
        function ajouterProduit() {
            $date = date('Y-m-d');
            $this->prix = str_replace(',', '.', $this->prix);
            $this->prix = floatval($this->prix);
            try {
                $sql = "INSERT INTO produit (libelle, prix, discount, id_categorie, date_creation, description, images) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $this->connexion->prepare($sql);
                $stmt->execute([$this->libelle, $this->prix, $this->discount, $this->categorie, $date, $this->description, $this->image]);
                return true;
            } catch (PDOException $e) {
                echo "Erreur lors de l'ajout du produit: " . $e->getMessage();
                return false;
            }
        }
        function getCategories() {
            try {
                $sql = "SELECT * FROM categorie";
                $stmt = $this->connexion->query($sql);
        
                
                if ($stmt) {
                    return $stmt->fetchAll(PDO::FETCH_ASSOC);
                } else {
                    return [];
                }
            } catch (PDOException $e) {
                echo "Erreur dans la requête SQL : " . $e->getMessage();
                return [];
            }
        }

        function getAllProduits() {

            $stmt = $this->connexion->query("SELECT produit.*, categorie.libelle as 'categorie_libelle'
                                        FROM produit
                                        INNER JOIN categorie ON produit.id_categorie = categorie.id");
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        }

        function supprimerProduit($id) {
            try {
                
                $sql = "DELETE FROM produit WHERE id = ?";
                $stmt = $this->connexion->prepare($sql);

                
                $stmt->execute([$id]);

                if ($stmt->rowCount() > 0) {
                    return true;
                } else {
                    return false;
                }
            } catch (PDOException $e) {
                echo "Erreur lors de la suppression du produit: " . $e->getMessage();
                return false;
            }
        }

        function getProduitById($id) {
            $sql = "SELECT * FROM produit WHERE id = ?";
            $stmt = $this->connexion->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_OBJ);
        }

        function modifierProduit($id, $libelle, $prix, $discount, $categorie, $description, $image = null) {
            try {
                $prix = str_replace(',', '.', $prix);
                $prix = floatval($prix);
                if ($image !== null) {
                    $sql = "UPDATE produit SET libelle = ?, prix = ?, discount = ?, id_categorie = ?, description = ?, images = ? WHERE id = ?";
                    $stmt = $this->connexion->prepare($sql);
                    $stmt->execute([$libelle, $prix, $discount, $categorie, $description, $image, $id]);
                } else {

                    $sql = "UPDATE produit SET libelle = ?, prix = ?, discount = ?, id_categorie = ?, description = ? WHERE id = ?";
                    $stmt = $this->connexion->prepare($sql);
                    $stmt->execute([$libelle, $prix, $discount, $categorie, $description, $id]);
                }

                
                return $stmt->rowCount() > 0;
            } catch (PDOException $e) {
                echo "Erreur lors de la modification du produit: " . $e->getMessage();
                return false;
            }
        }


    }