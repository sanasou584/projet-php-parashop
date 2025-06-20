<?php


require_once __DIR__ .'/classe/Categorie.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];  

    
    $categorie = new Categorie();

   
    if ($categorie->supprimerCategorie($id)) {
        
        header('Location: dashboard.php?page=liste_categorie');
        exit();
    } else {
       
        echo "Erreur lors de la suppression de la catégorie.";
    }
} else {
    echo "Aucun ID de catégorie trouvé.";
}
?>
