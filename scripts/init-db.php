#!/usr/bin/env php
<?php
/**
 * Initialize SQLite database with schema
 * Run once on setup: php scripts/init-db.php
 */

// Load config
require_once __DIR__ . '/../src/lib/Config.php';

Config::load();
$dbPath = Config::getOrDie('DB_PATH');

// Check if database already exists
if (file_exists($dbPath)) {
    echo "✗ Base de données existe déjà: $dbPath\n";
    echo "  Pour réinitialiser, supprimez manuellement le fichier.\n";
    exit(1);
}

// Ensure directory exists
$dbDir = dirname($dbPath);
if (!is_dir($dbDir)) {
    if (!mkdir($dbDir, 0755, true)) {
        echo "✗ Impossible de créer le répertoire: $dbDir\n";
        exit(1);
    }
}

// Create database with SQLite
try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Read and execute schema
    $schema = file_get_contents(__DIR__ . '/schema.sql');
    $pdo->exec($schema);

    // Set permissions
    chmod($dbPath, 0660);

    echo "✓ Base de données créée: $dbPath\n";
    echo "✓ Schéma initialisé\n";
    echo "\nProchaine étape:\n";
    echo "  php scripts/create-admin.php\n";
    exit(0);

} catch (PDOException $e) {
    echo "✗ Erreur PDO: " . $e->getMessage() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
