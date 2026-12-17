<?php
function tous_les_produits() {
    return Flight::db()->query('SELECT * FROM produit ORDER BY id DESC')->fetchAll();
}

function produits_par_categorie($idCategorie) {
    $stmt = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC');
    $stmt->execute([$idCategorie]);
    return $stmt->fetchAll();
}

function derniers_produits($idCategorie, $limite = 3) {
    $stmt = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?');
    $stmt->execute([$idCategorie, $limite]);
    return $stmt->fetchAll();
}

function fiche_produit($id) {
    $stmt = Flight::db()->prepare('SELECT p.*, c.nom AS categorie_nom FROM produit p JOIN categorie c ON p.categorie_id = c.id WHERE p.id = ?');
    $stmt->execute([$id]);
    $res = $stmt->fetch();
    return $res ?: null;
}

function produits_similaires($id, $categorieId, $limite = 3) {
    $stmt = Flight::db()->prepare('SELECT * FROM produit WHERE id != ? ORDER BY (categorie_id = ?) DESC, id DESC LIMIT ?');
    $stmt->execute([$id, $categorieId, $limite]);
    return $stmt->fetchAll();
}