<?php
require_once '../classe/Client.php';

if (isset($_POST['ajouter'])) {
    $client = new Client();
    if ($client->inscrire($_POST['nom'],$_POST['prenom'],$_POST['telephone'],$_POST['mail'], $_POST['password'])) {
        header('Location:index.php?page=connexion');
    } else {
        echo "<div class='alert alert-danger'>Login et mot de passe sont obligatoires.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./include/public/styleclient.css">
    <style>
        .min-vh-100 {
            min-height: 110vh !important;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid var(--input-color);
            border-radius: 5px;
            font-size: 14px;
            background-color: var(--input-color);
    }
    #mycnx2{
    background-color: #f4f4f9;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    width: 598px !important;
    max-width: 400px;}
    </style>    
</head>
<body>
<div class="d-flex justify-content-center align-items-center min-vh-100">
    <div class="container container-xxl py-2" id="mycnx2">
        <h4 class="text-center mb-4">Inscription</h4>
        <form action="" method="post">
            <label class="form-label">Votre nom</label>
            <div class="input-group mb-3"style="align-items: center;">
                <span class="input-group-text d-flex justify-content-center align-items-center" style="height: 2.66rem;    align-items: center;">
                <i class="fa-solid fa-circle-user" style="font-size: 1rem;color: #606060"></i>  
                </span>
                <input type="text" class="form-control" name="nom" placeholder="Nom">
            </div>
            
            <label class="form-label">Votre prenom</label>
            <div class="input-group mb-3"style="align-items: center;">
                <span class="input-group-text d-flex justify-content-center align-items-center" style="height: 2.66rem;    align-items: center;">
                <i class="fa-solid fa-circle-user" style="font-size: 1rem;color: #606060"></i>  
                </span>
                <input type="text" class="form-control" name="prenom" placeholder="Prenom">
            </div>
            <label class="form-label">Telephone</label>
            <div class="input-group mb-3"style="align-items: center;">
                <span class="input-group-text d-flex justify-content-center align-items-center" style="height: 2.66rem;    align-items: center;">
                <i class="fa-solid fa-phone" style="font-size: 1rem;color: #606060"></i>  
                </span>
                <input type="tel" class="form-control" name="telephone" id="tel" pattern="[0-9]{7}" maxlength="7" placeholder="+216000000">
            </div>
            <label class="form-label">Email</label>
            <div class="input-group mb-3"style="align-items: center;">
                <span class="input-group-text d-flex justify-content-center align-items-center" style="height: 2.66rem;    align-items: center;">
                <i class="fa-solid fa-envelope" style="font-size: 1rem;color: #606060"></i>  
                </span>
                <input type="email" class="form-control" name="mail" placeholder="exemple@gmail.com">
            </div>
            <label class="form-label">Password</label>
            <div class="input-group mb-3"style="align-items: center;">
                <span class="input-group-text d-flex justify-content-center align-items-center" style="height: 2.66rem;    align-items: center;">
                <i class="fa-solid fa-lock" style="font-size: 1rem;color: #606060"></i>  
                </span>
                <input type="password" class="form-control" name="password" placeholder="*******" >
            </div>
            <div class="d-flex justify-content-center">
                <input type="submit" value="S'inscrire" class="btn btn-primary my-2" name="ajouter">
            </div>
            <a href="index.php?page=connexion">Déjà inscrit ? Connecte-toi</a>
        </form>
    </div>
</div>    
</body>
</html>
