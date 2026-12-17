<footer class="site-footer" id="contact">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="logo" style="margin-bottom: 12px;">Hexa<em>shop</em></div>
                <p style="font-size: 14px; opacity: 0.8;">Atelier éditorial de prêt-à-porter et accessoires sélectionnés.</p>
            </div>
            <div>
                <h4>Boutique</h4>
                <ul>
                    <?php foreach ($categories as $cat): ?>
                        <li><a href="/categorie/<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <h4>Liens utiles</h4>
                <ul>
                    <li><a href="/">Accueil</a></li>
                    <li><a href="/produits">Tous les produits</a></li>
                    <li><a href="#contact">À propos</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact</h4>
                <ul>
                    <li>16501 Collins Ave, Sunny Isles Beach</li>
                    <li>contact@hexashop.com</li>
                    <li>010-020-0340</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            Copyright © <?= date('Y') ?> Hexashop — Atelier éditorial. Tous droits réservés.
        </div>
    </div>
</footer>
