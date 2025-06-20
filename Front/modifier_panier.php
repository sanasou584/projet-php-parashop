<?php
//session_start();
require_once '../classe/Panier1.php';
if (isset($_SESSION['client']['id_client'])) {
    $id_client = $_SESSION['client']['id_client'];
} else {
    $id_client = null;
}
$panier = new Panier1( $id_client );

if (isset($_POST['id_produit'])) {
    $idProduit = $_POST['id_produit'];

    if ($_POST['action'] == 'incrementer') {
        $panier->ajouterProduit($idProduit, 1);
    } elseif ($_POST['action'] == 'decrementer') {
        $panier->diminuerQuantite($idProduit);
    } elseif ($_POST['action'] == 'supprimer') {
        $panier->supprimerProduit($idProduit);
    }
}



header("Location:index.php?page=voir_panier");
exit();
