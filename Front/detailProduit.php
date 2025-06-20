<?php
require_once '../classe/Produit.php';

if (!isset($_GET['id'])) {
    echo "ID produit non reçu !";
    exit;
}

$id = $_GET['id'];
$produit = new Produit();
$prod = $produit->getProduitById($id);

if (!$prod) {
    echo "Produit non trouvé !";
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .fa-star{
            color:#ffd43b;
            cursor: pointer;
        }
        #carteproduit{
            color:white;
        }
        .bg-danger,.btn-primary{
            background-color:#ec4a73 !important;
            border :#ec4a73 !important;
        }
        .btn-success,.bg-success{
            background-color:#00ab7d !important;
        }
        #souhait{
            margin-top: -1px;
            margin-left: 6px;
            background-color:#FF0000 !important;
            
        }
        #souhait:hover,#myheart:hover{
            color:#00ab7d !important;
        }
        #myheart{
            
            text-decoration: none;
            font-size: 12px;
            color: rgba(105, 105, 115, 1) !important;
        }
        

    </style>


    <link rel="stylesheet" href="styles.css">
    <title>Produit | <?= $prod->libelle?></title>
</head>
<body>
    

    <div class="container py-5">
        <div class="row">
            <div class="col-md-6">
                <img class="img-fluid" src="../upload/produit/<?= $prod->images?>" alt="Image du produit">
            </div>
            <div class="col-md-6">
                <div class="d-flex">
                    <h1 class="w-100"><?= $prod->libelle?></h1>
                    <?php if (!empty($prod->discount)): ?>
                        <p><span class="badge bg-success">-<?= $prod->discount ?>%</span></p>
                    <?php endif; ?>
                </div>
                <hr>
                <div class="d-flex">
                    <?php
                    $prix = $prod->prix;
                    $discount = $prod->discount;
                    $total = !empty($discount) ? $prix - (($prix * $discount) / 100) : $prix;
                    ?>
                    <?php if (!empty($discount)): ?>
                        <h5 class="mx-1"><span class="badge bg-danger"><strike><?= $prix ?> DT</strike></span></h5>
                    <?php endif; ?>
                    <h5 class="mx-1"><span class="badge bg-success"><?= $total ?> DT</span></h5>
                </div>
                <p><?= $prod->description ?></p>
                <div id="stars">
                    <i class="fa-regular fa-star" onclick="etoile(this)"></i>
                    <i class="fa-regular fa-star" onclick="etoile(this)"></i>
                    <i class="fa-regular fa-star" onclick="etoile(this)"></i>
                    <i class="fa-regular fa-star" onclick="etoile(this)"></i>
                    <i class="fa-regular fa-star" onclick="etoile(this)"></i>
                </div>
                <hr>
                
                <div class="d-flex mb-3">
                    <a href="ajouter_wishlist.php?id=<?= $prod->id ?>" id="myheart"> <i class="fa-regular fa-heart"></i> <span>Ajouter à la liste de souhaits</span></a>
                </div>
                
                <div class="d-flex mb-3">
                    <div>
                        <form action="?page=ajouter_panier" method="POST" class="d-flex mb-3">
                            <button  type="button" class="btn btn-primary mx-2 dim" onclick="decrementer()">-</button>
                            <input type="hidden" name="id_produit" value="<?= $prod->id ?>">
                            <input class="form-control" type="number"  name ="qty"value="1" max="90" min="1" id="qt" style="width: 70px;">
                            <button  type="button" class="btn btn-primary mx-2 aug" onclick="incrementer()">+</button>
                    </div>
                        <div class="container">
                            <div class="input-group mb-3">
                                <span class="btn btn-success"> <i class="fa-solid fa-cart-shopping" id="carteproduit"></i> </i></span>
                                <input type="submit" name="ajoutpanier" value="Ajouter au panier"  class="btn btn-success">
                            </div>
                        </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
        function incrementer() {
            let input = document.getElementById("qt");
            let valeur = parseInt(input.value);
            if (valeur < 90) {
                input.value = valeur + 1;
            }
        }

        function decrementer() {
            let input = document.getElementById("qt");
            let valeur = parseInt(input.value);
            if (valeur > 0) {
                input.value = valeur - 1;
            }
        }
        function etoile(element) {
            element.className = "fa-solid fa-star";
    }

    </script>
</html>
