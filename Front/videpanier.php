<?php
require_once '../classe/Panier1.php';
if (isset($_SESSION['client']['id_client'])) {
    $id_client = $_SESSION['client']['id_client'];
} else {
    $id_client = null;
}
$panier = new Panier1($id_client);
if (isset($_POST['action']) && $_POST['action'] == 'vider') {
    $panier->viderPanier();
}
header("Location:index.php?page=voir_panier");
exit();
?>
