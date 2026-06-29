#!/usr/bin/env php
<?php
/**
 * Database backup script
 * Creates weekly backups of SQLite database
 *
 * Run via cron: 0 2 * * 0 /usr/bin/php /path/to/scripts/backup.php
 * (Runs at 2 AM every Sunday)
 */

require_once __DIR__ . '/../src/lib/Config.php';
require_once __DIR__ . '/../src/lib/Helpers.php';

Config::load();
$dbPath = Config::getOrDie('DB_PATH');
$backupDir = dirname($dbPath) . '/backups';

echo "=== Sauvegarde de la base de données ===\n";
echo "Source: $dbPath\n";
echo "Destination: $backupDir\n\n";

try {
    // Ensure backup directory exists
    if (!is_dir($backupDir)) {
        if (!mkdir($backupDir, 0700, true)) {
            throw new Exception("Impossible de créer le répertoire de sauvegarde");
        }
        echo "✓ Répertoire créé: $backupDir\n";
    }

    // Check database file exists
    if (!file_exists($dbPath)) {
        throw new Exception("Fichier base de données introuvable: $dbPath");
    }

    // Create backup with timestamp
    $timestamp = date('Y-m-d-H-i-s');
    $backupFile = "$backupDir/dashboard.sqlite.backup.$timestamp.bak";

    if (!copy($dbPath, $backupFile)) {
        throw new Exception("Impossible de copier la base de données");
    }

    chmod($backupFile, 0600);
    echo "✓ Sauvegarde créée: $backupFile\n";

    // Get file size
    $size = filesize($backupFile);
    $sizeKb = round($size / 1024, 2);
    echo "  Taille: {$sizeKb} KB\n";

    // Clean old backups (keep only last 30)
    $backups = glob("$backupDir/dashboard.sqlite.backup.*.bak");
    if ($backups === false) {
        $backups = [];
    }

    if (count($backups) > 30) {
        usort($backups, function($a, $b) {
            return filemtime($b) - filemtime($a);
        });

        $oldBackups = array_slice($backups, 30);
        echo "\n✓ Suppression des anciennes sauvegardes (" . count($oldBackups) . "):\n";

        foreach ($oldBackups as $oldFile) {
            if (unlink($oldFile)) {
                echo "  - " . basename($oldFile) . "\n";
            }
        }
    }

    echo "\n✓ Sauvegarde complétée avec succès\n";
    Helpers::log('INFO', "Backup: $backupFile ($sizeKb KB)");

    exit(0);

} catch (Exception $e) {
    echo "\n✗ ERREUR\n";
    echo $e->getMessage() . "\n";

    Helpers::log('ERROR', "Backup échoué: " . $e->getMessage());
    exit(1);
}
