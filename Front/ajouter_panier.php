<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ob_start();
require_once '../classe/Panier1.php';

if (isset($_SESSION['id_client'])) {
    $id_client = $_SESSION['id_client'];
} else {
    header("Location: index.php?page=connexion");
    exit();
}

if (isset($_POST['ajoutpanier'])) {
    $id_produit = $_POST['id_produit'];
    $quantite = $_POST['qty'];

    if ($id_produit > 0 && $quantite > 0) {
        $panier = new Panier1($id_client);
        $panier->ajouterProduit($id_produit, $quantite);

        header("Location: index.php?page=detailProduit&id=" . $id_produit);
        exit();
    } else {
        echo "Erreur : Données invalides.";
    }
}

ob_end_flush();
