<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<div class="animate-fade-in">
    <div class="section-header">
        <div>
            <h2 class="page-title mb-0">
                <i class="fas fa-chart-line me-2 text-primary-custom"></i>Situation des gains de l'opérateur
            </h2>
            <p class="text-muted mb-0">Vue d'ensemble des revenus et commissions</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid animate-fade-in-delay-1">
        <div class="stat-card">
            <div class="stat-icon stat-icon-primary">
                <i class="fas fa-coins"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Gain total</div>
                <div class="stat-value"><?= number_format((float) ($gainTotal['gain_total'] ?? 0), 0, ',', ' ') ?> Ar</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-accent">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Opérations</div>
                <div class="stat-value"><?= (int) ($gainTotal['nb_operations'] ?? 0) ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-success">
                <i class="fas fa-chart-pie"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Gain moyen / opération</div>
                <div class="stat-value"><?= (int) ($gainTotal['nb_operations'] ?? 0) > 0 ? number_format((float) ($gainTotal['gain_total'] ?? 0) / (int) ($gainTotal['nb_operations'] ?? 0), 0, ',', ' ') : '0' ?> Ar</div>
            </div>
        </div>
    </div>

    <!-- Gains internes -->
    <div class="table-card">
        <h5 class="mb-3"><i class="fas fa-network-wired me-2 text-primary-custom"></i>Gains opérateur interne</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th class="text-end">Nb opérations</th>
                        <th class="text-end">Montant total traité</th>
                        <th class="text-end">Frais perçus</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (! empty($gainsOperateur)): ?>
                    <?php foreach ($gainsOperateur as $g): ?>
                        <tr>
                            <td class="fw-600"><?= esc($g['libelle']) ?></td>
                            <td class="text-end"><?= (int) $g['nb_operations'] ?></td>
                            <td class="text-end"><?= number_format((float) $g['total_montant'], 0, ',', ' ') ?> Ar</td>
                            <td class="text-end fw-700 text-success"><?= number_format((float) $g['total_frais'], 0, ',', ' ') ?> Ar</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">Aucun gain interne disponible pour le moment.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Gains externes -->
    <div class="table-card mt-4">
        <h5 class="mb-3"><i class="fas fa-globe me-2 text-accent"></i>Gains opérateurs externes (transferts sortants)</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Opérateur</th>
                        <th class="text-end">Nb transferts</th>
                        <th class="text-end">Montant total</th>
                        <th class="text-end">Frais perçus</th>
                        <th class="text-end">Commissions</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (! empty($gainsExterne)): ?>
                    <?php foreach ($gainsExterne as $g): ?>
                        <tr>
                            <td class="fw-600"><?= esc($g['nom']) ?> (<?= esc($g['prefixe']) ?>)</td>
                            <td class="text-end"><?= (int) $g['nb_operations'] ?></td>
                            <td class="text-end"><?= number_format((float) $g['total_montant'], 0, ',', ' ') ?> Ar</td>
                            <td class="text-end"><?= number_format((float) $g['total_frais'], 0, ',', ' ') ?> Ar</td>
                            <td class="text-end"><?= number_format((float) $g['total_commission'], 0, ',', ' ') ?> Ar</td>
                            <td class="text-end fw-700 text-primary-custom">
                                <?= number_format((float) ($g['total_frais'] + $g['total_commission']), 0, ',', ' ') ?> Ar
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Aucun gain externe disponible pour le moment.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
