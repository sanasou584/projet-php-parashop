<?php
session_start();
require_once '../classe/Favorie.php';

if (!isset($_SESSION['client'])) {
    header('Location: index.php?page=connexion');
    exit();
}
$id_prod =$_GET['id'];
if (isset($_GET['id'])) {
    $id_produit = (int) $_GET['id'];
    $id_client = $_SESSION['client']['id_client'];

    $souhaits = new Favorie();
    $souhaits->ajouterFavorie($id_client, $id_produit);
}
// Rediriger vers la page précédente ou vers la wishlist
header("Location:index.php?page=detailProduit&id=" . $id_produit);
exit();
