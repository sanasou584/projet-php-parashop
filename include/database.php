<?php

class Database {
    private $connexion;

    function __construct() {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "ecommerce";

        try {
            
            $this->connexion = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            
            $this->connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Erreur de connexion : " . $e->getMessage();
        }
    }

    
    function getConnexion() {
        return $this->connexion;
    }
}

?>
