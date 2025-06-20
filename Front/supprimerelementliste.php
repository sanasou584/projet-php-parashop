<?php
require_once '../classe/Favorie.php';
session_start();

if (isset($_POST['id_produit']) && isset($_SESSION['client'])) {
    $id_produit = $_POST['id_produit'];
    $id_client = $_SESSION['client']['id_client'];

    $favorie = new Favorie();
    $favorie->supprimerFavorie($id_client, $id_produit);
}

header('Location: index.php?page=liste_souhait');
exit();

?>