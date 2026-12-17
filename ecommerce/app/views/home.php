<section class="container hero">
    <div>
        <h1>L'élégance du quotidien, <em>sans compromis</em>.</h1>
        <p class="sous-titre">Découvrez nos pièces essentielles conçues pour durer, de la coupe droite aux matières naturelles.</p>
        <a href="/produits" class="bouton">Découvrir la collection</a>
    </div>
    <div>
        <img src="/assets/images/left-banner-image.jpg" alt="Collection Hexashop">
    </div>
</section>

<section class="bande-olive">
    <div class="container bande-olive-grid">
        <?php foreach ($categories as $cat): ?>
            <div>
                <h3><?= htmlspecialchars($cat['nom']) ?></h3>
                <p><?= htmlspecialchars($cat['description']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="container section">
    <h2 class="titre-section">Quatre façons de <em>s'habiller</em></h2>
    <p class="sous-titre">Explorez nos univers par catégorie.</p>
    <div class="grille-categories">
        <?php foreach ($categories as $index => $cat): ?>
            <a href="/categorie/<?= (int)$cat['id'] ?>" class="carte-categorie">
                <img src="/assets/images/<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['nom']) ?>">
                <span class="num">0<?= $index + 1 ?></span>
                <h3><?= htmlspecialchars($cat['nom']) ?></h3>
                <p><?= htmlspecialchars($cat['description']) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php foreach ($categories as $cat): ?>
    <?php $liste = $nouveautes[$cat['id']] ?? []; ?>
    <?php if (!empty($liste)): ?>
        <section class="container section" style="border-top: 1px solid rgba(31,27,22,0.1);">
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 28px;">
                <div>
                    <h2 class="titre-section">Nouveautés <em><?= htmlspecialchars($cat['nom']) ?></em></h2>
                    <p class="sous-titre" style="margin-bottom: 0;"><?= htmlspecialchars($cat['description']) ?></p>
                </div>
                <a href="/categorie/<?= (int)$cat['id'] ?>" class="lien-souligne">Tout voir →</a>
            </div>
            <div class="grille-produits">
                <?php foreach ($liste as $prod): ?>
                    <a href="/produit/<?= (int)$prod['id'] ?>" class="carte-produit">
                        <img src="/<?= htmlspecialchars($prod['photo']) ?>" alt="<?= htmlspecialchars($prod['nom']) ?>">
                        <div class="carte-produit-info">
                            <h3 class="titre-accueil"><?= htmlspecialchars($prod['nom']) ?></h3>
                            <span class="prix">$<?= number_format((float)$prod['prix'], 2, '.', '') ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
<?php endforeach; ?>

<section class="container section">
    <div style="background: var(--olive); color: var(--fond); border-radius: 12px; padding: 48px; display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 36px; align-items: center;">
        <div>
            <h2 class="titre-section" style="color: var(--fond);">Notre savoir-faire <em style="color: #F5EFE6;">Maroquinerie</em></h2>
            <p style="opacity: 0.9; margin-bottom: 24px;">Chaque pièce est façonnée avec soin à partir de cuirs sélectionnés pour leur souplesse et leur patine unique au fil du temps.</p>
            <a href="/produits" class="bouton">Explorer le catalogue</a>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <img src="/assets/images/explore-image-01.jpg" alt="Maroquinerie 1" style="border-radius: 8px; height: 220px; width: 100%; object-fit: cover;">
            <img src="/assets/images/explore-image-02.jpg" alt="Maroquinerie 2" style="border-radius: 8px; height: 220px; width: 100%; object-fit: cover;">
        </div>
    </div>
</section>
