<?php
require_once __DIR__ . '/../include/database.php';


class Categorie {
    private $libelle;
    private $description;
    private $icone;
    private $image;
    private $connexion;

    function setLibelle($libelle){
        $this->libelle = $libelle;
    }

    function getDescription(){
        return $this->getDescription;
    }

    function setDescription($description){
        $this->description = $description;
    }

    function getImage(){
        return $this->image;
    }

    function setImage($image){
        $this->image = $image;
    }

    function __construct() {
        $database = new Database();
        $this->connexion = $database->getConnexion();
        
    }
    function ajouterCategorie() {
        if (!empty($this->libelle) && !empty($this->description)) {
            
            $sqlState = $this->connexion->prepare('INSERT INTO categorie(libelle, description,image) VALUES(?, ?,?)');
            return $sqlState->execute([$this->libelle, $this->description,$this->image]);
        }
        return false;
    }
    function getLibelle() {
        return $this->libelle;
    }

    function getAllCategories(){
        $sql = "SELECT * FROM categorie";
        $stmt = $this->connexion->query($sql);
        return $stmt->fetchALL(PDO::FETCH_ASSOC);
    }

    function supprimerCategorie($id) {
        try {
            $sql = "DELETE FROM categorie WHERE id = ?";
            $stmt = $this->connexion->prepare($sql);
            $stmt->execute([$id]);

            return $stmt->rowCount() > 0; //okl
        } catch (PDOException $e) {
            echo "Erreur lors de la suppression de la catégorie : " . $e->getMessage();
            return false;
        }
    }


    function getCategorieById($id) {
        $sql = 'SELECT * FROM categorie WHERE id = ?';
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function modifierCategorie($id, $libelle, $description, $image = null) {
        try{

            if ($image !== null) {
                $sql = 'UPDATE categorie SET libelle = ?, description = ?, image = ? WHERE id = ?';
                $stmt = $this->connexion->prepare($sql);
                $stmt->execute([$libelle, $description, $image, $id]);
            }else{
                $sql = 'UPDATE categorie SET libelle = ?, description = ? WHERE id = ?';
                $stmt = $this->connexion->prepare($sql);
                $stmt->execute([$libelle, $description, $id]);
            }

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            echo "Erreur lors de la modification de la categorie: " . $e->getMessage();
            return false;
        }
    }
    /*** prods / cat ***/
    function getProduitsByCategorie($id) {
        $sql = $this->connexion->prepare('SELECT * FROM produit WHERE id_categorie = ?');
        $sql->execute([$id]);
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
    
    

}
?>
