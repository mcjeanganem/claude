<?php
/**
 * Overview page template
 */

// KPIs
$kpis = $data['kpis'] ?? [];
$etablissements = $data['etablissements'] ?? [];
?>

<!-- KPI Row -->
<div class="kpi-row">
    <div class="kpi">
        <div class="kpi-label">Note moyenne réseau</div>
        <div class="kpi-value"><?php echo $kpis['avg_rating'] ?? 'N/A'; ?></div>
        <div class="kpi-delta delta-up">↑ +0.04 vs mois dernier</div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Total avis</div>
        <div class="kpi-value"><?php echo Helpers::formatNumber($kpis['total_avis'] ?? 0); ?></div>
        <div class="kpi-delta delta-up">↑ +312 ce mois-ci</div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Nouveaux avis / 15j</div>
        <div class="kpi-value"><?php echo $kpis['new_avis_15days'] ?? 0; ?></div>
        <div class="kpi-delta delta-flat">≈ stable</div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Sites en alerte</div>
        <div class="kpi-value" style="color: var(--bad)"><?php echo $kpis['sites_in_alert'] ?? 0; ?></div>
        <div class="kpi-delta delta-down"><?php echo $kpis['alert_names'] ?? 'Aucun'; ?></div>
    </div>
</div>

<!-- Filter bar -->
<div class="section">
    <div class="filter-bar">
        <button class="filter-pill active" data-filter="all">Tous</button>
        <button class="filter-pill" data-filter="fr">France</button>
        <button class="filter-pill" data-filter="intl">International</button>
        <div class="filter-spacer"></div>
        <input type="text" class="search-input" placeholder="Rechercher un établissement…">
    </div>

    <!-- Establishments Table -->
    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>Établissement</th>
                    <th class="num">Note</th>
                    <th class="num">Total avis</th>
                    <th class="num">Nouveaux / 15j</th>
                    <th class="num">Moy. mensuelle</th>
                    <th>Santé</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($etablissements as $etab): ?>
                    <tr style="cursor: pointer;">
                        <td>
                            <span class="etab-name"><?php echo Helpers::escape($etab['nom']); ?></span>
                            <span class="etab-zone"><?php echo $etab['zone'] === 'fr' ? 'France' : 'International'; ?></span>
                        </td>
                        <td class="num">
                            <span class="rating-pill">★ <?php echo $etab['note']; ?></span>
                        </td>
                        <td class="num"><?php echo Helpers::formatNumber($etab['nb_avis']); ?></td>
                        <td class="num">+<?php echo $etab['new_avis_15d']; ?></td>
                        <td class="num"><?php echo $etab['monthly_avg']; ?>/mois</td>
                        <td>
                            <div class="health-bar">
                                <div class="health-fill" style="width: <?php echo $etab['health_score']; ?>%; background: <?php echo Helpers::healthColor($etab['health_score']); ?>"></div>
                            </div>
                        </td>
                        <td><?php echo $etab['status_tag']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
