<?php
require_once '../classe/Favorie.php';
require_once '../classe/Produit.php';
if (!isset($_SESSION['client'])) {
    header("Location:index.php?page=connexion");
    exit();
}
$id_client = $_SESSION['client']['id_client'];
$favlist = new Favorie();
$lalisteDesfav = $favlist->getTousProduits($id_client);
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
        .verte{
            background-color:#00ab7d !important;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Ma Liste de souhait </h2>

    <?php if (empty($lalisteDesfav)) : ?>
        <p class="alert alert-warning">Votre liste est vide.</p>
    <?php else : ?>
        <table class="table table-bordered">
            <thead class="table-success">
                <tr>
                    <th class="text-center">Image</th>
                    <th class="text-center">Nom du produit</th>
                    <th class="text-center">Prix unitaire</th>
                    <th class="text-center"> Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($lalisteDesfav as $fav ) {

                        ?>
                        <tr>
                            <td class="text-center"><img src="../upload/produit/<?= $fav ['images'] ?>" alt="Produit" width="50"></td>
                            <td class="text-center"><?= $fav['libelle'] ?></td>
                            <td class="text-center"><?= number_format($fav['prix'], 2) ?> DT</td>

                            <td class="text-center d-flex justify-content-center" style="gap: 10px;">
                                <form action="index.php?page=supprimerelementliste" method="POST" class="mr-3">
                                    <input type="hidden" name="id_produit" value="<?= $fav['id'] ?>">
                                    <button type="submit" name="action" value="supprimer" class="btn btn-sm btn-danger myrose"><i class="fa-solid fa-trash"></i></button>
                                </form>
            
                            </td>
                        </tr>
                        <?php
                    }
                ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>

