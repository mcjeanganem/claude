<?php
/**
 * Utilisateur model
 */
class Utilisateur {
    public static function findById($id) {
        $db = Database::getInstance();
        return $db->fetchOne(
            "SELECT id, email, role, derniere_connexion, created_at FROM utilisateurs WHERE id = ?",
            [$id]
        );
    }

    public static function findByEmail($email) {
        $db = Database::getInstance();
        return $db->fetchOne(
            "SELECT id, email, role, derniere_connexion, created_at FROM utilisateurs WHERE email = ?",
            [$email]
        );
    }

    public static function getAll() {
        $db = Database::getInstance();
        return $db->fetchAll(
            "SELECT id, email, role, derniere_connexion, created_at FROM utilisateurs ORDER BY created_at DESC"
        );
    }

    public static function create($email, $password, $role = 'viewer') {
        if (!Helpers::isValidEmail($email)) {
            throw new Exception("Email invalide");
        }
        if (strlen($password) < 8) {
            throw new Exception("Mot de passe trop court (min 8 caractères)");
        }
        if (!in_array($role, ['admin', 'viewer'])) {
            throw new Exception("Rôle invalide");
        }

        $existing = self::findByEmail($email);
        if ($existing) {
            throw new Exception("Cet email est déjà utilisé");
        }

        $db = Database::getInstance();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $id = $db->insert('utilisateurs', [
            'email' => $email,
            'password_hash' => $hash,
            'role' => $role,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return self::findById($id);
    }

    public static function updatePassword($id, $newPassword) {
        if (strlen($newPassword) < 8) {
            throw new Exception("Mot de passe trop court");
        }

        $db = Database::getInstance();
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $db->update('utilisateurs', [
            'password_hash' => $hash,
            'updated_at' => date('Y-m-d H:i:s')
        ], ['id' => $id]);

        return true;
    }

    public static function updateRole($id, $role) {
        if (!in_array($role, ['admin', 'viewer'])) {
            throw new Exception("Rôle invalide");
        }

        $db = Database::getInstance();
        $db->update('utilisateurs', [
            'role' => $role,
            'updated_at' => date('Y-m-d H:i:s')
        ], ['id' => $id]);

        return true;
    }

    public static function delete($id) {
        // Prevent deleting the last admin
        $admins = Database::getInstance()->fetchAll(
            "SELECT id FROM utilisateurs WHERE role = 'admin'"
        );
        if (count($admins) <= 1) {
            throw new Exception("Impossible de supprimer le dernier admin");
        }

        $db = Database::getInstance();
        return $db->delete('utilisateurs', ['id' => $id]);
    }
}
