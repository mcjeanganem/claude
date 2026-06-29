#!/usr/bin/env php
<?php
/**
 * Create initial admin user
 * Run: php scripts/create-admin.php
 */

require_once __DIR__ . '/../src/lib/Config.php';
require_once __DIR__ . '/../src/lib/Database.php';

Config::load();

// Prompt for email
echo "=== Créer un compte admin ===\n\n";
echo "Email: ";
$email = trim(fgets(STDIN));

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "✗ Email invalide\n";
    exit(1);
}

// Check if user exists
$db = Database::getInstance();
$existing = $db->fetchOne("SELECT id FROM utilisateurs WHERE email = ?", [$email]);
if ($existing) {
    echo "✗ Utilisateur existe déjà: $email\n";
    exit(1);
}

// Prompt for password
echo "Mot de passe: ";
system('stty -echo');
$password = trim(fgets(STDIN));
system('stty echo');
echo "\n";

if (strlen($password) < 8) {
    echo "✗ Le mot de passe doit faire au moins 8 caractères\n";
    exit(1);
}

// Confirm password
echo "Confirmer: ";
system('stty -echo');
$passwordConfirm = trim(fgets(STDIN));
system('stty echo');
echo "\n";

if ($password !== $passwordConfirm) {
    echo "✗ Les mots de passe ne correspondent pas\n";
    exit(1);
}

// Create user
try {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $db->insert('utilisateurs', [
        'email' => $email,
        'password_hash' => $hash,
        'role' => 'admin',
        'created_at' => date('Y-m-d H:i:s')
    ]);

    echo "✓ Admin créé: $email\n";
    echo "\nVous pouvez maintenant vous connecter à /login.php\n";
    exit(0);

} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
