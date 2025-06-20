<?php

//session_start();



if (!isset($_SESSION['utilisateur'])) {
    header("Location: connexion.php");
    exit();
}


require_once __DIR__ .'/classe/Commande.php';

$commande = new Commande();
$commandes = $commande->getAllCommandes();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Gestion des Commandes</h2>

    
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID Commande</th>
                <th>ID Client</th>
                <th>Total</th>
                <th>Date</th>
                <th>État</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            
            foreach ($commandes as $commande) {
                echo "<tr>";
                echo "<td>" . $commande['id'] . "</td>";
                echo "<td>" . $commande['id_client'] . "</td>";
                echo "<td>" . number_format($commande['total'], 2) . " DT</td>";
                echo "<td>" . $commande['date_creation'] . "</td>";
                echo "<td>" . $commande['etat'] . "</td>";
                echo "<td>";
                
                
                echo "<form action='dashboard.php?page=gerer_commande' method='POST'>";
                echo "<input type='hidden' name='id_commande' value='" . $commande['id'] . "'>";
                echo "<select name='etat' class='form-select' style='width: 150px;'>";

                
                if ($commande['etat'] == 'En cours') {
                    echo "<option value='En cours' selected>En cours</option>";
                } else {
                    echo "<option value='En cours'>En cours</option>";
                }

                
                if ($commande['etat'] == 'Expédiée') {
                    echo "<option value='Expédiée' selected>Expédiée</option>";
                } else {
                    echo "<option value='Expédiée'>Expédiée</option>";
                }

                
                if ($commande['etat'] == 'Livrée') {
                    echo "<option value='Livrée' selected>Livrée</option>";
                } else {
                    echo "<option value='Livrée'>Livrée</option>";
                }

                echo "</select>";

                echo "<button type='submit' name='changer_etat' class='btn btn-primary btn-sm mt-2'>Modifier</button>";
                echo "</form>";
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php

if (isset($_POST['changer_etat'])) {
    $id_commande = $_POST['id_commande'];
    $etat = $_POST['etat'];

    
    $commande = new Commande();
    if ($commande->changerEtatCommande($id_commande, $etat)) {

        echo "<script>alert('État de la commande mis à jour avec succès');</script>";
        echo "<script>window.location.href = 'dashboard.php?page=gerer_commande';</script>";
    } else {
        
        echo "<script>alert('Erreur lors de la mise à jour de l\'état de la commande');</script>";
    }
}
?>

</body>
</html>
