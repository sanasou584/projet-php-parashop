<?php
    require_once __DIR__ .'/classe/Produit.php';
    $produit = new Produit();
    
if (isset($_POST['ajouter'])) {
    $libelle = $_POST['libelle'];
    $prix = $_POST['prix'];
    $discount = $_POST['discount'];
    $categorie = $_POST['categorie'];
    $description = $_POST['description'];
    $filename = '';


    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image']['name'];
        $filename = uniqid() . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], '../upload/produit/' . $filename);
    }

    
    if (!empty($libelle) && !empty($prix) && !empty($categorie)) {
        
        $produit->setLibelle($libelle);
        $produit->setPrix($prix);
        $produit->setDiscount($discount);
        $produit->setCategorie($categorie);
        $produit->setDescription($description);
        $produit->setImage($filename);

        
        if ($produit->ajouterProduit()) {
            $successMessage = "Le produit \"$libelle\" a été ajouté avec succès.";
        } else {
            $errorMessage = "Une erreur est survenue lors de l'ajout du produit.";
        }
    } else {
        $errorMessage = "Libelle, prix et catégorie sont obligatoires.";
    }
}

?>

<!DOCTYPE html>
    <html lang="fr" lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="include/public/styles.css" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <title>Ajouter Produit</title>
        <script type="text/javascript">
            
            function updateDiscountValue() {
                
                var discount = document.getElementById("discountRange").value;
    
                document.getElementById("discountValue").innerText = "Discount: " + discount + "%";
            }
    
            window.onload = function() {
                updateDiscountValue();
            };
        </script>
    </head>
    <body>
        <div class="container container-xxl">
            <h3>Ajouter un Produit</h3>
    
            
            <?php if (!empty($successMessage)) { ?>
                <div class="alert alert-success" role="alert">
                    <?php echo $successMessage; ?>
                </div>
            <?php } ?>
    
            <?php if (!empty($errorMessage)) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $errorMessage; ?>
                </div>
            <?php } ?>
    
            <form action="" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="libelle" class="form-label">Libelle</label>
                    <input type="text" class="form-control" name="libelle" id="libelle" required>
                </div>
    
                <div class="mb-3">
                    <label for="prix" class="form-label" >Prix</label>
                    <input type="text" class="form-control" step="0.1" name="prix" id="prix" min="0" required>
                </div>
    
                <div class="mb-3">
                    <label for="discount" class="form-label">Discount</label>
                    <input type="range" class="form-control" name="discount" id="discountRange" value="0" min="0" max="90" oninput="updateDiscountValue()" />
                    
                    <p id="discountValue">Discount: 0%</p>
                </div>
    
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" class="form-control" name="image" id="image">
                </div>
    
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" name="description" id="description" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="categorie" class="form-label">Catégorie</label>
                    <select class="form-control" name="categorie" id="categorie" required>
                        <option value="">Choisissez une catégorie</option>
                        <?php
                        $categories = $produit->getCategories(); 
                        //var_dump($categories); die;
    
                    
                        if (count($categories) > 0) {
                            foreach ($categories as $categorie) {
                                echo "<option value='" . $categorie['id'] . "'>" . $categorie['libelle'] . "</option>";
                            }
                        } else {
                            echo "<option value=''>Aucune catégorie disponible</option>";
                        }
                        ?>
                    </select>
    
                </div>
    
                <input type="submit" value="Ajouter produit" class="btn btn-primary my-2" id ="mybtn"name ="ajouter">
            </form>
        </div>
    </body>
</html>
    