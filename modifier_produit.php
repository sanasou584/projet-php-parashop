<?php
ob_start();
require_once __DIR__ .'/classe/Produit.php';

$id = $_GET['id'];

$produit = new Produit();
$prod = $produit->getProduitById($id);
if (isset($_POST['modifier'])) {
    
    $libelle = $_POST['libelle'];
    $prix = $_POST['prix'];
    $discount = $_POST['discount'];
    $categorie = $_POST['categorie'];
    $description = $_POST['description'];
    $filename = '';

    
    if (isset($_FILES['image']) && $_FILES['image']['name'] !== '') {
        $image = $_FILES['image']['name'];
        $filename = uniqid() . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], '../upload/produit/' . $filename);
    } else {

        $filename = $produitData->images;
    }

    $updated = $produit->modifierProduit($id, $libelle, $prix, $discount, $categorie, $description, $filename);

    
    if ($updated) {
        header('Location: dashboard.php?page=liste_produit');
        exit();
    } else {
        echo "<div class='alert alert-danger' role='alert'>Erreur lors de la modification du produit.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="include/public/styles.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <script type="text/javascript">

        function updateDiscountValue() {
            var discount = document.querySelector("[name='discount']").value;
            document.getElementById("discountValue").innerText = "Discount: " + discount + "%";
        }
        window.onload = updateDiscountValue;
    </script>
    <title>Modifier Produit</title>
</head>
<body>
    <div class="container container-xxl">
        <h3>Modifier Produit</h3>
        
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $prod->id ?>">

            <label class="form-label">Libelle</label>
            <input type="text" class="form-control" name="libelle" value="<?= $prod->libelle ?>" required>

            <label class="form-label">Prix</label>
            <input type="number" class="form-control" step="0.01" min="0" name="prix" value="<?= $prod->prix ?>" required>

            <label class="form-label">Discount</label>
            <input type="range" class="form-control" name="discount" value="<?= $prod->discount ?>" min="0" max="90" oninput="updateDiscountValue()" required>
            <p id="discountValue">Discount: <?= $prod->discount ?>%</p>

            <label class="form-label">Image</label>
            <input type="file" class="form-control" name="image">

            <img class="img" src="../upload/produit/<?= $prod->images ?>" width="20%" height="20%"><br>

            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?= $prod->description ?></textarea>

            <label class="form-label">Categorie</label>
            <select name="categorie" class="form-control" required>
                <option value="">Choisissez une catégorie</option>
                <?php
                $categories =$produit->getCategories();
                
                if (!empty($categories)) {
                    foreach ($categories as $categorie) {
                        echo "<option selected value='".$categorie['id']."'>".$categorie['libelle']."</option>";
                    }
                } else {
                    echo "<option value=''>Aucune catégorie disponible</option>";
                }
                ?>
            </select>

            <input type="submit" value="Modifier produit" class="btn btn-primary my-2" name="modifier">
        </form>

    </div>

</body>
</html>
