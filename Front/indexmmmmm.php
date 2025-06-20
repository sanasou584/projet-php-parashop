            <!--<div class="container">
            <?php
                    $produitsdix = array_slice($produits, 0, 10);
                    foreach ($produitsdix as $prod) {
            
                ?>
                    <div class="prod col-md-9">
                        <div>
                            <span>Visage</span>
                        </div>
                        <div class="d-flex">
                            <div class="me-3 mb-3 w-25">
                                <a class="nav-link active" href="?page=detailProduit&id=<?= $prod['id'] ?>">
                                    <img src="../upload/produit/<?= $prod['images'] ?>" alt="Image du produit" class="img-fluid">
                                </a>
                                <div class="caption">
                                    <a class="nav-link active nom-produit" href="?page=detailProduit&id=<?= $prod['id'] ?>">
                                        <?= $prod['libelle'] ?>
                                    </a>
                                    <div>
                                        <span><?= $prod['prix'] ?> DT</span>
                                        <div>
                                            <a class="nav-link active" href="?page=detailProduit&id=<?= $prod['id'] ?>">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>-->