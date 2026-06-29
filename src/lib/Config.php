<?php
/**
 * Configuration management
 * Loads environment variables and provides config access
 */
class Config {
    private static $config = [];
    private static $loaded = false;

    public static function load() {
        if (self::$loaded) return;

        // Load .env file
        $envFile = __DIR__ . '/../../config/.env';
        if (!file_exists($envFile)) {
            die("Erreur: fichier config/.env manquant. Copier config/.env.example et configurer.\n");
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos($line, '#') === 0) continue;
            if (strpos($line, '=') === false) continue;

            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            self::$config[$key] = $value;
        }

        self::$loaded = true;
    }

    public static function get($key, $default = null) {
        self::load();
        return self::$config[$key] ?? $default;
    }

    public static function getOrDie($key) {
        $value = self::get($key);
        if ($value === null) {
            die("Erreur de configuration: $key non défini\n");
        }
        return $value;
    }
}
