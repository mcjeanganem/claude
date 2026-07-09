---
description: Comparer ce qui a été construit au plan de specs/projet.md et à la checklist projet, corriger, boucler avec /build
---

Tu travailles sur l'app CrossFit/Hyrox décrite dans `specs/projet.md`.

Méthode :
1. Relis `specs/projet.md` (Partie A pour les contraintes fermes et la checklist obligatoire, Partie B pour le plan de l'étape en cours).
2. Compare point par point ce qui a été réellement construit (lis le code, ne te fie pas au résumé du dernier `/build`) à :
   - chaque besoin de la Partie B
   - chaque point pertinent de la checklist de review obligatoire (Partie A) qui concerne cette étape — teste réellement quand c'est testable (ex : RLS avec deux comptes, aller-retour mm:ss, jeu de données de classement), ne suppose pas qu'un point passe sans l'avoir vérifié
   - le périmètre v1 : signale tout ce qui a été construit hors périmètre
3. Liste chaque manque ou bug trouvé, en nommant précisément le besoin concerné (référence à la Partie B ou à la checklist).
4. S'il y a des manques ou bugs : corrige-les toi-même directement, puis boucle — relance le même processus de review sur le résultat corrigé. Répète jusqu'à ce que tout passe, sans solliciter l'utilisateur, SAUF si une correction dépend d'une décision produit que tu ne peux pas déduire de `specs/projet.md`.
5. Ne t'arrête et ne valide que quand :
   - tous les besoins de la Partie B sont couverts
   - toute la checklist pertinente est verte
   - rien n'est hors périmètre v1
6. À la fin (succès ou blocage nécessitant l'utilisateur), affiche un état clair : ce qui est validé, ce qui reste, et ce qui bloque le cas échéant.
