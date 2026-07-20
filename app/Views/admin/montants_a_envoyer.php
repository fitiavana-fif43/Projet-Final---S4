<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<h3 class="mb-4">Montants à envoyer aux autres opérateurs</h3>

<?php if (! empty($erreur)): ?>
    <div class="alert alert-danger"><?= esc($erreur) ?></div>
<?php endif; ?>
<?php if (! empty($succes)): ?>
    <div class="alert alert-success"><?= esc($succes) ?></div>
<?php endif; ?>

<div class="card p-4">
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
                <td class="fw-bold"><?= esc($s['nom']) ?></td>
                <td><?= esc($s['prefixe']) ?></td>
                <td class="text-end"><?= number_format((float) $s['total_envoye'], 0, ',', ' ') ?> Ar</td>
                <td class="text-end"><?= number_format((float) $s['montant_regle'], 0, ',', ' ') ?> Ar</td>
                <td class="text-end fw-bold <?= (float) $s['montant_restant'] > 0 ? 'text-danger' : 'text-success' ?>">
                    <?= number_format((float) $s['montant_restant'], 0, ',', ' ') ?> Ar
                </td>
                <td class="text-end">
                    <?php if ((float) $s['montant_restant'] > 0): ?>
                        <form method="post" action="/admin/montants_a_envoyer/regler/<?= $s['autre_operateur_id'] ?>" style="display: inline;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-success"
                                    onclick="return confirm('Marquer le montant restant comme réglé ?')">
                                Marquer comme réglé
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="badge bg-success">Réglé</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
