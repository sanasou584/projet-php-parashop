<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../classe/Client.php';

$message = '';

if (isset($_POST['connexion'])) {
    $client = new Client();
    
    if (!empty($_POST['mail']) && !empty($_POST['password'])) {
        if ($client->connecter($_POST['mail'], $_POST['password'])) {
            
            header('Location:index.php');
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
    <link rel="stylesheet" href="./include/public/styleclient.css">
    <style>
        #mycnx{
            background-color: #f4f4f9;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 598px !important;
            max-width: 400px;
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
    </style>
</head>
<body>
    <div class="d-flex justify-content-center align-items-center min-vh-100">
    <div class="container container-xxl py-2" id="mycnx">
        <h4 class="text-center mb-4">Connexion</h4>

        <form action="" method="post">
            <?php if (!empty($message)) echo $message; ?>
            <label class="form-label">Votre Email</label>
            
            <div class="input-group mb-3"style="align-items: center;">
                <span class="input-group-text d-flex justify-content-center align-items-center" style="height: 2.66rem; align-items: center;">
                <i class="fa-solid fa-circle-user" style="font-size: 1rem;color: #606060"></i>
                </span>
                <input type="text" class="form-control" name="mail" placeholder="Email">
            </div>
            <label class="form-label">Votre Password</label>
            <div class="input-group mb-3"style="align-items: center;">
                <span class="input-group-text d-flex justify-content-center align-items-center" style="height: 2.66rem;    align-items: center;">
                <i class="fa-solid fa-lock" style="font-size: 1rem;color: #606060"></i>  
                </span>
                <input type="password" class="form-control" name="password" placeholder="*******">
            </div>
            <div class="d-flex justify-content-center">
                <input type="submit" value="Connexion" class="btn btn-primary my-2" name="connexion">
            </div>
            <a href="index.php?page=inscription">Pas encore inscrit ? Crée un compte</a>
        </form>
    </div>
</div>
</body>
</html>
<?php ob_end_flush(); ?>
