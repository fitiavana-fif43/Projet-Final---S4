<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<a href="/admin/operations" class="text-decoration-none">&larr; Retour aux types d'opération</a>
<h3 class="my-3">Barème de frais — <?= esc($type['libelle']) ?></h3>

<div class="row">
    <div class="col-md-5">
        <div class="card p-4 mb-4">
            <h5>Ajouter une tranche</h5>
            <form method="post" action="/admin/operations/baremes/<?= $type['id'] ?>/ajouter">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Montant min</label>
                        <input type="number" step="0.01" name="montant_min" class="form-control" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Montant max</label>
                        <input type="number" step="0.01" name="montant_max" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Type de frais</label>
                    <select name="frais_type" class="form-select">
                        <option value="fixe">Fixe (Ar)</option>
                        <option value="pourcentage">Pourcentage (%)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Valeur des frais</label>
                    <input type="number" step="0.01" name="valeur_frais" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Ajouter la tranche</button>
            </form>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card p-4">
            <h5>Tranches configurées</h5>
            <table class="table table-hover align-middle mt-3">
                <thead>
                    <tr><th>Min</th><th>Max</th><th>Type</th><th>Valeur</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($baremes as $b): ?>
                    <tr>
                        <td><?= number_format((float) $b['montant_min'], 0, ',', ' ') ?></td>
                        <td><?= number_format((float) $b['montant_max'], 0, ',', ' ') ?></td>
                        <td><?= $b['frais_type'] === 'fixe' ? 'Fixe' : 'Pourcentage' ?></td>
                        <td><?= esc($b['valeur_frais']) ?><?= $b['frais_type'] === 'pourcentage' ? ' %' : ' Ar' ?></td>
                        <td class="text-end">
                            <a href="/admin/operations/baremes/supprimer/<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Supprimer cette tranche ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
