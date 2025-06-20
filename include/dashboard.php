<?php
session_start();

class Dashboard {
    
    private $utilisateur;

    
    function __construct() {
        if (!isset($_SESSION['utilisateur'])) {
            header('Location: connexion.php');
            exit();
        }
        $this->utilisateur = $_SESSION['utilisateur'];
    }
    function afficherBarreNavigation() {
        echo '
        <div class="sidebar">
            <div class="logo-details"></div>
            <ul class="nav-links">
                <li><a href="?page=Ajouter_categorie" class="active"><i class="bx bx-grid-alt"></i><span class="links_name">Ajouter categorie</span></a></li>
                <li><a href="?page=liste_categorie"><i class="bx bx-box"></i><span class="links_name">Liste des categories</span></a></li>
                <li><a href="?page=Ajouter_produit"><i class="bx bx-box"></i><span class="links_name">Ajouter produit</span></a></li>
                <li><a href="?page=liste_produit"><i class="bx bx-box"></i><span class="links_name">Liste des produits</span></a></li>
                <li><a href="?page=nombre_commandes"><i class="bx bx-pie-chart-alt-2"></i><span class="links_name">Analyse</span></a></li>
                <li><a href="?page=gerer_commande"><i class="bx bx-book-alt"></i><span class="links_name">Tout les commandes</span></a></li>
                <li class="log_out"><a href="../deconnexion.php"><i class="bx bx-log-out"></i><span class="links_name">Déconnexion</span></a></li>
            </ul>
        </div>';
    }

    
    function afficherContenu() {
        echo '
        <section class="home-section">
            <nav>
                <div class="sidebar-button">
                    <i class="bx bx-menu sidebarBtn"></i>
                    <span class="dashboard">Dashboard</span>
                </div>
                <div class="search-box">
                    <input type="text" placeholder="Recherche..." />
                    <i class="bx bx-search"></i>
                </div>
                <div class="profile-details">
                    <span class="admin_name">Bonjour ' . $this->utilisateur['nom'] . '</span>
                </div>
            </nav>
    
            <div class="home-content">';
        
        if (isset($_GET['page'])) {
            $page = $_GET['page'];

            //var_dump($page);
            //die();
            $pages_autorisees = ['Ajouter_categorie','liste_categorie','supprimer_categorie','modifier_categorie','Ajouter_produit','liste_produit','supprimer_produit','modifier_produit','nombre_commandes','gerer_commande'];
            if (in_array($page, $pages_autorisees)){
                if ($page == 'supprimer_categorie' && isset($_GET['id'])) {
                    $id = $_GET['id'];
                    include '../supprimer_categorie.php';
                }else if ($page == 'modifier_categorie' && isset($_GET['id'])) {
                    $id = $_GET['id'];
                    include '../modifier_categorie.php';
                }else if ($page == 'supprimer_produit' && isset($_GET['id'])) {
                    $id = $_GET['id'];
                    include '../supprimer_produit.php';
                }
                else {
                    include '../' . $page . '.php';
                }
            } else {
                echo "<h2>Page introuvable</h2>";
            }
        } else {
            echo "<h2>Bienvenue sur le tableau de bord</h2>";
        }

        echo '</div>
        </section>';
    }
    function afficherScriptSidebar() {
        echo '
        <script>
            let sidebar = document.querySelector(".sidebar");
            let sidebarBtn = document.querySelector(".sidebarBtn");
            sidebarBtn.onclick = function () {
                sidebar.classList.toggle("active");
                if (sidebar.classList.contains("active")) {
                    sidebarBtn.classList.replace("bx-menu", "bx-menu-alt-right");
                } else sidebarBtn.classList.replace("bx-menu-alt-right", "bx-menu");
            };
        </script>';
    }
}


$dashboard = new Dashboard();


?>
<!DOCTYPE html>
<html lang="fr" dir="ltr">
  <head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="public/styles.css" />
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  </head>
  <body>
    <?php
    
    $dashboard->afficherBarreNavigation();

    $dashboard->afficherContenu();

    $dashboard->afficherScriptSidebar();
    ?>
  </body>
</html>

