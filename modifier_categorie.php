<?php


require_once __DIR__ .'/classe/Categorie.php';

$categorie = new Categorie();
$id = $_GET['id'];
$category = $categorie->getCategorieById($id);
//var_dump($_POST);
if (isset($_POST['modifier'])) {
    
    $libelle = $_POST['libelle'];
    $description = $_POST['description'];
    $filename = '';

    
    if (isset($_FILES['image']) && $_FILES['image']['name'] !== '') {
        $image = $_FILES['image']['name'];
        $filename = uniqid() . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], '../upload/categorie/' . $filename);
    } else {

        $filename = $category['image'];
    }

    $updated = $categorie->modifierCategorie($id, $libelle, $description, $filename);

    
    if ($updated) {
        header('Location: dashboard.php?page=liste_categorie');
        exit();
    } else {
        $message = "<div>Erreur lors de la modification de la categorie.</div>";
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <title>Modifier catégorie</title>
</head>
<body>
    <div class="container container-xxl">
        <h3>Modifier catégorie</h3>
        
        <?php if (isset($message)): ?>
            <div class="alert alert-danger" role="alert">
                <?=$message ?>
            </div>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <label class="form-label">Libelle</label>
            <input type="text" class="form-control" name="libelle" value="<?=$category['libelle'] ?>" required>

            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" required><?=$category['description'] ?></textarea>

            <label class="form-label">Image</label>
            <input type="file" class="form-control" name="image">

            <img class="img" src="../upload/categorie/<?= $category['image'] ?>" width="20%" height="20%"><br>

            <input type="submit" value="Modifier catégorie" class="btn btn-primary my-2" name="modifier">
        </form>
    </div>
</body>
</html>
