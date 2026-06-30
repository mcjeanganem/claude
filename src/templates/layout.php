<?php
/**
 * Main layout template
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Helpers::escape($data['page_title'] ?? 'Dashboard'); ?> — Pilotage avis Google</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <!-- Mobile topbar -->
    <div class="mobile-topbar">
        <div class="mobile-topbar-title">Pilotage avis</div>
        <button class="hamburger" id="hamburgerBtn" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>

    <!-- Sidebar overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-head">
            <div class="sidebar-mark">Réseau · 19 sites</div>
            <div class="sidebar-title">Pilotage avis</div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Vue</div>
            <a href="/index.php?page=overview" class="nav-item <?php echo $page === 'overview' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                Vue d'ensemble
            </a>
            <a href="/index.php?page=evolution" class="nav-item <?php echo $page === 'evolution' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 17l5-5 4 4 8-8"/><path d="M14 8h6v6"/></svg>
                Évolution
            </a>
            <a href="/index.php?page=ranking" class="nav-item <?php echo $page === 'ranking' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M8 21V10M16 21V3M2 21h20"/></svg>
                Classement
            </a>
            <a href="/index.php?page=alerts" class="nav-item <?php echo $page === 'alerts' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0zM12 9v4M12 17h.01"/></svg>
                Alertes
                <?php if (isset($data['alerts_count']) && $data['alerts_count'] > 0): ?>
                    <span class="nav-badge"><?php echo $data['alerts_count']; ?></span>
                <?php endif; ?>
            </a>

            <?php if ($currentUser['role'] === 'admin'): ?>
                <div class="nav-section-label">Gestion</div>
                <a href="/index.php?page=establishments" class="nav-item <?php echo $page === 'establishments' ? 'active' : ''; ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 21h18M5 21V7l8-4 8 4v14M9 9h1m4 0h1m-6 4h1m4 0h1m-6 4h1m4 0h1"/></svg>
                    Établissements
                </a>
                <a href="/index.php?page=users" class="nav-item <?php echo $page === 'users' ? 'active' : ''; ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                    Utilisateurs
                </a>
                <a href="/index.php?page=settings" class="nav-item <?php echo $page === 'settings' ? 'active' : ''; ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06A1.65 1.65 0 004.6 15a1.65 1.65 0 00-1.51-1H3a2 2 0 110-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06A1.65 1.65 0 008.91 4.6a1.65 1.65 0 001-1.51V3a2 2 0 114 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
                    Paramètres
                </a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-foot">
            <div class="user-dot"><?php echo strtoupper(substr($currentUser['email'], 0, 2)); ?></div>
            <div class="user-meta">
                <div class="user-name"><?php echo Helpers::escape($currentUser['email']); ?></div>
                <div class="user-role"><?php echo $currentUser['role'] === 'admin' ? 'Admin' : 'Lecture'; ?></div>
            </div>
            <a href="/logout.php" style="margin-left: auto; color: inherit; text-decoration: none; cursor: pointer; opacity: 0.6;">
                <svg style="width: 16px; height: 16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 3l7 7-7 7M21 10H9"/></svg>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="topbar">
            <div>
                <div class="topbar-title"><?php echo Helpers::escape($data['page_title'] ?? 'Dashboard'); ?></div>
                <?php if (isset($data['page_subtitle'])): ?>
                    <div class="topbar-sub"><?php echo Helpers::escape($data['page_subtitle']); ?></div>
                <?php endif; ?>
            </div>
            <?php if (isset($data['topbar_actions'])): ?>
                <div class="topbar-right">
                    <?php echo $data['topbar_actions']; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="page-inner">
            <?php
            // Include the specific page template
            $pageTemplate = __DIR__ . '/pages/' . $page . '.php';
            if (file_exists($pageTemplate)) {
                include $pageTemplate;
            } else {
                echo '<div class="alert alert-error">Page non trouvée</div>';
            }
            ?>
        </div>
    </div>

    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="/assets/js/dashboard.js"></script>
</body>
</html>
