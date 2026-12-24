---
title: "Des itinéraires qui passent par les vraies portes"
date: 2026-12-19
excerpt: Plusieurs portes par pièce, une porte principale pour sortir, une arrivée sur un point précis : le calcul d'itinéraire de QRMap respecte désormais l'architecture de vos bâtiments.
author: Équipe QRMap
cover: /images/vitrine/trajet-arrivee-fr.jpg
---

Un bon itinéraire ne se contente pas de relier deux points : il passe là où l'on peut réellement passer. Avec cette mise à jour, le moteur de QRMap tient compte des **portes** de chaque pièce.

## Plusieurs portes par pièce

Un amphithéâtre, un hall ou un service hospitalier a souvent deux ou trois entrées. Dans l'éditeur de plan, vous pouvez maintenant en placer autant que nécessaire : un clic sur le mur de la pièce suffit, la porte s'y colle automatiquement.

Quand un visiteur choisit cette pièce comme destination, QRMap le conduit à **la porte la plus proche de son trajet**, et non au centre de la pièce à travers un mur.

## Une porte principale pour sortir

Si le QR code est collé à l'intérieur d'une pièce, une salle d'attente par exemple, vous pouvez marquer l'une des portes comme **porte principale**. Le trajet partira toujours par celle-ci, même si une autre semble plus courte sur le plan : utile quand une porte est réservée au personnel ou fermée au public.

Sans porte principale, QRMap choisit la sortie la plus favorable. Et si la porte principale est bloquée sur le plan, il essaie automatiquement les autres plutôt que d'échouer.

## Arriver sur un point précis

L'arrivée peut aussi être un point exact à l'intérieur d'une pièce, un guichet ou un bureau par exemple. Le trajet entre alors par une porte, puis rejoint ce point, sans traverser les murs.

## Rien ne change pour les plans existants

Une pièce sans porte déclarée continue de fonctionner comme avant. Vous pouvez ajouter les portes progressivement, en commençant par les destinations les plus demandées.
