<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<h3 class="mb-4">Types d'opération & barèmes de frais</h3>

<div class="row">
    <div class="col-md-5">
        <div class="card p-4 mb-4">
            <h5>Ajouter un type d'opération</h5>
            <form method="post" action="/admin/operations/ajouter">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Code (unique, ex: bonus)</label>
                    <input type="text" name="code" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Libellé</label>
                    <input type="text" name="libelle" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Ajouter</button>
            </form>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card p-4">
            <h5>Types configurés</h5>
            <table class="table table-hover align-middle mt-3">
                <thead><tr><th>Code</th><th>Libellé</th><th class="text-end">Barème de frais</th></tr></thead>
                <tbody>
                <?php foreach ($types as $t): ?>
                    <tr>
                        <td><code><?= esc($t['code']) ?></code></td>
                        <td><?= esc($t['libelle']) ?></td>
                        <td class="text-end">
                            <a href="/admin/operations/baremes/<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary">
                                Gérer les tranches
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
