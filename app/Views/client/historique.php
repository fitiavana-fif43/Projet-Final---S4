<?= $this->extend('layouts/client') ?>
<?= $this->section('contenu') ?>

<div class="card p-4">
    <h4 class="mb-3">🧾 Historique des opérations</h4>

    <?php if (empty($historique)): ?>
        <p class="text-muted">Aucune opération pour le moment.</p>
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
                            <span class="badge bg-<?= $h['type_code'] === 'depot' ? 'success' : ($h['type_code'] === 'retrait' ? 'warning' : 'info') ?>">
                                <?= esc($h['type_libelle']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($h['type_code'] === 'transfert' && (int) $h['compte_destination_id'] === (int) $compteId): ?>
                                <span class="text-success">Reçu</span>
                            <?php elseif ($h['type_code'] === 'transfert'): ?>
                                <span class="text-danger">Envoyé</span>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($h['type_code'] === 'transfert' && ! empty($h['autre_operateur_nom'])): ?>
                                <span class="badge bg-secondary"><?= esc($h['autre_operateur_nom']) ?></span>
                            <?php elseif ($h['type_code'] === 'transfert' && ! empty($h['compte_destination_id'])): ?>
                                <span class="badge bg-primary">Interne</span>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td class="text-end"><?= number_format((float) $h['montant'], 0, ',', ' ') ?> Ar</td>
                        <td class="text-end"><?= number_format((float) $h['frais'], 0, ',', ' ') ?> Ar</td>
                        <td class="text-end"><?= number_format((float) ($h['commission_externe'] ?? 0), 0, ',', ' ') ?> Ar</td>
                        <td class="text-end"><?= number_format((float) $h['solde_apres'], 0, ',', ' ') ?> Ar</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
