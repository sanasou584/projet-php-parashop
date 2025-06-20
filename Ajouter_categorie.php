<?php
require_once 'classe/Categorie.php';
$categorie = new Categorie();
var_dump($_POST);
if (isset($_POST['ajouter'])) {
   $libelle = $_POST['libelle'];
   $description = $_POST['description'];
   $filename = '';

   if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
      $image = $_FILES['image']['name'];
      $filename = uniqid() . $image;
      move_uploaded_file($_FILES['image']['tmp_name'], '../upload/categorie/' . $filename);
   }

   if (!empty($libelle) && !empty($description) && !empty($filename)) {

      $categorie->setLibelle($libelle);
      $categorie->setDescription($description);
      $categorie->setImage($filename);

      if ($categorie->ajouterCategorie()) {
         $successMessage = "La categorie \"$libelle\" a été ajouté avec succès.";
      } else {
         $errorMessage = "Une erreur est survenue lors de l'ajout de la categorie.";
      }
   } else {
         $errorMessage = "Libelle, description et image sont obligatoires.";
   }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="include/public/styles.css" />
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
   <title>Ajouter categorie</title>
</head>
<body>
   <div class="container container-xxl">
      <h3>Ajouter categorie</h3>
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
         <label class="form-label">Libelle</label>
         <input type="text" class="form-control" name="libelle">
      </div>
         <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description"></textarea>
         </div>
         <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" class="form-control" name="image" id="image">
         </div>
         <input type="submit" value="Ajouter categorie" class="btn btn-primary my-2" id="mybtn" name="ajouter">
      </form>
   </div>
</body>
</html>
