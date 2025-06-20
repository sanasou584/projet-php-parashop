<?php
ob_start();
session_start();
require_once '../classe/Produit.php';
$produit = new Produit();
$produits = $produit->getAllProduits();



require_once '../classe/Categorie.php';
$categorie = new Categorie();
$categories = $categorie->getAllCategories();

require_once '../classe/Panier1.php';
if (isset($_SESSION['client']['id_client'])) {
    $id_client = $_SESSION['client']['id_client'];
} else {
    $id_client = null;
}

$panier = new Panier1($id_client);
$nbProduits = $panier->compterProduits();

require_once '../classe/Favorie.php';
$favorie = new Favorie();
$nbrfavorie =  $favorie->compterFavorie($id_client);

$estConnecte = isset($_SESSION['client']);

class Dashboard {
    function afficherBarreNavigation($categories, $nbProduits,$nbrfavorie, $estConnecte) {
        ?>
        <div class="top-bar navbar-nav">
            <span>LIVRAISON GRATUITE À PARTIR DE 99 TND D'ACHATS DANS TOUTE LA TUNISIE !</span>
        </div>

        <?php if ($estConnecte): ?>
        <nav>
            <div class="container">
                <ul class="deuxieme-nav">
                    <li>
                        <a href="index.php">
                            <img src="./include/public/img/logo-parashop-250x100-250x100.png (1).png"/>
                        </a>
                    </li>
                    <li class="myinput">
                        <form>
                            <i class="fa fa-search"></i>
                            <input type="search" id="gsearch" name="gsearch" placeholder="Rechercher un produit">
                        </form>
                    </li>
                    <li>
                        <ul class="navbar-nav d-flex flex-row align-items-center">
                            <li class="hover nav-item mx-2">
                                <a class="nav-link" href="#">
                                    <i class="fa-solid fa-circle-user"></i>
                                    <span class="menu_icone">Compte</span>
                                </a>
                                <ul class="sub-menu">
                                    <li>
                                        <a href="?page=modifieruser">
                                            <i class="fa-solid fa-pencil"></i> Modifier compte
                                        </a>
                                    </li>
                                    <li>
                                        <a href="?page=modifier_passe">
                                        <i class="fa-solid fa-lock-open"></i> Modifier mot de passe
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="hover nav-item mx-2">
                                <a class="nav-link" href="?page=logout">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    <span class="menu_icone">Se déconnecter</span>
                                </a>
                            </li>
                            <li class="hover nav-item mx-2">
                                <a class="nav-link" href="?page=liste_souhait">
                                    <?php if ($nbrfavorie > 0): ?>
                                        <i class="fa-solid fa-heart"></i><span id="favliste"><?= $nbrfavorie?></span>
                                    <?php endif; ?>
                                    <span class="menu_icone">Liste de souhait</span>
                                    
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link mon-panier" href="?page=voir_panier">
                            <i class="fa fa-shopping-cart"></i>
                            <?php if ($nbProduits > 0): ?>
                                <span id="badge"><?= $nbProduits ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <?php else: ?>
        <nav>
            <div class="container">
                <ul class="deuxieme-nav">
                    <li>
                        <a href="index.php">
                            <img src="./include/public/img/logo-parashop-250x100-250x100.png (1).png"/>
                        </a>
                    </li>
                    <li class="myinput">
                        <form>
                            <i class="fa fa-search"></i>
                            <input type="search" id="gsearch" name="gsearch" placeholder="Rechercher un produit">
                        </form>
                    </li>
                    <li>
                        <ul class="navbar-nav d-flex flex-row align-items-center">
                            <li class="hover nav-item mx-2">
                                <a class="nav-link" href="?page=connexion">
                                    <i class="fa-solid fa-circle-user"></i>
                                    <span class="menu_icone">Se connecter</span>
                                </a>
                            </li>
                            <li class="hover nav-item mx-2">
                                <a class="nav-link" href="?page=inscription">
                                    <i class="fa-solid fa-user-lock"></i>
                                    <span class="menu_icone">S'enregistrer</span>
                                </a>
                            </li>
                            <li class="hover nav-item mx-2">
                                <a class="nav-link" href="?page=liste_souhait">
                                    <i class="fa-solid fa-heart"></i>
                                    <span class="menu_icone">Liste de souhait</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link mon-panier" href="?page=voir_panier">
                            <i class="fa fa-shopping-cart"></i>
                            <?php if ($nbProduits > 0): ?>
                                <span id="badge"><?= $nbProduits ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
        <?php endif; ?>

        <ul class="navbar-nav mx-auto" id="mycat">
            <?php foreach ($categories as $cat): ?>
                <li class="nav-item">
                    <a class="nav-link active" href="?page=detailCategorie&id=<?= $cat['id'] ?>">
                        <?= $cat['libelle'] ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php
    }

    function afficherContenu($categories, $categorie) {
        echo '<section class="home-section">
                <div class="home-content">';

        if (isset($_GET['page'])) {
            if ($_GET['page'] == 'detailCategorie' && isset($_GET['id'])) {
                include 'detailCategorie.php';
            } elseif ($_GET['page'] == 'detailProduit' && isset($_GET['id'])) {
                include 'detailProduit.php';
            } elseif ($_GET['page'] == 'ajouter_panier') {
                include 'ajouter_panier.php';
            } elseif ($_GET['page'] == 'connexion') {
                include 'connexion.php';
            } elseif ($_GET['page'] == 'inscription') {
                include 'inscription.php';  
            } elseif ($_GET['page'] == 'voir_panier') {
                include 'voir_panier.php';
            } elseif ($_GET['page'] == 'videpanier') {
                include 'videpanier.php';
            } elseif ($_GET['page'] == 'modifier_panier') {
                include 'modifier_panier.php';
            } elseif ($_GET['page'] == 'valider_commande') {
                include 'valider_commande.php';
            } elseif ($_GET['page'] == 'logout') {
                include 'logout.php';
            } elseif ($_GET['page'] == 'modifieruser') {
                include 'modifieruser.php';
            } elseif ($_GET['page'] == 'modifier_passe') {
                include 'modifier_passe.php';
            }
            elseif ($_GET['page'] == 'liste_souhait') {
                include 'liste_souhait.php';
            }
            elseif ($_GET['page'] == 'supprimerelementliste') {
                include 'supprimerelementliste.php';
            }
            else {
                echo "<h2>Page introuvable</h2>";
                echo "<p>Désolé, la page que vous cherchez n'existe pas.</p>";
            }
        } else {
            include './corpsindex.php';
            //var_dump($produits);die;
            
        }
        echo '</div></section>';
    }
    function afficherFooter(){
        include './footer.php';
    }

}

$dashboard = new Dashboard();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Parashop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="./include/public/styleclient.css">
    <link rel="stylesheet" href="./include/public/styleindex.css">
    <link rel="stylesheet" href="./include/public/footer.css">
    <link rel="stylesheet" href="./include/public/submenu.css">
</head>
<body>
    <?php
        $dashboard->afficherBarreNavigation($categories, $nbProduits,$nbrfavorie, $estConnecte);
        $dashboard->afficherContenu($categories, $categorie);
        $dashboard->afficherFooter();
        
    ?>
</body>
</html>

<?php
ob_end_flush();
?>
