<div class="annonce">Livraison offerte dès 100 $ d'achat — Collection Atelier Éditorial</div>
<header class="site-header">
    <div class="container nav-bar">
        <a href="/" class="logo">Hexa<em>shop</em></a>
        <nav class="menu">
            <a href="/">Accueil</a>
            <a href="/produits">Produits</a>
            <?php foreach ($categories as $cat): ?>
                <a href="/categorie/<?= (int)$cat['id'] ?>" class="<?= (isset($active) && $active == $cat['id']) ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['nom']) ?>
                </a>
            <?php endforeach; ?>
            <a href="#contact">À propos</a>
            <a href="#contact">Contact</a>
        </nav>
        <a href="/produits" class="bouton bouton-contour" style="padding: 10px 22px;">Panier (0)</a>
    </div>
</header>