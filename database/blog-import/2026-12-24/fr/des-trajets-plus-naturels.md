---
title: Des trajets plus naturels, au milieu des couloirs
published_at: 2026-12-24 08:00:00
excerpt: QRMap calcule désormais ses trajets en mètres, reste dans le bâtiment, s'écarte des murs et évite les virages inutiles.
cover: /images/vitrine/trajet-virage-fr.jpg
---

Le chemin le plus court n'est pas toujours celui que l'on prendrait. Personne ne longe un mur au centimètre près ni ne change trois fois de direction pour gagner deux pas. Nous avons donc réécrit le calcul des trajets de QRMap pour qu'il se rapproche de la façon dont on marche vraiment.

## Ce qui change pour le visiteur

- **Le trajet reste au milieu des couloirs** au lieu de raser les murs.
- **Moins de virages** : entre deux chemins presque aussi longs, QRMap préfère le plus simple à suivre.
- **On ne sort plus du bâtiment** : quand le contour est dessiné, aucun trajet ne le traverse.
- **Pas de passage impossible** : un espace de moins de 0,9 mètre entre deux murs n'est plus considéré comme un chemin.

## Vous décidez où l'on peut passer

Dans l'éditeur, chaque zone a maintenant un type :

| Type | Effet sur le trajet |
| --- | --- |
| Pièce | On y entre par ses portes, on ne la traverse pas |
| Circulation | Couloir ou hall : le trajet y passe en priorité |
| Traversable | Espace vert, cour, parking : on peut y passer, mais un couloir est préféré |
| Interdit | Travaux, bassin : le trajet le contourne toujours |
| Connecteur | Ascenseur ou escalier entre les étages |

QRMap propose un type d'après le nom de la zone. Un « Espace vert » est proposé comme traversable, par exemple, et vous pouvez changer ce choix en un clic.

## Et les espaces que l'on n'a pas dessinés ?

À l'intérieur du contour, un espace vide compte comme une circulation. Inutile de dessiner chaque morceau de couloir : placez les pièces et leurs portes, le reste suit.

## Vos réglages sont conservés

Les trajets que vous avez ajustés à la main ne bougent pas. Seuls les trajets automatiques utilisent le nouveau calcul. Pour voir un trajet sur téléphone, ouvrez la [démo en ligne](/demo).
