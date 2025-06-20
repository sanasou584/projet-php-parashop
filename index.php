<?php
require_once __DIR__ .'/classe/Utilisateur.php';
echo '<pre>'; print_r($_POST); echo '</pre>';


if (isset($_POST['ajouter'])) {
    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['telephone']) && !empty($_POST['mail']) && !empty($_POST['password'])) {
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $telephone = $_POST['telephone'];
        $mail = $_POST['mail'];
        $password = $_POST['password'];

        $utilisateur = new Utilisateur();
        if ($utilisateur->inscrire($nom,$prenom,$telephone,$mail,$password)) {
            header('Location: connexion.php');
            exit;
        } else {
            echo "<div class='alert alert-danger'>Erreur lors de l'inscription.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Tous les champs sont obligatoires.</div>";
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="include/public/style.css">
    <link rel="stylesheet" href="include/public/style.css">

</head>
<body>
    <div class="container container-xxl py-2">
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
            <a href="connexion.php">Déjà inscrit ? Connecte-toi</a>
        </form>
    </div>
</body>
</html>
