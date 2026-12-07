# Spécification de la Rose dorée (Gilded Rose)

Bonjour et bienvenue dans l'équipe de la Rose dorée.

Comme vous le savez, notre petite taverne située à proximité d'une cité importante est dirigée par l'aubergiste amicale Allison.

Nous achetons et vendons uniquement les meilleurs produits.
Malheureusement, la qualité de nos marchandises se dégrade constamment à l'approche de leur date de péremption.

Un système a été mis en place pour mettre à jour notre inventaire.
Il a été développé par Leeroy, une personne pleine de bon sens qui est partie pour de nouvelles aventures.

Votre mission est d'ajouter une nouvelle fonctionnalité à notre système pour que nous puissions commencer à vendre un nouveau type de produits.

Mais d'abord, laissez-moi vous présenter notre système :

- Tous les éléments ont une valeur `sellIn` qui désigne le nombre de jours restant pour vendre l'article.
- Tous les articles ont une valeur `quality` qui dénote combien l'article est précieux.
- À la fin de chaque journée, notre système diminue ces deux valeurs pour chaque produit.

Plutôt simple, non ?

Attendez, ça devient intéressant :

- Une fois que la date de péremption est passée, la qualité se dégrade deux fois plus rapidement.
- La qualité (`quality`) d'un produit ne peut jamais être négative.
- "Aged Brie" augmente sa qualité (`quality`) plus le temps passe.
- La qualité d'un produit n'est jamais de plus de 50.
- "Sulfuras", étant un objet légendaire, n'a pas de date de péremption et ne perd jamais en qualité (`quality`)
- "Backstage passes", comme le "Aged Brie", augmente sa qualité (`quality`) plus le temps passe (`sellIn`) ; La qualité augmente de 2 quand il reste 10 jours ou moins et de 3 quand il reste 5 jours ou moins, mais la qualité tombe à 0 après le concert.

Nous avons récemment signé un partenariat avec un fournisseur de produit invoqué ("Conjured").
Cela nécessite une mise à jour de notre système :

- les éléments "Conjured" voient leur qualité se dégrader de deux fois plus vite que les objets normaux.

Vous pouvez faire les changements que vous voulez à la méthode `updateQuality` et ajouter autant de code que vous voulez, tant que tout fonctionne correctement.
Cependant, nous devons vous prévenir, vous ne devez en aucun cas modifier la classe `Item` ou ses propriétés car cette classe appartient au gobelin à l'étage qui entrerait dans une rage instantanée et vous tuerait sans délai : il ne croit pas au partage du code.
(Vous pouvez rendre la méthode `updateQuality` statique, ainsi que des propriétés dans la classe `Item` si vous voulez, nous vous couvrirons)

Juste une précision, un produit ne peut jamais voir sa qualité augmenter au-dessus de 50, cependant "Sulfuras" est un objet légendaire et comme tel sa qualité est de 80 et elle ne change jamais.

---

# Architecture et choix de refactoring

## Objectif

Le code initial concentrait toutes les règles métier dans `updateQuality()` avec des conditions imbriquées, des noms d'articles dupliqués et des mutations directes. Le refactoring isole le métier dans un cœur pur et immutable, puis confine les effets de bord dans un seul adaptateur.

## Principe directeur : cœur pur + adaptateur

L'architecture repose sur deux zones :

1. **Cœur métier pur** : un état immutable `ItemState` et des fonctions qui reçoivent cet état et retournent un nouvel état. Aucune entrée n'est modifiée.
2. **Adaptateur de bordure** : `GildedRose.updateQuality()` convertit les `Item` legacy en `ItemState`, appelle le calcul pur, puis réécrit `sellIn` et `quality` sur l'`Item` d'origine. C'est le seul endroit où une mutation existe.

Cette séparation permet de tester les règles sans effet de bord, tout en conservant le comportement attendu par le golden master et les tests d'approbation.

## Structure TypeScript

```text
TypeScript/app/
├── gilded-rose.ts              # Item inchangé + GildedRose (adaptateur)
└── domain/
    ├── item-state.ts           # État immutable (name, sellIn, quality)
    ├── quality.ts              # Bornage 0..50 et helpers +/- qualité
    ├── item-category.ts        # Noms constants + catégorisation
    └── item-updaters.ts        # Une fonction pure par catégorie + stratégies
```

### Rôle des fichiers

- `item-state.ts` : définit `ItemState` en lecture seule.
- `quality.ts` : centralise `MIN_QUALITY`, `MAX_QUALITY`, le bornage et les variations de qualité.
- `item-category.ts` : centralise les noms (`ITEM_NAMES`) et associe un nom à une catégorie. Un nom inconnu retourne `normal`.
- `item-updaters.ts` : contient `updateNormalItem`, `updateAgedBrie`, `updateBackstagePass`, `updateSulfuras`, `updateConjuredItem`, puis une table de stratégies et `updateItem`.
- `gilded-rose.ts` : conserve la classe `Item` intacte et ne contient plus de règle métier.

## Les 6 principes appliqués

| Principe | Application concrète |
|---|---|
| **Nommer** | Constantes `ITEM_NAMES`, `MIN_QUALITY`, `MAX_QUALITY`, fonctions explicites `updateBackstagePass`, `decreaseQuality`, `hasExpired`. |
| **Découper en fonction** | Une fonction pure par catégorie d'article, des helpers dédiés à la qualité et un orchestrateur court. |
| **Maîtriser les effets de bord** | Aucune mutation dans le domaine ; `applyItemState` est le seul point d'écriture sur `Item`. |
| **Préférer l'immuable** | `ItemState` est `readonly` ; chaque updater retourne un nouvel objet via les helpers `withSellIn` / `withQuality`. |
| **Traiter les erreurs** | Fallback article normal pour un nom inconnu, normalisation des nombres non finis, qualité bornée entre 0 et 50, Sulfuras explicitement exempté. |
| **Éviter la duplication** | Helpers de qualité partagés, seuils Backstage regroupés, table de stratégies à la place de conditions répétées. |

## Règles métier

| Article | Avant péremption | Après péremption |
|---|---|---|
| Normal | Qualité -1 | Qualité -2 |
| Aged Brie | Qualité +1 | Qualité +2 |
| Backstage (> 10 jours) | Qualité +1 | Qualité 0 |
| Backstage (10 à 6 jours) | Qualité +2 | Qualité 0 |
| Backstage (5 jours ou moins) | Qualité +3 | Qualité 0 |
| Sulfuras | Inchangé | Inchangé |
| Conjured | Qualité -2 | Qualité -4 |

Règles transverses :

- La qualité ne descend jamais sous 0.
- La qualité ne dépasse jamais 50, sauf Sulfuras qui reste à 80.
- Le `sellIn` de Sulfuras ne change jamais.
- Un article dont le nom est inconnu suit la règle d'un article normal.

## Contrainte sur la classe Item

La classe `Item` et ses propriétés n'ont pas été modifiées. La mutation de ses champs est limitée à l'adaptateur `GildedRose`, après calcul d'un nouvel `ItemState`. Cela respecte la contrainte du gobelin tout en démontrant la maîtrise des effets de bord.

## Tests et vérification

Le runner principal est Vitest. Les configurations Jest et Mocha restent fonctionnelles.

```sh
cd TypeScript
npm install
npm run test:vitest
npm run compile
npx ts-node test/golden-master-text-test.ts 30
```

Autres runners :

```sh
npm run test:jest
npm run test:mocha
```

Le golden master est comparé via un snapshot d'approbation. Après l'ajout de Conjured, le seul écart attendu dans le snapshot concerne les lignes `Conjured Mana Cake` ; toutes les autres lignes restent identiques au comportement d'origine.

## Documentation PHP

La version PHP sera refactorée dans la branche suivante avec la même séparation cœur métier / adaptateur et les mêmes règles. Une section dédiée sera ajoutée à ce README lors de ce travail.


