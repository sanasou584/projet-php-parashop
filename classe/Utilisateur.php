<?php
require_once __DIR__ . '/../include/database.php';
class Utilisateur {
    private $connexion;
    private $id;
    private $nom;
    private $prenom;
    private $telephone;
    private $email;
    private $password;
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

    function getNom() {
        return $this->nom;
    }

    function setNom($nom) {
        $this->nom = $nom;
    }

    function setPrenom($prenom) {
        $this->prenom = $prenom;
    }

    function getPrenom() {
        return $this->prenom;
    }

    function setTelephone($telephone) {
        $this->telephone = $telephone;
    }

    function getTelephone() {
        return $this->telephone;
    }

    function setEmail($email) {
        $this->email = $email;
    }

    function getEmail() {
        return $this->email;
    }

    function getPassword() {
        return $this->password;
    }

    function setPassword($password) {
        $this->password = $password;
    }

    function getDateCreation() {
        return $this->date_creation;
    }

    function setDateCreation($date_creation) {
        $this->date_creation = $date_creation;
    }

    function inscrire($nom,$prenom,$telephone,$email,$password) {
        if (!empty($password) && !empty($nom)&& !empty($prenom)&& !empty($telephone)&& !empty($email)) {
            $date = date('Y-m-d');

            try {
                $sql = $this->connexion->prepare("INSERT INTO utilisateur (nom,prenom,telephone,email,password,date_creation) VALUES (?,?,?,?, ?, ?)");
                $sql->execute([$nom,$prenom,$telephone,$email,$password,$date]);
                return true;
            } catch (PDOException $e) {
                echo "Erreur lors de l'inscription : " . $e->getMessage();
            }
        }
        return false;
    }
    
    function connecter($email, $password) {
        $sql = $this->connexion->prepare("SELECT * FROM utilisateur WHERE email = ? AND password = ?");
        $sql->execute([$email, $password]);
        $user = $sql->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            session_start();
            $_SESSION['utilisateur'] = $user;
            return true;
        }
        return false;
    }
}
?>
