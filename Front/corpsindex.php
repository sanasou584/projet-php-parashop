<img src="./include/public/img/banniere-avene-cleanance-1400x500.jpg.webp" style="width: 100%;">
            <section class="contenaire1">
                <div>
                    <a href="tous les produits -2.html">
                        <img src="./include/public/img/slider-FILORGA-SKIN-UNIFY-620x217.jpg.webp">
                    </a>
                </div>
                <div>
                    <a href="tous les produits.html">
                        <img src="./include/public/img/slider-equipement-medical-620x217.jpg.webp">
                    </a>
                </div>
            </section>

            <div class="container">
                <?php
                $categoriesquatres = array_slice($categories, 0, 4);
                foreach ($categoriesquatres as $cat) {
                    $produits = $categorie->getProduitsByCategorie($cat['id']);
                    $produitsquatre = array_slice($produits, 0, 4);
                    ?>
                    <div class="row mb-4">
                        <div class="categorie-card col-md-3">
                            <img src="../upload/categorie/<?= $cat['image'] ?>" alt="Image de la catégorie" class="img-fluid">
                            <div class="categorie-overlay">
                                <h5><?= $cat['libelle'] ?></h5>
                                <a href="index.php?page=detailCategorie&id=<?= $cat['id'] ?>">Tous les produits</a>
                            </div>
                        </div>

                        <div class="prod col-md-9 "  >
                            <div class="mt-3">
                                <span id="nomcat"><?= $cat['libelle'] ?></span>
                            </div>
                            <div class="d-flex mt-5">
                                <?php if (!empty($produitsquatre)): ?>
                                    <?php foreach ($produitsquatre as $produit): ?>
                                        <div class="me-3 mb-3 w-25">
                                            <a class="nav-link active" href="?page=detailProduit&id=<?= $produit['id'] ?>">
                                                <img src="../upload/produit/<?= $produit['images'] ?>" alt="Image du produit" class="img-fluid">
                                            </a>
                                            <div class="caption">
                                                <a class="nav-link active nom-produit" href="?page=detailProduit&id=<?= $produit['id'] ?>"><?= $produit['libelle'] ?></a>
                                                <div>
                                                    <span><?= $produit['prix'] ?> DT</span>
                                                    <div>
                                                        <a class="nav-link active" href="?page=detailProduit&id=<?= $produit['id'] ?>">
                                                            <i class="fa-solid fa-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p>Aucun produit pour cette catégorie.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
