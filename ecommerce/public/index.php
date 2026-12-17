<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page($vue, $donnees = []) {
    $categories = liste_categories();
    Flight::render('partials/header', ['categories' => $categories, 'active' => $donnees['active'] ?? null], 'header');
    Flight::render('partials/footer', ['categories' => $categories], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Hexashop']);
}

Flight::route('/', function () {
    $categories = liste_categories();
    $nouveautes = [];
    foreach ($categories as $cat) {
        $nouveautes[$cat['id']] = derniers_produits($cat['id'], 3);
    }
    page('home', ['titre' => 'Accueil', 'categories' => $categories, 'nouveautes' => $nouveautes]);
});

Flight::route('/produits', function () {
    page('produits', ['titre' => 'Tous les produits', 'produits' => tous_les_produits(), 'active' => null, 'categorie_courante' => null]);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categories = liste_categories();
    $catCourante = null;
    foreach ($categories as $c) {
        if ($c['id'] == $id) { $catCourante = $c; break; }
    }
    if (!$catCourante) { Flight::notFound(); return; }
    page('produits', ['titre' => $catCourante['nom'], 'produits' => produits_par_categorie($id), 'active' => (int) $id, 'categorie_courante' => $catCourante]);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) { Flight::notFound(); return; }
    $autres = produits_similaires($id, $produit['categorie_id'], 3);
    page('fiche', ['titre' => $produit['nom'], 'produit' => $produit, 'autres' => $autres]);
});

Flight::start();
