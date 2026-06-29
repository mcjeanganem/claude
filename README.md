# Pilotage Avis Google — Dashboard

Outil interne de pilotage pour un réseau d'établissements (Prison Island France + international). Suivi en temps réel de la note Google et du volume d'avis, sans saisie manuelle.

## Stack

- **Backend**: PHP 7.4+ (natif, sans framework)
- **Database**: SQLite 3
- **Frontend**: Server-side rendering PHP + Chart.js
- **Auth**: Native PHP sessions + password_hash()
- **Data collection**: PHP CLI script (cron 2x/mois)

## Démarrage rapide

### 1. Configuration initiale

```bash
# Copier le fichier de config
cp config/.env.example config/.env

# Éditer avec votre clé API Google Places
nano config/.env
```

### 2. Créer la base de données

```bash
php scripts/init-db.php
```

### 3. Créer le compte admin initial

```bash
php scripts/create-admin.php
```

### 4. Configurer les crons Plesk

**Collecte des données (2x par mois - 1er et 15)**
```
0 6 1,15 * * /usr/bin/php /home/user/claude/scripts/collecte.php
```

**Sauvegarde (hebdomadaire - dimanche 2h)**
```
0 2 * * 0 /usr/bin/php /home/user/claude/scripts/backup.php
```

## Architecture

```
/public              → Dossier web public (Apache/Nginx docroot)
  /css, /js, /images
  index.php          → Point d'entrée
  
/src
  /controllers       → Logique métier par page
  /models            → Couche DB et queries
  /lib               → Utilitaires (auth, DB, helpers)
  
/data
  dashboard.sqlite   → Base de données (générée lors du setup)
  
/scripts
  init-db.php        → Création de la base
  collecte.php       → Collecte API Google Places
  backup.php         → Sauvegarde hebdomadaire
  create-admin.php   → Script création compte admin
  
/config
  .env              → Variables d'environnement (git-ignored)
```

## Sécurité

- ✅ Clé API Google jamais exposée au navigateur
- ✅ SQLite en dehors du dossier public
- ✅ Sessions authentifiées sur tous les endpoints
- ✅ Prepared statements (pas de SQL injection)
- ✅ HTML escaping (pas de XSS)
- ✅ Rate limiting sur login
- ✅ Expiration de session configurable

## Fonctionnalités

### Pages utilisateur
- **Vue d'ensemble** — KPIs réseau + tableau filtrable
- **Évolution** — Graphiques de tendance (note, volume)
- **Classement** — 3 modes de tri (performance, note, vélocité)
- **Alertes** — Notifications de changements significatifs

### Pages admin
- **Établissements** — CRUD complet (ajouter, modifier, désactiver)
- **Utilisateurs** — Gestion des comptes et rôles
- **Paramètres** — Configuration du système

### Scripts
- **Collecte** — Appel API Google Places 2x/mois, sauvegarde en DB
- **Backup** — Copie hebdomadaire de la base de données

## Développement

(À compléter lors du déploiement de la structure)

## Support

Pour des questions sur le setup ou la maintenance, voir les logs:
```bash
tail -f logs/error.log
tail -f logs/api.log
```
