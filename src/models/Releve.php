<?php
/**
 * Releve model - Historical ratings snapshots
 */
class Releve {
    public static function findById($id) {
        $db = Database::getInstance();
        return $db->fetchOne(
            "SELECT * FROM releves WHERE id = ?",
            [$id]
        );
    }

    public static function getByEtablissementId($etablissementId, $limit = null) {
        $db = Database::getInstance();
        $sql = "SELECT * FROM releves WHERE etablissement_id = ? ORDER BY date_releve DESC";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }
        return $db->fetchAll($sql, [$etablissementId]);
    }

    public static function getLatestForEtablissement($etablissementId) {
        $db = Database::getInstance();
        return $db->fetchOne(
            "SELECT * FROM releves WHERE etablissement_id = ? ORDER BY date_releve DESC LIMIT 1",
            [$etablissementId]
        );
    }

    public static function getTrendData($etablissementId, $days = 90) {
        $db = Database::getInstance();
        $startDate = date('Y-m-d', strtotime("-$days days"));

        return $db->fetchAll(
            "SELECT date_releve, note, nb_avis FROM releves
             WHERE etablissement_id = ? AND date_releve >= ?
             ORDER BY date_releve ASC",
            [$etablissementId, $startDate]
        );
    }

    public static function record($etablissementId, $note, $nbAvis) {
        $db = Database::getInstance();

        // Get previous reading
        $previous = self::getLatestForEtablissement($etablissementId);
        $nbAvisNouveau = 0;
        if ($previous) {
            $nbAvisNouveau = max(0, $nbAvis - $previous['nb_avis']);
        }

        $id = $db->insert('releves', [
            'etablissement_id' => $etablissementId,
            'date_releve' => date('Y-m-d'),
            'note' => $note,
            'nb_avis' => $nbAvis,
            'nb_avis_nouveau' => $nbAvisNouveau,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return self::findById($id);
    }

    public static function getNewReviewsLast15Days($etablissementId) {
        $db = Database::getInstance();
        $startDate = date('Y-m-d', strtotime('-15 days'));

        $result = $db->fetchOne(
            "SELECT SUM(nb_avis_nouveau) as total FROM releves
             WHERE etablissement_id = ? AND date_releve >= ?",
            [$etablissementId, $startDate]
        );

        return $result['total'] ?? 0;
    }

    public static function getMonthlyAverage($etablissementId) {
        $db = Database::getInstance();
        $monthsAgo = Helpers::monthsSinceOpening(
            Etablissement::findById($etablissementId)['date_ouverture']
        );

        $result = $db->fetchOne(
            "SELECT COUNT(*) as count, SUM(nb_avis_nouveau) as total FROM releves
             WHERE etablissement_id = ?",
            [$etablissementId]
        );

        if ($result['count'] == 0 || $monthsAgo == 0) {
            return 0;
        }

        return round($result['total'] / $monthsAgo, 1);
    }

    public static function delete($id) {
        $db = Database::getInstance();
        return $db->delete('releves', ['id' => $id]);
    }
}
