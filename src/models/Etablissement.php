<?php
/**
 * Etablissement model
 */
class Etablissement {
    public static function findById($id) {
        $db = Database::getInstance();
        return $db->fetchOne(
            "SELECT id, nom, ville, zone, date_ouverture, place_id, actif, created_at FROM etablissements WHERE id = ?",
            [$id]
        );
    }

    public static function findByPlaceId($placeId) {
        $db = Database::getInstance();
        return $db->fetchOne(
            "SELECT id, nom, ville, zone, date_ouverture, place_id, actif, created_at FROM etablissements WHERE place_id = ?",
            [$placeId]
        );
    }

    public static function getAll($onlyActive = false, $zone = null) {
        $db = Database::getInstance();
        $sql = "SELECT id, nom, ville, zone, date_ouverture, place_id, actif, created_at FROM etablissements";

        $params = [];
        $conditions = [];

        if ($onlyActive) {
            $conditions[] = "actif = 1";
        }

        if ($zone && in_array($zone, ['fr', 'intl'])) {
            $conditions[] = "zone = ?";
            $params[] = $zone;
        }

        if ($conditions) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $sql .= " ORDER BY nom ASC";
        return $db->fetchAll($sql, $params);
    }

    public static function getWithLatestData() {
        $db = Database::getInstance();
        return $db->fetchAll(
            "SELECT e.id, e.nom, e.ville, e.zone, e.date_ouverture, e.place_id, e.actif,
                    MAX(r.note) as note, MAX(r.nb_avis) as nb_avis
             FROM etablissements e
             LEFT JOIN releves r ON e.id = r.etablissement_id
             WHERE e.actif = 1
             GROUP BY e.id
             ORDER BY e.nom ASC"
        );
    }

    public static function create($nom, $ville, $zone, $dateOuverture, $placeId) {
        if (!$nom || !$ville) {
            throw new Exception("Nom et ville sont requis");
        }
        if (!in_array($zone, ['fr', 'intl'])) {
            throw new Exception("Zone invalide");
        }
        if (!Helpers::isValidDate($dateOuverture)) {
            throw new Exception("Date d'ouverture invalide (format: YYYY-MM-DD)");
        }

        $existing = self::findByPlaceId($placeId);
        if ($existing) {
            throw new Exception("Cet établissement existe déjà");
        }

        $db = Database::getInstance();
        $id = $db->insert('etablissements', [
            'nom' => $nom,
            'ville' => $ville,
            'zone' => $zone,
            'date_ouverture' => $dateOuverture,
            'place_id' => $placeId,
            'actif' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return self::findById($id);
    }

    public static function update($id, $data) {
        if (isset($data['zone']) && !in_array($data['zone'], ['fr', 'intl'])) {
            throw new Exception("Zone invalide");
        }
        if (isset($data['date_ouverture']) && !Helpers::isValidDate($data['date_ouverture'])) {
            throw new Exception("Date invalide");
        }

        $data['updated_at'] = date('Y-m-d H:i:s');
        $db = Database::getInstance();
        $db->update('etablissements', $data, ['id' => $id]);

        return self::findById($id);
    }

    public static function deactivate($id) {
        $db = Database::getInstance();
        $db->update('etablissements', ['actif' => 0, 'updated_at' => date('Y-m-d H:i:s')], ['id' => $id]);
        return true;
    }

    public static function activate($id) {
        $db = Database::getInstance();
        $db->update('etablissements', ['actif' => 1, 'updated_at' => date('Y-m-d H:i:s')], ['id' => $id]);
        return true;
    }

    public static function delete($id) {
        $db = Database::getInstance();
        return $db->delete('etablissements', ['id' => $id]);
    }
}
