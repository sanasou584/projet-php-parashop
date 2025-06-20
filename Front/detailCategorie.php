<?php
require_once '../classe/Categorie.php';



if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID de catégorie manquant !</div>";
    exit;
}

$id = $_GET['id'];

$categorie = new Categorie();

$categories = $categorie->getCategorieById($id);
$produits = $categorie->getProduitsByCategorie($id);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./include/public/styleindex.css">
    <script>
        function showIcon(card) {
            card.querySelector(".icon-overlay").style.display = "hidden";
        }

        function hideIcon(card) {
            card.querySelector(".icon-overlay").style.display = "opacity: 1";
        }
    </script>
    <style>
    .card {
        position: relative;
        overflow: hidden;
    }
    .card-text
    {
        text-align: left;
    }
    .nom-produit{
        color: black !important;
        font-weight: 700;
        font-size: 17px;
    }
    .icon-overlay {
        position: absolute;
        top: 36%;
        right: 44%;
        width: 40px;
        height: 40px;
        background: rgba(0, 0, 0, 0.7);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 16px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .voir{

        display: inline-block;
        background: white;
        height: 46px;
        width: 55px;
        border-radius: 8px;
        margin-left: 214px !important;
    }
    .text-body-secondary{
    font-size: 16px;
    color: rgba(190, 26, 68, 1) !important;
    font-weight: 700;
    }
    .card:hover .icon-overlay {
        opacity: 1;
    }
    </style>
    <title><?= $categories['libelle'] ?></title>
</head>
<body>
</body>
</html>
<div class="container container-xxl py-2">
    <h3><?= $categories['libelle'] ?></h3>
    <div class="row">
        <?php foreach ($produits as $produit) { ?>
            <div class="col-md-3 mb-4" onmouseover="showIcon(this)" onmouseout="hideIcon(this)">
                <a class="nav-link active" href="?page=detailProduit&id=<?= $produit['id'] ?>">
                    <div class="">
                        <div class="icon-overlay">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <img src="../upload/produit/<?= $produit['images'] ?>" class="card-img-top" alt="Produit" height="300">
                        <div class="card-body caption">
                            <h5 class="card-title nom-produit"><?= $produit['libelle'] ?></h5>
                            <p class="card-text mt-3"><small class="text-body-secondary"><?= $produit['prix'] ?> DT</small></p>
                            <div class ="voir">
                                <a class="nav-link active" href="?page=detailProduit&id=<?= $produit['id'] ?>">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php } ?>

        <?php if (empty($produits)) { ?>
            <div class="alert alert-info" role="alert">
                Pas de produits pour le moment !
            </div>
        <?php } ?>
    </div>
</div>
