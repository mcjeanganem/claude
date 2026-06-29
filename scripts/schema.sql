-- Schema SQLite pour le dashboard de pilotage avis Google

-- Table des établissements
CREATE TABLE IF NOT EXISTS etablissements (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    ville TEXT NOT NULL,
    zone TEXT NOT NULL CHECK(zone IN ('fr', 'intl')),
    date_ouverture DATE NOT NULL,
    place_id TEXT UNIQUE NOT NULL,
    actif BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des relevés (snapshots historiques)
CREATE TABLE IF NOT EXISTS releves (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    etablissement_id INTEGER NOT NULL,
    date_releve DATE NOT NULL,
    note REAL NOT NULL,
    nb_avis INTEGER NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (etablissement_id) REFERENCES etablissements(id) ON DELETE CASCADE,
    UNIQUE(etablissement_id, date_releve)
);

-- Créer un index sur (etablissement_id, date_releve) pour les requêtes courantes
CREATE INDEX IF NOT EXISTS idx_releves_etab_date ON releves(etablissement_id, date_releve);

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT UNIQUE NOT NULL,
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL CHECK(role IN ('admin', 'viewer')),
    derniere_connexion DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Créer un index sur email pour les connexions
CREATE INDEX IF NOT EXISTS idx_utilisateurs_email ON utilisateurs(email);
