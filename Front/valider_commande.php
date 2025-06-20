<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


require_once '../classe/Panier.php';
require_once '../classe/Commande.php';
require_once '../classe/LigneCommande.php';
require_once '../classe/Produit.php';



if (!isset($_SESSION['client'])) {
    header("Location: dashbordclientcopy.php?page=connexion");
    exit();
}

$id_client = $_SESSION['client']['id_client'];

$panier = new Panier1($id_client);
$produitsPanier = $panier->getPanier();
$totalCommande = 0;


if (empty($produitsPanier)) {
    echo "Votre panier est vide.";
    exit();
}




$commande = new Commande();
$ligneCommande = new LigneCommande();


foreach ($produitsPanier as $idProduit => $quantite) {
    $produit = (new Produit())->getProduitById($idProduit);
    if ($produit) {
        $totalCommande += $produit->prix * $quantite; 
    }
}


$id_commande = $commande->creerCommande($id_client, $totalCommande);


foreach ($produitsPanier as $idProduit => $quantite) {
    $produit = (new Produit())->getProduitById($idProduit);
    if ($produit) {
        $ligneCommande->ajouterLigneCommande($id_commande, $idProduit, $produit->prix, $quantite, $produit->prix * $quantite);
    }
}


$panier->viderPanier();


header("Location: index.php?commande=validee");
exit();
?>
