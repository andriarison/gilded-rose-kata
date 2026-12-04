# Gilded Rose en PHP

Point de départ du [kata d’Emily Bache](https://github.com/emilybache/GildedRose-Refactoring-Kata/tree/main/php). Les [règles en français](../GildedRoseRequirements_fr.md) sont communes aux trois langages.

## Commandes

Il faut PHP 8.0 ou plus et Composer. Depuis ce dossier, installer les dépendances avec `composer install`, puis lancer :

- `composer tests` pour les tests PHPUnit ;
- `composer check-cs` pour le style (PSR-12) ;
- `composer phpstan` pour l’analyse statique ;
- `php fixtures/texttest_fixture.php 10` pour afficher l’inventaire sur 10 jours.

## Organisation du code

- `Item` n’est pas modifiée.
- `GildedRose::updateQuality()` demande à chaque article de terminer sa journée.
- `StockItemFactory` choisit la classe qui correspond au nom de l’article.
- `PerishableItem` est la classe abstraite. Elle fixe les trois phases d’une journée (qualité du jour, `sellIn`, ajustement après péremption) et garde la qualité entre 0 et 50.
- `StandardItem`, `ConjuredItem`, `AgedBrie` et `BackstagePass` ne contiennent que leur propre règle.
- `LegendaryItem` (Sulfuras) ne change jamais.

Pour ajouter un type d’article, créer sa classe et la déclarer dans `StockItemFactory`.

## Tests

- `GildedRoseTest` vérifie une règle par ligne, après une journée.
- `GoldenMasterTest` compare 20 jours d’un grand inventaire avec `tests/resources/golden-master.txt`. Ce fichier est le même que celui de la version Java. Seules les lignes « Conjured » ont changé depuis le code d’origine.
