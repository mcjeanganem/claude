<?php
/**
 * Overview page controller
 */
class OverviewController {
    public function index() {
        // Get all active establishments with latest data
        $etablissements = Etablissement::getAll(true);

        // Build data for KPIs and table
        $kpis = $this->calculateKPIs($etablissements);
        $tableData = $this->buildTableData($etablissements);

        return [
            'page_title' => 'Vue d\'ensemble',
            'page_subtitle' => '19 établissements · France & international',
            'kpis' => $kpis,
            'etablissements' => $tableData,
            'topbar_actions' => '<div class="last-sync">Dernière synchro<br><b>aujourd\'hui, 06:00</b></div>'
        ];
    }

    private function calculateKPIs($etablissements) {
        $db = Database::getInstance();

        // Get latest ratings
        $latestRatings = [];
        $totalAvis = 0;
        $totalNewAvis = 0;

        foreach ($etablissements as $etab) {
            $latest = Releve::getLatestForEtablissement($etab['id']);
            if ($latest) {
                $latestRatings[] = $latest;
                $totalAvis += $latest['nb_avis'];
                $latestRatings[count($latestRatings) - 1]['etablissement'] = $etab;

                // New reviews in last 15 days
                $newAvis = Releve::getNewReviewsLast15Days($etab['id']);
                $totalNewAvis += $newAvis;
            }
        }

        // Calculate average rating
        $avgRating = 0;
        if (!empty($latestRatings)) {
            $avgRating = array_sum(array_column($latestRatings, 'note')) / count($latestRatings);
        }

        // Find establishments in alert
        $alerts = $this->getAlerts($latestRatings);

        return [
            'avg_rating' => round($avgRating, 2),
            'total_avis' => $totalAvis,
            'new_avis_15days' => $totalNewAvis,
            'sites_in_alert' => count($alerts),
            'alert_names' => implode(', ', array_slice(array_column($alerts, 'nom'), 0, 2))
        ];
    }

    private function buildTableData($etablissements) {
        $data = [];

        foreach ($etablissements as $etab) {
            $latest = Releve::getLatestForEtablissement($etab['id']);
            if ($latest) {
                $monthlyAvg = Releve::getMonthlyAverage($etab['id']);
                $newAvis15d = Releve::getNewReviewsLast15Days($etab['id']);

                $data[] = [
                    'id' => $etab['id'],
                    'nom' => $etab['nom'],
                    'ville' => $etab['ville'],
                    'zone' => $etab['zone'],
                    'note' => round($latest['note'], 2),
                    'nb_avis' => $latest['nb_avis'],
                    'new_avis_15d' => $newAvis15d,
                    'monthly_avg' => round($monthlyAvg, 1),
                    'health_score' => Helpers::healthScore($latest['note'], $monthlyAvg),
                    'status_tag' => Helpers::statusTag($latest['note'], $monthlyAvg)
                ];
            }
        }

        // Sort by rating (descending)
        usort($data, fn($a, $b) => $b['note'] - $a['note']);

        return $data;
    }

    private function getAlerts($latestRatings) {
        $alerts = [];

        foreach ($latestRatings as $rating) {
            if ($rating['note'] < 4.4) {
                $alerts[] = [
                    'type' => 'bad',
                    'nom' => $rating['etablissement']['nom'],
                    'description' => 'Note en baisse'
                ];
            }
        }

        return array_slice($alerts, 0, 2); // Top 2 alerts
    }
}
