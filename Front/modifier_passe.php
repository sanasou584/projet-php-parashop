<?php

require_once '../classe/Client.php';

$Client = new Client();

if (!isset($_SESSION['client'])) {
    header("Location: ./connexion.php");
    exit;
}

$id_client = $_SESSION['client']['id_client'];
$message = "";


if (isset($_POST['changer'])) {
    $ancien = $_POST['ancien'];
    $nouveau = $_POST['nouveau'];
    $confirmation = $_POST['confirmation'];

    if ($nouveau !== $confirmation) {
        $message = "Les nouveaux mots de passe ne correspondent pas.";
        $alertClass = "danger";
    } elseif ($Client->modifierMotDePasse($id_client, $ancien, $nouveau)) {
        $message = "Mot de passe modifié avec succès.";
        $alertClass = "success";
    } else {
        $message = "Ancien mot de passe incorrect.";
        $alertClass = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier mot de passe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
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
</style>    
<body>
<div class="form-container">
    <h2 class="mb-4 text-center">Changer mon mot de passe</h2>

    <?php if (!empty($message)) : ?>
        <div class="alert alert-<?= $alertClass ?>" role="alert">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label>Ancien mot de passe</label>
            <input type="password" name="ancien" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nouveau mot de passe</label>
            <input type="password" name="nouveau" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Confirmer le nouveau mot de passe</label>
            <input type="password" name="confirmation" class="form-control" required>
        </div>
        <div class="text-center">
            <input type="submit" name="changer" class="btn btn-primary" value="Changer le mot de passe" style ="background-color:#00ab7d;border:#00ab7d">
        </div>
    </form>
</div>
</body>
</html>
