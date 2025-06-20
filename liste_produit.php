<?php
    require_once __DIR__ .'/classe/Produit.php';
    $produit = new Produit();

    $produits = $produit->getAllProduits();
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="include/public/styles.css" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <title>Liste des Produits</title>
    </head>
    <body>
    <div class="container container-xxl">
        <h3>Liste des produits</h3>
        <a href="dashboard.php?page=Ajouter_produit" class="btn btn-primary" style="margin-bottom: 17px;">Ajouter produit</a>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Libelle</th>
                    <th>Prix</th>
                    <th>Discount</th>
                    <th>Categorie</th>
                    <th>Date création</th>
                    <th>Image</th>
                    <th>Opération</th>
                </tr>
            </thead>
            <tbody>
            <?php
            
            foreach($produits as $produit) {
            ?>
                <tr>
                    <td><?= $produit->id ?></td>
                    <td><p><?= $produit->libelle ?><p></td>
                    <td><?= $produit->prix ?> DT</td>
                    <td><?= $produit->discount ?> %</td>
                    <td><?= $produit->categorie_libelle ?></td>
                    <td><?= $produit->date_creation ?></td>
                    <td>
                        <img class="img-fluid" src="../upload/produit/<?= $produit->images ?>" alt="" width="90px" height="10%">
                    </td>
                    <td>
                        <a href="dashboard.php?page=modifier_produit&id=<?= $produit->id ?>" class="btn btn-warning btn-sm">Modifier</a>
                        <a href="dashboard.php?page=supprimer_produit&id=<?= $produit->id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous supprimer <?= $produit->libelle ?> ?')">Supprimer</a>
                    </td>

                </tr>
            <?php
            }
            ?>
            </tbody>
        </table>
    </div>
    </body>
</html>

