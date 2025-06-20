<?php

require_once __DIR__ .'/classe/Produit.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $produit = new Produit();

    $supprime = $produit->supprimerProduit($id);

    if ($supprime) {

        header('Location: dashboard.php?page=liste_produit');
        exit();
    } else {
        echo "Erreur lors de la suppression du produit.";
    }
} else {
    echo "Produit non spécifié.";
}
?>
