<?php

require_once __DIR__ .'/classe/Categorie.php';
$categorie = new Categorie();

$categories = $categorie->getAllCategories();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des catégories</title>
    
    <link rel="stylesheet" href="include/public/styles.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container container-xxl">
        <h3>Liste des catégories</h3>
        <a href="dashboard.php?page=Ajouter_categorie" class="btn btn-primary" style="margin-bottom: 17px;">Ajouter catégorie</a>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Libelle</th>
                    <th>Description</th>
                    <th>Icone</th>
                    <th>Date</th>
                    <th>Opération</th>
                </tr>
            </thead>
            <tbody>
    <?php
        foreach($categories as $cat){
            ?>
            <tr>
                <td><?= $cat['id']?></td>
                <td><?= $cat['libelle']?></td>
                <td><?= $cat['description']?></td>
                <td>
                <img class="img-fluid" src="../upload/categorie/<?= $cat['image'] ?>" alt="" width="90px" height="10%">
                </td>
                <td><?= $cat['date_creation']?></td>
                <td>
                    <a href="dashboard.php?page=modifier_categorie&id=<?= $cat['id']?>" class="btn btn-warning btn-sm"> Modifier</a>
                    <a href="dashboard.php?page=supprimer_categorie&id=<?= $cat['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Voulez vous supprimer <?= $cat['libelle']?>')">Supprimer</a>
                </td>
            </tr>
        <?php }?>
        </tbody>
        </table>
    </div>
</body>
</html>


