---
description: Interviewer l'utilisateur sur l'étape en cours du projet CrossFit et écrire le plan dans specs/projet.md
---

Tu travailles sur l'app CrossFit/Hyrox décrite dans `specs/projet.md`. Ce fichier contient déjà une Partie A (référence projet, fixe, ne pas la rouvrir sauf si l'utilisateur le demande explicitement) et une Partie B (plan de l'étape en cours, que tu réécris à chaque `/spec`).

Arguments éventuels : `$ARGUMENTS` (ex: numéro ou nom de l'étape à spécifier). Si absent, déduis l'étape suivante à partir de "Ordre d'implémentation" dans la Partie A et de ce qui est déjà marqué comme fait dans la Partie B / le code existant.

Méthode :
1. Relis la Partie A de `specs/projet.md` en entier pour te resynchroniser sur les décisions fermes — ne les renégocie pas.
2. Identifie l'étape à spécifier.
3. Interviewe l'utilisateur **une question à la fois** (pas de liste de 10 questions d'un coup) jusqu'à avoir une compréhension précise de ce qu'il attend pour cette étape. Ne pose que des questions dont la réponse dépend d'une info que tu n'as pas (comptes existants, préférences de nommage, contraintes externes) — ne redemande jamais une décision déjà tranchée en Partie A.
4. Une fois clair, réécris la **Partie B** de `specs/projet.md` avec :
   - Objectif de l'étape
   - Besoins exacts (liste précise, actionnable)
   - Cas limites concernés par cette étape
   - Définition de "terminé" (critères vérifiables)
5. Ne construis rien. `/spec` ne fait que clarifier et écrire le plan.
6. Termine en affichant un résumé court du plan écrit et en indiquant que `/build` peut être lancé.
