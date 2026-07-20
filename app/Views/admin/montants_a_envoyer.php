<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<div class="animate-fade-in">
    <div class="section-header">
        <div>
            <h2 class="page-title mb-0">
                <i class="fas fa-money-bill-wave me-2 text-primary-custom"></i>Montants à envoyer aux autres opérateurs
            </h2>
            <p class="text-muted mb-0">Suivi des règlements avec les opérateurs externes</p>
        </div>
    </div>

    <?php if (! empty($erreur)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <?= esc($erreur) ?>
        </div>
    <?php endif; ?>
    <?php if (! empty($succes)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?= esc($succes) ?>
        </div>
    <?php endif; ?>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Opérateur</th>
                        <th>Préfixe</th>
                        <th class="text-end">Total envoyé</th>
                        <th class="text-end">Montant réglé</th>
                        <th class="text-end">Montant restant</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($settlements as $s): ?>
                    <tr>
                        <td class="fw-600"><?= esc($s['nom']) ?></td>
                        <td><?= esc($s['prefixe']) ?></td>
                        <td class="text-end"><?= number_format((float) $s['total_envoye'], 0, ',', ' ') ?> Ar</td>
                        <td class="text-end text-success fw-600"><?= number_format((float) $s['montant_regle'], 0, ',', ' ') ?> Ar</td>
                        <td class="text-end fw-700 <?= (float) $s['montant_restant'] > 0 ? 'text-danger' : 'text-success' ?>">
                            <?= number_format((float) $s['montant_restant'], 0, ',', ' ') ?> Ar
                        </td>
                        <td class="text-end">
                            <?php if ((float) $s['montant_restant'] > 0): ?>
                                <form method="post" action="/admin/montants_a_envoyer/regler/<?= $s['autre_operateur_id'] ?>" style="display: inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-success"
                                            onclick="return confirm('Marquer le montant restant comme réglé ?')">
                                        <i class="fas fa-check me-1"></i>Marquer comme réglé
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="badge badge-depot"><i class="fas fa-check me-1"></i>Réglé</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
