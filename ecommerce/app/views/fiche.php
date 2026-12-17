<section class="container section">
    <div class="ariane">
        <a href="/">Accueil</a> / <a href="/produits">Produits</a> / <?= htmlspecialchars($produit['nom']) ?>
    </div>

    <div class="fiche-grid">
        <div>
            <img src="/<?= htmlspecialchars($produit['photo']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>" class="fiche-img">
        </div>
        <div>
            <a href="/categorie/<?= (int)$produit['categorie_id'] ?>" class="fiche-cat"><?= htmlspecialchars($produit['categorie_nom']) ?></a>
            <h1 class="fiche-titre"><?= htmlspecialchars($produit['nom']) ?></h1>
            <div class="fiche-prix">$<?= number_format((float)$produit['prix'], 2, '.', '') ?></div>
            <p style="color: var(--texte-2); line-height: 1.7; margin-bottom: 28px;"><?= nl2br(htmlspecialchars($produit['description'])) ?></p>

            <div class="qte-box">
                <span>Quantité :</span>
                <button type="button" class="qte-btn" onclick="changerQte(-1)">−</button>
                <strong id="qte-val">1</strong>
                <button type="button" class="qte-btn" onclick="changerQte(1)">+</button>
            </div>

            <div style="font-size: 20px; font-weight: 700; margin-bottom: 24px;">
                Total : $<span id="total-val"><?= number_format((float)$produit['prix'], 2, '.', '') ?></span>
            </div>

            <button type="button" class="bouton">Ajouter au panier</button>
        </div>
    </div>
</section>

<section class="container section" style="border-top: 1px solid rgba(31,27,22,0.1);">
    <h2 class="titre-section" style="margin-bottom: 28px;">Vous aimerez <em>aussi</em></h2>
    <div class="grille-produits">
        <?php foreach ($autres as $prod): ?>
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

<script>
var q = 1, price = <?= (float)$produit['prix'] ?>;
function changerQte(delta) {
    q = Math.max(1, q + delta);
    document.getElementById('qte-val').textContent = q;
    document.getElementById('total-val').textContent = (q * price).toFixed(2);
}
</script>