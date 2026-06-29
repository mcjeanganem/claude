#!/usr/bin/env php
<?php
/**
 * Data collection cron job
 * Fetches ratings from Google Places API and stores in database
 *
 * Run via cron: 0 6 1,15 * * /usr/bin/php /path/to/scripts/collecte.php
 * (Runs at 6 AM on the 1st and 15th of each month)
 */

// Load dependencies
require_once __DIR__ . '/../src/lib/Config.php';
require_once __DIR__ . '/../src/lib/Database.php';
require_once __DIR__ . '/../src/lib/Helpers.php';
require_once __DIR__ . '/../src/models/Etablissement.php';
require_once __DIR__ . '/../src/models/Releve.php';
require_once __DIR__ . '/../src/services/GooglePlacesService.php';

// Initialize
Config::load();
$apiKey = Config::getOrDie('GOOGLE_PLACES_API_KEY');

echo "=== Collecte des avis Google ===\n";
echo "Démarrage: " . date('Y-m-d H:i:s') . "\n\n";

try {
    $googleService = new GooglePlacesService($apiKey);
    $etablissements = Etablissement::getAll(true); // Only active

    if (empty($etablissements)) {
        echo "Aucun établissement actif à traiter.\n";
        exit(0);
    }

    $success = 0;
    $errors = 0;

    foreach ($etablissements as $etab) {
        $placeId = $etab['place_id'];
        $nomEtab = Helpers::escape($etab['nom']);

        // Fetch from Google
        $result = $googleService->fetchPlaceDetails($placeId);

        if ($result['success']) {
            $rating = $result['rating'];
            $nbAvis = $result['nb_avis'];

            // Record in database
            $releve = Releve::record($etab['id'], $rating, $nbAvis);

            echo "✓ $nomEtab\n";
            echo "  Note: $rating | Avis: " . Helpers::formatNumber($nbAvis) . "\n";

            $success++;
        } else {
            echo "✗ $nomEtab\n";
            echo "  Erreur: {$result['error']}\n";
            $errors++;
        }

        // Rate limiting: 1 request per second
        sleep(1);
    }

    echo "\n=== Résumé ===\n";
    echo "Réussi: $success\n";
    echo "Erreurs: $errors\n";
    echo "Fin: " . date('Y-m-d H:i:s') . "\n";

    Helpers::log('INFO', "Collecte complétée: $success réussi, $errors erreur(s)");

    exit($errors > 0 ? 1 : 0);

} catch (Exception $e) {
    echo "\n✗ ERREUR FATALE\n";
    echo $e->getMessage() . "\n";

    Helpers::log('ERROR', "Collecte échouée: " . $e->getMessage());
    exit(1);
}
