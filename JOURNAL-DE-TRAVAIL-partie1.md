# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL-partie1.md`. La partie 2 aura son propre journal.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | DSP6 |
| Date du TD | 17 decembre 2026|
| Dépôt Git (URL) |https://github.com/andorandria-tech/Partie-1.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) |git commit -m "farany" |
| Lien vers le dépôt public ou accès donné à l'enseignant |https://github.com/andorandria-tech/Partie-1 |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | Randriamampiadanirina | Ando Nantenaina| ETU5033| andorandria56@gmail.com|andorandria-tech |
|2|RAVELOJAONA |Narovana Andrandraina Francio | ETU5110 | narovanatwain123@gmail.com | narovanatwain123-design |


> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape de la partie 1 (étapes 0 à 3). Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` |Randriamampiadanirina Ando Nantenaina |Binôme| terminer | git commit -m "[etape-0] identification membres journal"|
| 1 | Table `categorie`, menu, bande, vignettes et footer issus de la base | Randriamampiadanirina Ando Nantenaina| Binôme |terminer |git commit -m"[etape 1] base Sqlite|
| 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil |Ravelojaona  Narovana Andrandraina Francio| IA / Binôme| terminer | git commit -m"faroa"|
| 3 | Fiche produit dynamique (prix, quantité et total), produits similaires |Ravelojaona  Narovana Andrandraina Francio | IA / Binôme| terminer | git commit -m"faroa"|

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| *Exemple* 17/12/2026 | 08:30 | 09:10 | Prénom NOM | 1 | Création de `categorie`, fonction `liste_categories()`, menu et vignettes de l'accueil en boucle | `sql/schema.sql`, `app/models/categorie.php`, `app/views/partials/header.php`, `app/views/home.php` | `a1b2c3d` | OK |
|17/12/2026 | 9h:30 | 10h | Randriamampiadanirina Ando Nantenaina|0 | installation FlightPHP, layout, header, footer, extraction du CSS (style.css), chemins /assets/images| index.php, app/views/layout.php, app/views/partials/header.php, app/views/partials/footer.php, public/assets/css/style.css|[etape-0] identification membres journal | OK |
|17/12/2026 |10h | 10h:30|Randriamampiadanirina Ando Nantenaina |1 |
Table categorie, menu, bande, vignettes et footer issus de la base SQLite
| sql/schema.sql, app/models/categorie.php, app/views/home.php, app/views/partials/header.php, app/views/partials/footer.php| [etape 1] base Sqlite| OK  |
|17/12/2026  | 10h:30| 11h:15 |Ravelojaona Narovana Andrandraina francio | 2| 
Création table produit, page /produits, filtre par catégorie et affichage des nouveautés sur l'accueil
|sql/schema.sql, app/models/produit.php, app/views/produits.php, app/views/home.php, index.php |faroa |OK |
|17/12/2026 |11h:30 |12h:10 |3 |
Fiche produit dynamique (calcul prix, quantité et total) et affichage des produits similaires
| app/models/produit.php, app/views/produit.php, public/assets/js/script.js| faroa|Ok|

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1


- **Date et heure :** 17/12/2026 à 09h45
- **Auteur :** ETU5033
- **Outil et modèle :** Gemini
- **Étape concernée :** Étape 0 et Étape 1 (Architecture MVC et base SQLite)
- **Objectif visé :** Mettre en place l'arborescence demandée, créer le script SQL

**Prompt envoyé :**

```text
Peux-tu me donner la structure exacte des dossiers pour le projet e-commerce FlightPHP, le script SQL pour créer les tables categorie et produit avec les données du TD, et comment corriger une erreur de syntaxe à l'importation dans SQLite ?

```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> L'IA a fourni l'arborescence (`public/`, `app/views/`, `app/models/`, `data/`, `sql/`), le script `schema.sql` contenant les requêtes `CREATE TABLE` et `INSERT INTO` pour les 4 catégories et les 9 produits, ainsi que la commande `sqlite3 data/shop.db < sql/schema.sql` après nettoyage d'un commentaire mal encodé en première ligne.

**Utilisation de la réponse :** `utilisée après modification` 

- **Modifications faites par l'étudiant et raison :** Nous avons copié le dossier `vendor/` depuis le squelette fourni pour éviter de retélécharger FlightPHP via Composer, et copié les 19 images du template dans `public/assets/images/`.
- **Vérification :** Exécution de `sqlite3 ecommerce/data/shop.db < ecommerce/sql/schema.sql` sans erreur et vérification du contenu des tables avec un `SELECT * FROM categorie;`.
- **Fichier(s) et commit concernés :** `ecommerce/sql/schema.sql`, `ecommerce/data/shop.db`, `ecommerce/public/assets/images/*` — commit `[etape-0] arborescence projet et base sqlite`.
- **Explication personnelle :** Le script `schema.sql` supprime d'abord les anciennes tables si elles existent puis recrée `categorie` et `produit` liées par une clé étrangère `categorie_id`. La redirection `<` permet à la commande `sqlite3` d'exécuter tout le fichier SQL d'un coup pour générer le fichier de base de données `shop.db`.
### Prompt n° 2

- **Date et heure :** 17/12/2026 à 10h55
- **Auteur :** ETU5110
- **Outil et modèle :** Gemini
- **Étape concernée :** Étapes 2 et 3 (Vérification des routes, fichier `.htaccess` et finalisation Git)
- **Objectif visé :** Ajouter la réécriture d'URL Apache (`.htaccess`), vérifier la gestion des erreurs 404 sur la fiche produit et fusionner la branche `dev` vers `main`.


**Prompt envoyé :**

```
Que faut-il mettre dans le fichier public/.htaccess pour que FlightPHP fonctionne sous Apache, comment s'assurer que la route /produit/@id renvoie bien une erreur 404 si l'id n'existe pas, et quelles commandes Git utiliser pour fusionner dev vers main proprement ?

```

**Réponse de l'IA (résumé) :**

>  L'IA a donné les 4 directives `RewriteEngine` et `RewriteRule` pour rediriger toutes les requêtes inexistantes vers `index.php`. Elle a confirmé l'appel à `Flight::notFound()` lorsque la fonction `fiche_produit($id)` retourne `null`, ainsi que la séquence `git checkout main`, `git merge dev` et `git push origin main`.

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :** Création du fichier `ecommerce/public/.htaccess` et ajout d'un contrôle d'existence sur la catégorie dans la route `/categorie/@id` en plus de `/produit/@id`.
- **Vérification :** Test dans Firefox des URLs invalides (`/produit/999` et `/categorie/99`) pour vérifier le renvoi d'une page 404, relecture complète des vues PHP (`produits.php` et `fiche.php`) et contrôle de l'historique avec `git shortlog -sne`.
- **Fichier(s) et commit concernés :** `ecommerce/public/.htaccess`, `JOURNAL-DE-TRAVAIL-partie1.md` — commit `[etape-3] ajout htaccess verification routes et journal`.
- **Explication personnelle :** Le fichier `.htaccess` permet à Apache de rediriger toutes les URL propres comme `/produits` ou `/produit/5` vers le contrôleur frontal `public/index.php`. La vérification `if (!$produit) { Flight::notFound(); return; }` stoppe l'exécution et renvoie proprement un code HTTP 404 si un utilisateur tape un identifiant qui n'existe pas dans la base SQLite.


*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | ETU5033 | Étape 0 et Étape 1 | Modifiée | `[etape-0] arborescence projet et base sqlite` |
| 2 | ETU5110 | Étapes 2 et 3 | Modifiée | `[etape-3] ajout htaccess verification routes et journal` |

---

## 5. Difficultés rencontrées

|  Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 17/12/2026 | ETU5033 | Étape 0 | Dossier vide poussé sur GitHub lors de la création du dépôt (`Partie-1`) | Le dépôt Git pointait vers un sous-dossier `Partie-1/` vide au lieu du dossier contenant les fichiers | Déplacement de tous les fichiers du projet dans le dossier racine du dépôt Git avant de faire `git add` et `git push` | IA (Gemini) et GitHub Desktop |
| 17/12/2026 | ETU5110 | Étape 0 | `This folder contains files. Git can only clone to empty folders` et dépôt absent de la liste | L'invitation de collaboration GitHub n'avait pas encore été acceptée et le dossier cible local n'était pas vide | Acceptation de l'invitation sur GitHub.com, rafraîchissement de la liste et clonage dans un nouveau dossier vide | IA (Gemini) et camarade |
| 17/12/2026 | ETU5033 | Étape 1 | `Error: near line 1: near "-": syntax error` lors de l'importation SQL | Un caractère invisible/mal encodé était présent sur la première ligne de commentaire du fichier `schema.sql` | Suppression de la ligne de commentaire en tête de fichier et régénération propre de `data/shop.db` | IA (Gemini) |
| 17/12/2026 | ETU5033 | Étape 0 | `Failed to listen on localhost:8000 (reason: Address already in use)` | Un autre serveur PHP tournait déjà en arrière-plan sur le port `8000` | Lancement du serveur de développement sur un port libre avec la commande `php -S localhost:8001 -t public` | IA (Gemini) |
| 17/12/2026 | ETU5033 | Étape 0 | `PHP Fatal error: Uncaught Error: Failed opening required '.../app/models/categorie.php'` (Erreur 500) | Le fichier `public/index.php` avait été lancé avant la création des modèles `categorie.php` et `produit.php` dans `app/models/` | Création des deux fichiers modèles avec leurs fonctions PDO puis rechargement de la page | Terminal PHP et IA (Gemini) |
| 17/12/2026 | ETU5033 | Étape 0 | `La connexion a échoué — Firefox ne peut établir de connexion avec le serveur à l’adresse localhost:8001` | Le serveur PHP avait été arrêté dans le terminal (`Ctrl + C`) pour exécuter les commandes `git commit` et `git push` | Relance du serveur PHP dans un terminal dédié et ouverture d'un second terminal séparé pour les commandes Git | IA (Gemini) |


---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
   6  andorandria-tech <andorandria56@gmail.com>
   5  narovana twain <narovanatwain123@gmail.com>
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| Randriamampiadanirina Ando Nantenaina (ETU5033)| 6| 50 %|Étapes 0 et 1 : architecture MVC FlightPHP, intégration layout/header/footer/CSS, création de la base SQLite et affichage dynamique des catégories|
| Ravelojaona Narovana Andrandraina Franc(ETU5110)| 5| 50 %| Étapes 2 et 3 : table produit, catalogue /produits, filtre par catégorie, nouveautés de l'accueil, fiche produit dynamique (calcul total) et produits similaires.
|

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | Un chemin relatif comme `assets/images/...` est interprété par rapport à l'URL courante. Sur une route à paramètre comme `/produit/5`, le navigateur chercherait `/produit/assets/images/...` qui n'existe pas, alors que le `/` initial force la recherche depuis la racine `public/`. | Sans le `/` au début, les images cassent dès qu'on navigue dans une sous-route comme `/categorie/1` ou `/produit/3`. Le chemin absolu `/assets/images/...` garantit que le navigateur part toujours de la racine du serveur web. |
| Pourquoi les styles écrits en ligne dans les pages du template ont-ils été regroupés dans `style.css` avec des variables CSS ? | Regrouper les styles dans `style.css` évite de dupliquer le code dans chaque vue PHP et rend le HTML beaucoup plus lisible. Les variables CSS (`--accent`, `--fond`, `--olive`) permettent de modifier la charte graphique à un seul endroit pour tout le site. | Cela permet de séparer la structure HTML de la mise en forme et d'éviter de répéter les mêmes propriétés `style="..."` sur toutes les cartes et boutons. Grâce aux variables dans `:root`, changer une couleur met automatiquement à jour toutes les pages. |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | La requête préparée (`prepare` et `execute`) protège l'application contre les injections SQL en séparant la structure de la requête des données envoyées par l'utilisateur dans l'URL (`@id`). | Concaténer directement `$_GET` ou le paramètre `@id` dans la chaîne SQL permettrait à un utilisateur malveillant de modifier la requête. La requête préparée sécurise les paramètres et gère automatiquement leur typage. |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | La mise en place de la fonction commune `page($vue, $donnees)` et le découpage du layout, car il fallait bien comprendre comment FlightPHP injecte plusieurs sous-vues (`header`, `footer`, `contenu`) dans le squelette principal sans perdre les variables. | La requête SQL des produits similaires (`ORDER BY (categorie_id = ?) DESC`) et la gestion des routes avec paramètres (`@id:[0-9]+`), car il fallait trier en priorité les produits de la même catégorie tout en excluant le produit déjà affiché. |


---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui | Architecture MVC, layout, header/footer séparés, chemins absolus et extraction principale de `style.css` fonctionnels (quelques styles mineurs sont restés en ligne dans `home.php` et `fiche.php`). |
| 1 | oui | Table `categorie` créée avec les 4 catégories (Femmes, Hommes, Enfants, Accessoires) ; menu, bande verte, vignettes en arche (`:nth-child(even)`) et footer générés dynamiquement. |
| 2 | partiel | Routes `/produits` et `/categorie/@id`, onglets actifs, décalage `:nth-child(3n+2)`, message catégorie vide et nouveautés de l'accueil fonctionnels ; la pagination facultative (`LIMIT`/`OFFSET` avec `?page=2`) n'a pas été implémentée. |
| 3 | partiel | Route `/produit/@id`, erreur 404 (`Flight::notFound()`), calcul JS du total avec le prix PHP et tri des produits similaires fonctionnels ; les 2 vignettes supplémentaires de la fiche produit et l'ajout réel au panier restent à faire (prévus en partie 2). |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test (catégories et produits)
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les pages d'accueil, de liste et de fiche sont fidèles à `index.html`, `products.html` et `single-product.html` (couleurs, polices, images)
- [ ] Les chemins des images et des feuilles CSS commencent par `/` et les styles sont dans `public/assets/css/`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées
