<?php
require_once __DIR__ .'/classe/Utilisateur.php';
$message = '';
if (isset($_POST['connexion'])) {
    $mail = $_POST['mail'];
    $password = $_POST['password'];

    if (!empty($mail) && !empty($password)) {
        $utilisateur = new Utilisateur();
        if ($utilisateur->connecter($mail, $password)) {
            header('Location: include/dashboard.php');
            exit;
        } else {
            $message = "<div class='alert alert-danger'>Login ou mot de passe incorrect.</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Veuillez remplir tous les champs.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="include/public/style.css">
</head>
<body>
    <div class="container container-xxl py-2">
        <h4 class="text-center mb-4">Connexion</h4>
        <form action="" method="post">
            <?php if (!empty($message)) echo $message; ?>
            <label class="form-label">Votre Email</label>
            
            <div class="input-group mb-3"style="align-items: center;">
                <span class="input-group-text d-flex justify-content-center align-items-center" style="height: 2.66rem;align-items: center;">
                <i class="fa-solid fa-circle-user" style="font-size: 1rem;color: #606060"></i>  
                </span>
                <input type="text" class="form-control" name="mail" placeholder="Email">
            </div>
            <label class="form-label">Votre Password</label>
            <div class="input-group mb-3"style="align-items: center;">
                <span class="input-group-text d-flex justify-content-center align-items-center" style="height: 2.66rem;align-items: center;">
                <i class="fa-solid fa-lock" style="font-size: 1rem;color: #606060"></i>  
                </span>
                <input type="password" class="form-control" name="password" placeholder="*******">
            </div>
            <div class="d-flex justify-content-center">
                <input type="submit" value="Connexion" class="btn btn-primary my-2" name="connexion">
            </div>
            <a href="index.php">Pas encore inscrit ? Crée un compte</a>
        </form>
    </div>
</body>
</html>
