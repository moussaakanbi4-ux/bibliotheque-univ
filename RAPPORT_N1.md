# Rapport N+1

## Avant optimisation
- 1 requête pour les livres
- 50 requêtes pour les auteurs
- 50 requêtes pour les avis (count)
- 50 requêtes pour les avis (avg)
- 50 requêtes pour les catégories

Total ≈ 201 requêtes SQL pour 50 livres.

## Après optimisation
- 1 requête pour les livres
- 1 requête pour les auteurs
- 1 requête pour les catégories
- 1 requête pour les avis (count)
- 1 requête pour les avis (avg)

Total ≈ 5 requêtes SQL.

## Explication
Les relations auteur, avis et catégories étaient chargées en lazy loading.
L’eager loading (with, withCount, withAvg) permet de charger toutes les données en 4 requêtes.

# Bonus — Relation polymorphique many-to-many

Nous avons ajouté une table taggables permettant d'associer un tag à plusieurs types de modèles.

Démonstration :

$tag = Tag::first();

$tag->livres  // retourne les livres associés
$tag->auteurs // retourne les auteurs associés

Les deux relations fonctionnent grâce à morphedByMany() dans Tag
et morphToMany() dans Livre et Auteur.
