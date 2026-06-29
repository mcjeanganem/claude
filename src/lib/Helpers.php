<?php
/**
 * Helper functions for templates and business logic
 */
class Helpers {
    /**
     * Escape HTML to prevent XSS
     */
    public static function escape($str) {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Format date to French locale
     */
    public static function formatDateFR($date) {
        if (!$date) return '';
        $dt = DateTime::createFromFormat('Y-m-d H:i:s', $date);
        if (!$dt) $dt = DateTime::createFromFormat('Y-m-d', $date);
        if (!$dt) return '';

        $months = ['jan', 'fév', 'mar', 'avr', 'mai', 'jun', 'jui', 'aoû', 'sep', 'oct', 'nov', 'déc'];
        $m = (int)$dt->format('m') - 1;
        return $months[$m] . ' ' . $dt->format('Y');
    }

    /**
     * Format number to French locale (space as thousands separator)
     */
    public static function formatNumber($num) {
        return number_format($num, 0, ',', ' ');
    }

    /**
     * Months since opening date
     */
    public static function monthsSinceOpening($openingDate) {
        $opening = new DateTime($openingDate);
        $now = new DateTime('2026-06-29'); // Fixed date for consistency
        $interval = $opening->diff($now);
        $months = $interval->y * 12 + $interval->m;
        return max(1, $months);
    }

    /**
     * Format seniority (ex: "1 an 3 mois")
     */
    public static function formatSeniority($months) {
        $years = intdiv($months, 12);
        $remainder = $months % 12;

        if ($years === 0) return "$months mois";
        if ($remainder === 0) return "$years an" . ($years > 1 ? 's' : '');
        return "$years an" . ($years > 1 ? 's' : '') . " $remainder mois";
    }

    /**
     * Calculate health score (0-100) based on rating and velocity
     */
    public static function healthScore($rating, $monthlyVelocity) {
        $ratingScore = ($rating / 5) * 60;
        $velocityScore = min($monthlyVelocity, 60) / 60 * 40;
        return min(100, round($ratingScore + $velocityScore));
    }

    /**
     * Get health color based on score
     */
    public static function healthColor($score) {
        if ($score >= 75) return 'var(--good)';
        if ($score >= 50) return 'var(--warn)';
        return 'var(--bad)';
    }

    /**
     * Get status tag HTML based on establishment metrics
     */
    public static function statusTag($rating, $monthlyVelocity) {
        if ($rating < 4.4) {
            return '<span class="tag tag-bad">À surveiller</span>';
        }
        if ($monthlyVelocity < 15) {
            return '<span class="tag tag-warn">Vélocité faible</span>';
        }
        return '<span class="tag tag-good">Sain</span>';
    }

    /**
     * Validate email
     */
    public static function isValidEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate date format (Y-m-d)
     */
    public static function isValidDate($date) {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    /**
     * Log message to file
     */
    public static function log($level, $message, $context = []) {
        $timestamp = date('Y-m-d H:i:s');
        $contextStr = $context ? ' | ' . json_encode($context) : '';
        $line = "[$timestamp] [$level] $message$contextStr\n";

        $logFile = __DIR__ . '/../../logs/error.log';
        error_log($line, 3, $logFile);
    }
}
