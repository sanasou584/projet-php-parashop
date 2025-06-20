<?php


require_once '../classe/Client.php';

$Client = new Client();

if (!isset($_SESSION['client'])) {
    header("Location: ./connexion.php");
    exit;
}

$id_client = $_SESSION['client']['id_client'];

$monclient = $Client->getClientById($id_client);
if (isset($_POST['modifier'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];

    if ($Client->modifierClient($id_client, $nom, $prenom, $telephone, $email)) {
        $_SESSION['client']['nom'] = $nom;
        $_SESSION['client']['prenom'] = $prenom;
        $_SESSION['client']['telephone'] = $telephone;
        $_SESSION['client']['email'] = $email;

        $message = "Coordonnées mises à jour avec succès.";

    } else {
        $message = "Erreur lors de la mise à jour.";
    }


}


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .form-container {
            max-width: 500px;
            margin: 40px auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="form-container">
    <h2 class="mb-4 text-center">Modifier mes coordonnées</h2>

<?php if (isset($message)) : ?>
    <div class="alert <?= $message == "Coordonnées mises à jour avec succès." ? 'alert-success' : 'alert-danger'; ?>" role="alert">
        <?= $message ?>
    </div>
<?php endif; ?>
        <form method="post">
            <label class="form-label">Nom :</label>
            <input type="text" class="form-control" name="nom" value="<?= $monclient->nom ?>" required><br>

            <label class="form-label">Prénom :</label>
            <input type="text" class="form-control" name="prenom" value="<?= $monclient->prenom ?>" required><br>

            <label class="form-label">Téléphone :</label>
            <input type="text" class="form-control" name="telephone" value="<?= $monclient->telephone ?>" required><br>

            <label class="form-label">Email :</label>
            <input type="email" class="form-control" name="email" value="<?= $monclient->email ?>" required><br>
            <div class="text-center">
                <input type="submit" class="btn btn-primary my-2"  name="modifier" style ="background-color:#00ab7d;border:#00ab7d" value="Modifier">
            </div>
        </form>
    </div>
</body>
</html>
