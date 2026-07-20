<?= $this->extend('layouts/client') ?>
<?= $this->section('contenu') ?>

<div class="animate-fade-in">
    <div class="section-header">
        <div>
            <h2 class="page-title mb-0">
                <i class="fas fa-receipt me-2 text-primary-custom"></i>Historique des opérations
            </h2>
            <p class="text-muted mb-0">Consultez toutes vos transactions récentes</p>
        </div>
    </div>

    <div class="table-card">
        <?php if (empty($historique)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <div class="empty-state-title">Aucune opération pour le moment</div>
                <p class="text-muted">Vos transactions apparaîtront ici une fois effectuées.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Sens</th>
                            <th>Opérateur</th>
                            <th class="text-end">Montant</th>
                            <th class="text-end">Frais</th>
                            <th class="text-end">Commission ext.</th>
                            <th class="text-end">Solde après</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($historique as $h): ?>
                        <tr>
                            <td><?= esc($h['date_transaction']) ?></td>
                            <td>
                                <span class="badge badge-<?= $h['type_code'] === 'depot' ? 'depot' : ($h['type_code'] === 'retrait' ? 'retrait' : 'transfert') ?>">
                                    <?= esc($h['type_libelle']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($h['type_code'] === 'transfert' && (int) $h['compte_destination_id'] === (int) $compteId): ?>
                                    <span class="text-success fw-600"><i class="fas fa-arrow-down me-1"></i>Reçu</span>
                                <?php elseif ($h['type_code'] === 'transfert'): ?>
                                    <span class="text-danger fw-600"><i class="fas fa-arrow-up me-1"></i>Envoyé</span>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($h['type_code'] === 'transfert' && ! empty($h['autre_operateur_nom'])): ?>
                                    <span class="badge bg-light text-dark border"><?= esc($h['autre_operateur_nom']) ?></span>
                                <?php elseif ($h['type_code'] === 'transfert' && ! empty($h['compte_destination_id'])): ?>
                                    <span class="badge bg-light text-dark border">Interne</span>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td class="text-end fw-600"><?= number_format((float) $h['montant'], 0, ',', ' ') ?> Ar</td>
                            <td class="text-end"><?= number_format((float) $h['frais'], 0, ',', ' ') ?> Ar</td>
                            <td class="text-end"><?= number_format((float) ($h['commission_externe'] ?? 0), 0, ',', ' ') ?> Ar</td>
                            <td class="text-end fw-700"><?= number_format((float) $h['solde_apres'], 0, ',', ' ') ?> Ar</td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
