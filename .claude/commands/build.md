---
description: Construire exactement ce qui est écrit dans la Partie B de specs/projet.md
---

Tu travailles sur l'app CrossFit/Hyrox décrite dans `specs/projet.md`.

Méthode :
1. Lis `specs/projet.md` en entier (Partie A pour le contexte et les contraintes fermes, Partie B pour le plan de l'étape en cours).
2. Construis exactement ce qui est écrit dans la Partie B — rien de plus, rien de moins. En cas de doute sur un détail non couvert par le plan, applique les principes de la Partie A (sobriété, minimalisme, pas d'anticipation de besoins futurs) plutôt que d'improviser une fonctionnalité.
3. Respecte tous les principes non négociables de la Partie A qui s'appliquent (TypeScript strict, RLS avant écrans, pas de dépendance exotique, etc.).
4. À la fin, liste précisément :
   - chaque besoin du plan (Partie B) que tu as couvert, avec le fichier/endroit concerné
   - tout ce que tu n'as pas pu terminer et pourquoi
   - toute décision produit que tu as dû prendre faute d'info (à signaler à l'utilisateur, pas à deviner silencieusement si l'impact est significatif)
5. Ne lance pas `/review` toi-même — l'utilisateur ou la loop s'en charge après.
