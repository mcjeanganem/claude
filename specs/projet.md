# Projet — App de box CrossFit / Hyrox

> Document de référence du projet (Partie A, stable) + plan de l'étape en cours (Partie B, réécrite à chaque `/spec`).
> Ce fichier est la source de vérité pour `/build` et `/review`. Ne pas construire quoi que ce soit qui n'y figure pas.

---

## Partie A — Référence projet (fixe, ne pas rouvrir sans décision explicite)

### Contexte

Application mobile pour une box de CrossFit / Hyrox (~500 clients, ~50–100 utilisateurs actifs attendus). Les membres consultent le WOD du jour, saisissent leur score, voient des classements. Cible iOS + Android, version web en plan B.

Porteur du projet non développeur (niveau Webflow : logique produit oui, code non). Construction assistée en solo. Mise en production visée en ~1 mois.

**Priorité absolue : sobriété, stabilité, minimalisme fonctionnel.** L'app doit faire peu de choses, proprement, sans bug. Toute fonctionnalité non essentielle au mois 1 est reportée par défaut. En cas de doute sur une extension de périmètre demandée en cours de route : le rappeler avant d'accepter.

### Stack validée

- Expo (SDK stable) + Expo Router + TypeScript strict
- Supabase, région EU (Paris ou Francfort)
- EAS Build + EAS Submit
- Aucune dépendance exotique. Le moins de dépendances possible.

### Décisions fermes

1. **Publication sous comptes professionnels** (Apple entreprise + Google Play organisation). Demande de numéro D-U-N-S et inscriptions développeur lancées par le porteur de projet, en parallèle, dès le jour 1 (chemin critique, hors périmètre technique de Claude Code).
2. **Plan B web/PWA** : l'export web d'Expo doit rester possible avec le même code. Aucun choix technique ne doit casser la compatibilité web. Si la review Apple bloque au-delà de la semaine 4 → bascule en web pour les membres.
3. **Pas de séparation par sexe en v1** pour les classements. La colonne `sexe` est stockée en base dès maintenant (pour ne pas redemander l'info plus tard) mais n'est utilisée nulle part dans les vues ou l'UI de classement v1. Filtre par sexe = piste v2.
4. **Suppression de compte in-app obligatoire en v1** (exigence Apple 5.1.1(v)).
5. **Suppression de compte = Edge Function Supabase (service role), pas un appel client direct.** `auth.users` ne peut pas être supprimé depuis le client avec la clé anonyme — il faut la clé `service_role`, qui ne doit jamais être exposée dans l'app. La suppression se fait via une Edge Function authentifiée (l'utilisateur appelle la fonction avec son propre JWT ; la fonction vérifie que le JWT correspond bien au compte à supprimer, puis utilise la clé service pour supprimer l'utilisateur).
6. **Suppression de compte = cascade RGPD-propre.** Les scores du membre supprimé sont supprimés en cascade (`ON DELETE CASCADE` sur `scores.user_id` → `profiles.id` → `auth.users.id`). Les classements passés se recalculent automatiquement sans ce membre (les vues sont toujours calculées à la volée, jamais de valeurs figées). Pas de suppression logique / soft delete en v1 : suppression réelle.
7. **Deux deep links à sécuriser et tester de bout en bout, pas un seul** : mot de passe oublié ET confirmation d'inscription par email. Les deux utilisent le même mécanisme Supabase (redirect URL / deep link Expo) et doivent être testés en semaine 1, pas à la fin.

### Principes non négociables (anti-bugs)

1. Libs matures et éprouvées uniquement.
2. TypeScript strict dès le départ.
3. Architecture simple : pas de pattern avancé non indispensable au mois 1.
4. S'appuyer sur les primitives Expo / Supabase (auth, navigation, requêtes) plutôt que réinventer.
5. États de chargement et erreurs gérés sur chaque écran qui touche au réseau.
6. Logique de classement testée avec un jeu de données fixe et des résultats attendus écrits à l'avance.
7. RLS Supabase écrites et testées AVANT les écrans, avec deux comptes de test (`user`, `admin`). Rôle admin vérifié côté base, jamais côté app.
8. Les deux deep links (reset password + confirmation inscription) configurés et testés de bout en bout en semaine 1.
9. RGPD : hébergement EU obligatoire + page de politique de confidentialité en ligne avant soumission stores.

### Fonctionnalités v1

**Espace utilisateur**
- Inscription / connexion / mot de passe oublié (email), avec confirmation d'inscription par email (deep link testé).
- Voir le WOD du jour.
- Saisir son score (modifiable, une seule fois par WOD — une ligne par (user, WOD)).
- Voir le classement du jour et le classement de la semaine.
- Supprimer son compte depuis l'app (cascade réelle, via Edge Function).

**Espace administrateur**
- Ajouter / éditer les WODs par date.
- Gérer les utilisateurs — périmètre strict, rien d'autre :
  - changer le rôle (`user` / `admin`)
  - changer la division (`rx` / `scaled`)
  - supprimer un compte (même mécanisme Edge Function que la suppression par l'utilisateur lui-même)

### Modèle de données

- **profiles** : `id` (FK → `auth.users`, cascade), `prenom`, `role` (`user` / `admin`), `division` (`rx` / `scaled`), `sexe` (stocké, non utilisé pour les classements v1).
- **wods** : `id`, `date` (type `date` pur, pas de timestamp), `nom`, `score_type` (`for_time` / `amrap` / `load`), `description` (pour un AMRAP, le coach y indique le nombre de reps par tour — voir "Piège AMRAP" ci-dessous). Contrainte `UNIQUE` sur `date`.
- **scores** : `id`, `user_id`, `wod_id`, `value` (`numeric`), `division` (`rx` / `scaled`, copiée au moment de la saisie, jamais recalculée après coup), `created_at`. Contrainte `UNIQUE (user_id, wod_id)`.
- Pas de colonne tiebreak en v1.
- `ON DELETE CASCADE` sur toutes les FK vers `auth.users` / `profiles`, pour que la suppression de compte nettoie tout automatiquement.

### Classement — spécification

Une seule méthode, pas d'options. On classe par rang, jamais par valeur brute comparée entre types de WOD.

| `score_type` | `value` stocke | Meilleur = |
|---|---|---|
| `for_time` | temps en secondes (mm:ss = affichage uniquement) | plus bas |
| `amrap` | nombre total de répétitions | plus haut |
| `load` | charge en kg (`numeric`, décimales possibles) | plus haut |

Toute la logique de classement vit dans des vues SQL Postgres. L'app ne fait que lire.

- **Vue `daily_ranks`** : rang par WOD, au sein d'une même division, via `RANK()` (1, 1, 3 en cas d'égalité).
- **Vue `weekly_ranking`** : moyenne des rangs journaliers de la semaine (lundi→dimanche, calculée sur `wods.date`, jamais sur `created_at` — piège UTC/Europe-Paris). Le plus petit gagne. Égalités de moyenne → même rang via `RANK()`, ex æquo assumé (même règle que le classement du jour).
- **Seuil de qualification hebdo = `min(3, nombre de WODs programmés cette semaine-là)`.** Si une semaine ne compte que 2 WODs (jours fériés, etc.), le seuil descend à 2 — jamais de classement vide par défaut de conception. Si la semaine compte 0 WOD, pas de classement hebdo cette semaine-là (rien à afficher, pas une erreur).

**Cas limites (comportements imposés) :**
1. Égalités (jour ou semaine) → même rang via `RANK()`, ex æquo assumé.
2. WOD manqué → non classé sur ce WOD, pas de pénalité artificielle.
3. Pas de score valide / DNF → traité comme non soumis, exclu de ce WOD.
4. Changement de division en cours de semaine → chaque score reste classé dans la division copiée sur sa ligne au moment de la saisie (jamais recalculée rétroactivement).
5. Double saisie → impossible en base (contrainte `UNIQUE (user_id, wod_id)`) ; la saisie existante est modifiable.

**Biais connu et accepté v1** : avec la moyenne des rangs, faire plus de WODs peut mathématiquement dégrader sa moyenne. Le seuil min(3, n) limite l'effet sans le supprimer. Système de points = piste v2.

**Piège AMRAP** : demander le total de reps à l'athlète l'oblige à calculer de tête (tours complets × reps/tour + reps du dernier tour partiel) → source d'erreur de saisie. Simplification assumée en v1 (on stocke bien le total en reps), mais la description du WOD doit systématiquement indiquer le nombre de reps par tour, pour que l'athlète puisse calculer correctement.

### Saisie du score — point de vigilance

La conversion `mm:ss` → secondes est la première source de classements faux et silencieux.
- Un composant de saisie dédié par type (temps / répétitions / charge), validation stricte des formats.
- Test aller-retour systématique : saisie → stockage → affichage doit rendre exactement la valeur d'origine. Cas limites obligatoires : 0:59, 10:00, 59:59, entrées invalides rejetées.

### Hors périmètre v1 (refus par défaut)

Points/gamification/badges. Classement mensuel ou all-time. PR/historique/graphiques. Social (commentaires, likes, photos). Push (v2). Plus d'un WOD par jour. Paiement ou réservation. Mode hors-ligne. Filtre par sexe (v2). Toute fonctionnalité de "gestion des utilisateurs" au-delà de rôle/division/suppression.

### Checklist de review obligatoire (à revalider à chaque `/review`, sur tout ce qui est concerné par l'étape)

- [ ] RLS : un compte `user` de test ne peut PAS modifier le score d'un autre, ni accéder aux fonctions admin (testé réellement).
- [ ] Suppression de compte : passe bien par une Edge Function avec clé service (jamais de clé service dans le client), et supprime en cascade les scores du membre (testé réellement, pas supposé).
- [ ] Classement : jeu de données de test (égalités, WOD manqué, changement de division, les 3 types de score, semaine à 2 WODs) produit exactement les rangs attendus écrits à l'avance.
- [ ] Saisie : aller-retour mm:ss → secondes → mm:ss exact sur les cas limites (0:59, 10:00, 59:59, entrées invalides rejetées).
- [ ] Semaine : un WOD daté dimanche est compté dans la bonne semaine, indépendamment de l'heure de saisie du score.
- [ ] Deep links : reset password ET confirmation d'inscription testés de bout en bout (pas juste le premier).
- [ ] Chaque écran réseau a un état de chargement ET un message d'erreur.
- [ ] TypeScript compile en mode strict sans erreur ni `any` ajouté.
- [ ] "Gérer les utilisateurs" ne dépasse pas rôle / division / suppression.
- [ ] Rien n'a été construit hors du périmètre v1.

### Ordre d'implémentation (jalons)

1. **Jours 1–2** : projet Supabase EU, projet Expo + TS strict + Router, premier build EAS installé sur le téléphone du porteur de projet. Le pipeline tourne avant que l'app fasse quoi que ce soit.
2. **Semaine 1** : schéma complet + policies RLS testées (2 comptes) + auth complète avec les deux deep links (reset + confirmation) testés + écran WOD du jour. Livrable : connexion + WOD visible.
3. **Semaine 2** : composants de saisie par type + vue `daily_ranks` + jeu de test + écran classement du jour + admin WODs. Livrable : un membre saisit un score et se voit classé.
4. **Semaine 3** : vue `weekly_ranking` + écran + gestion utilisateurs (rôle/division/suppression) + suppression de compte in-app (Edge Function) + politique de confidentialité + passe états de chargement/erreurs.
5. **Semaine 4** : test grandeur nature, builds production, fiches stores, compte démo reviewer, soumission. Si blocage : déploiement web/PWA.

---

## Partie B — Plan de l'étape en cours

_(Rien encore — en attente de l'interview `/spec` pour l'étape 1.)_
