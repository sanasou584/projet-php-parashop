<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../classe/Panier1.php';
require_once '../classe/Produit.php';
require_once '../classe/Client.php';


if (!isset($_SESSION['client'])) {
    header("Location:index.php?page=connexion");
    exit();
}
$id_client = $_SESSION['client']['id_client'];
$panier = new Panier1($id_client);
$produitsPanier = $panier->getPanier();
//var_dump($produitsPanier);die;
$totalCommande = 0;

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .myrose{
            background-color:#ed4a72 !important;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Mon Panier</h2>

    <?php if (empty($produitsPanier)) : ?>
        <p class="alert alert-warning">Votre panier est vide.</p>
    <?php else : ?>
        <table class="table table-bordered">
            <thead class="table-success">
                <tr>
                    <th class="text-center">Image</th>
                    <th class="text-center">Nom du produit</th>
                    <th class="text-center">Quantité</th>
                    <th class="text-center">Prix unitaire</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $produit = new Produit();
                foreach ($produitsPanier as $idProduit => $quantite) {
                    $prod = $produit->getProduitById($idProduit);
                    if ($prod) {
                        $totalProduit = $prod->prix * $quantite;
                        $totalCommande += $totalProduit;
                        ?>
                        <tr>
                    
                            <td class="text-center"><img src="../upload/produit/<?= $prod->images ?>" alt="Produit" width="50"></td>
                            
            
                            <td class="text-center"><?= $prod->libelle ?></td>
                            
                            <!--qt -->
                            <td class="text-center">
                                <form action="index.php?page=modifier_panier" method="POST" style="display: flex;justify-content: center;">
                                    <input type="hidden" name="id_produit" value="<?= $idProduit ?>">
                                    <button type="submit" name="action" value="decrementer" class="btn btn-sm btn-outline-primary">-</button>
                                    <input type="text" name="quantite" value="<?= $quantite ?>" class="form-control text-center mx-1" style="width: 50px;" readonly>
                                    <button type="submit" name="action" value="incrementer" class="btn btn-sm btn-outline-primary">+</button>
                                </form>
                            </td>
                            
                            
                            <td class="text-center"><?= number_format($prod->prix, 2) ?> DT</td>
                            
                            
                            <td class="text-center"><?= number_format($totalProduit, 2) ?> DT</td>
                            
                            
                            <td class="text-center">
                                <form action="index.php?page=modifier_panier" method="POST">
                                    <input type="hidden" name="id_produit" value="<?= $idProduit ?>">
                                    <button type="submit" name="action" value="supprimer" class="btn btn-sm btn-danger myrose"><i class="fa-solid fa-trash"></i> Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>

        
        <h4 class="text-end">Total de la commande : <strong><?= number_format($totalCommande, 2) ?> DT</strong></h4>
        <div class="d-flex justify-content-end align-items-center mt-3">
            <form action="index.php?page=videpanier"  method="POST" class="me-3">
            <button type="submit" name="action" value="vider" class="btn  btn-danger myrose mt-3"> Vider le panier</button>
            </form>
    
            
            <form action="index.php?page=valider_commande" method="POST">
                <input type="hidden" name="total_commande" value="<?= $totalCommande ?>">
                <button type="submit" class="btn btn-success mt-3" name="valider">Valider la commande</button>
            </form>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
