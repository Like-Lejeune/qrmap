---
title: More natural routes, down the middle of the corridor
published_at: 2026-12-24 08:00:00
excerpt: QRMap now calculates routes in metres, stays inside the building, keeps away from walls and avoids needless turns.
cover: /images/vitrine/trajet-virage-en.jpg
---

The shortest path isn't always the one you would take. Nobody hugs a wall or changes direction three times to save two steps. So we rewrote QRMap's route calculation to get closer to how people actually walk.

## What changes for visitors

- **The route stays in the middle of corridors** instead of brushing against walls.
- **Fewer turns**: between two paths of similar length, QRMap prefers the one that is easier to follow.
- **It never leaves the building**: when the outline is drawn, no route crosses it.
- **No impossible gaps**: a space of less than 0.9 metres between two walls no longer counts as a way through.

## You decide where people can walk

In the editor, each area now has a type:

| Type | Effect on the route |
| --- | --- |
| Room | Entered through its doors, never walked through |
| Circulation | Corridor or lobby: the route goes there first |
| Can be crossed | Green space, courtyard, car park: allowed, but a corridor is preferred |
| No access | Works, pond: the route always goes around it |
| Connector | Elevator or stairs between floors |

QRMap suggests a type based on the name of the area. A "Garden" is suggested as "Can be crossed", for example, and you can change that in one click.

## What about spaces you haven't drawn?

Inside the outline, empty space counts as circulation. There's no need to draw every bit of corridor: place the rooms and their doors, and the rest follows.

## Your settings are kept

Routes you adjusted by hand don't move. Only automatic routes use the new calculation. To see a route on a phone, open the [live demo](/en/demo).
