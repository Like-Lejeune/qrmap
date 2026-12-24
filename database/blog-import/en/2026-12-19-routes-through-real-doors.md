---
title: "Routes that go through the real doors"
date: 2026-12-19
excerpt: Several doors per room, a main door to leave by, arrival always at a door: QRMap's route calculation now follows the architecture of your buildings.
author: QRMap team
cover: /images/vitrine/trajet-arrivee-en.jpg
---

A good route doesn't just connect two points: it goes where people can actually walk. With this update, the QRMap engine takes the **doors** of each room into account.

## Several doors per room

A lecture hall, a lobby or a hospital department often has two or three entrances. In the floor plan editor, you can now add as many as you need: one click on the room's wall is enough, and the door snaps onto it.

When a visitor picks that room as their destination, QRMap leads them to **the door that is quickest to reach from where they are**, even if it is a side door, rather than to the middle of the room through a wall.

## A main door to leave by

If the QR code is placed inside a room, a waiting room for example, you can mark one of its doors as the **main door**. The route will always leave through it, even if another one looks shorter on the plan: useful when a door is reserved for staff or closed to the public.

Without a main door, QRMap picks the most convenient exit. And if the main door is blocked on the plan, it automatically tries the others instead of failing.

## You always arrive at a door

When a room has doors, the route always ends at one of them: the visitor stops in front of the door, not in the middle of the room. From the editor, you can still pin the arrival to a specific door, for example the one used by the public. A room with no doors declared is reached at its centre.

## Nothing changes for existing plans

A room with no doors declared keeps working as before. You can add doors gradually, starting with the most requested destinations.
