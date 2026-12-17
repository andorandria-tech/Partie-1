<?php $categories = liste_categories(); ?>
<section class="container section">
    <div class="ariane">
        <a href="/">Accueil</a> / <?= $categorie_courante ? htmlspecialchars($categorie_courante['nom']) : 'Tous les produits' ?>
    </div>
    <h1 class="titre-section"><?= $categorie_courante ? htmlspecialchars($categorie_courante['nom']) : 'Tous nos <em>produits</em>' ?></h1>
    <p class="sous-titre"><?= $categorie_courante ? htmlspecialchars($categorie_courante['description']) : 'Découvrez l\'ensemble de notre sélection.' ?></p>

    <div class="onglets">
        <a href="/produits" class="onglet <?= $active === null ? 'actif' : '' ?>">Tout</a>
        <?php foreach ($categories as $cat): ?>
            <a href="/categorie/<?= (int)$cat['id'] ?>" class="onglet <?= $active === (int)$cat['id'] ? 'actif' : '' ?>">
                <?= htmlspecialchars($cat['nom']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($produits)): ?>
        <p style="padding: 40px 0; color: var(--discret); font-size: 18px;">Aucun produit pour le moment.</p>
    <?php else: ?>
        <div class="grille-produits grille-liste">
            <?php foreach ($produits as $prod): ?>
                <a href="/produit/<?= (int)$prod['id'] ?>" class="carte-produit">
                    <img src="/<?= htmlspecialchars($prod['photo']) ?>" alt="<?= htmlspecialchars($prod['nom']) ?>">
                    <div class="carte-produit-info">
                        <h3 class="titre-liste"><?= htmlspecialchars($prod['nom']) ?></h3>
                        <span class="prix">$<?= number_format((float)$prod['prix'], 2, '.', '') ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
