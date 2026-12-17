<section class="container hero-v1">
    <div class="hero-texte">
        <span class="hero-surtitre">BOUTIQUE EN LIGNE · MODE FEMME, HOMME, ENFANT</span>
        <h1>Les détails font <em>toute la différence.</em></h1>
        <p class="sous-titre">Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.</p>
        <div class="hero-actions">
            <a href="/produits" class="bouton">Découvrir la collection</a>
            <a href="#nouveautes" class="lien-souligne">Voir les nouveautés</a>
        </div>
    </div>
    <div class="hero-visuels">
        <img src="/assets/images/left-banner-image.jpg" alt="Collection Hexashop" class="hero-arche">
        <img src="/assets/images/explore-image-01.jpg" alt="Accessoires" class="hero-medaillon-haut">
        <img src="/assets/images/women-03.jpg" alt="Mode femme" class="hero-medaillon-bas">
        <div class="hero-badge">Nouvelle<br>collection</div>
    </div>
</section>

<section class="bande-olive">
    <div class="container bande-olive-grid">
        <?php foreach ($categories as $cat): ?>
            <a href="/categorie/<?= (int)$cat['id'] ?>" class="bande-item">
                <?= htmlspecialchars($cat['nom']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="container section">
    <div class="entete-quatre">
        <h2 class="titre-section">Quatre façons<br>de s'habiller.</h2>
        <p class="sous-titre">Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p>
    </div>
    <div class="grille-categories">
        <?php foreach ($categories as $index => $cat): ?>
            <a href="/categorie/<?= (int)$cat['id'] ?>" class="carte-categorie">
                <img src="/assets/images/<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['nom']) ?>">
                <div class="carte-cat-bas">
                    <h3><?= htmlspecialchars($cat['nom']) ?></h3>
                    <span class="num">0<?= $index + 1 ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section id="nouveautes" class="container section">
    <h2 class="titre-section" style="margin-bottom: 32px;">Les nouveautés</h2>
    
    <?php foreach ($categories as $cat): ?>
        <?php $liste = $nouveautes[$cat['id']] ?? []; ?>
        <?php if (!empty($liste)): ?>
            <div class="ligne-nouveautes">
                <div class="col-nouveautes-info">
                    <h3><?= htmlspecialchars($cat['nom']) ?></h3>
                    <p><?= htmlspecialchars($cat['description']) ?></p>
                    <a href="/categorie/<?= (int)$cat['id'] ?>" class="lien-souligne">Tout voir</a>
                </div>
                <div class="grille-produits">
                    <?php foreach ($liste as $prod): ?>
                        <a href="/produit/<?= (int)$prod['id'] ?>" class="carte-produit">
                            <img src="/<?= htmlspecialchars($prod['photo']) ?>" alt="<?= htmlspecialchars($prod['nom']) ?>">
                            <div class="carte-produit-info">
                                <h4 class="titre-accueil"><?= htmlspecialchars($prod['nom']) ?></h4>
                                <span class="prix">$<?= number_format((float)$prod['prix'], 2, '.', '') ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</section>

<section class="container section">
    <div class="banniere-maroquinerie">
        <div class="maro-texte">
            <span class="maro-surtitre">MAROQUINERIE</span>
            <h2>Sacs en cuir, <em>nouvelle collection.</em></h2>
            <p>Plus de 304 produits, des modèles différents pour chaque occasion, du quotidien à la soirée.</p>
            <a href="/produits" class="bouton-blanc">Découvrir</a>
        </div>
        <div class="maro-images">
            <img src="/assets/images/explore-image-01.jpg" alt="Maroquinerie 1" class="arche-maro-1">
            <img src="/assets/images/explore-image-02.jpg" alt="Maroquinerie 2" class="arche-maro-2">
        </div>
    </div>
</section>

<section class="container section newsletter-bloc">
    <h2>Abonnez-vous et recevez <em>30 %<br>de réduction.</em></h2>
    <p>Une lettre de temps en temps : nouveautés, ventes privées et coulisses de la boutique.</p>
    <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Merci pour votre inscription !');">
        <input type="email" placeholder="votre@email.com" required>
        <button type="submit">Je m'abonne</button>
    </form>
</section>
