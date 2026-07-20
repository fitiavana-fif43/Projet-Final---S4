<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<h3 class="mb-4">Configuration des préfixes</h3>

<div class="row">
    <div class="col-md-5">
        <div class="card p-4 mb-4">
            <h5>Ajouter un préfixe</h5>
            <form method="post" action="/admin/prefixes/ajouter">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Préfixe (3 chiffres)</label>
                    <input type="text" name="prefixe" class="form-control" maxlength="3" pattern="[0-9]{3}" placeholder="033" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Ajouter</button>
            </form>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card p-4">
            <h5>Préfixes configurés</h5>
            <table class="table table-hover align-middle mt-3">
                <thead><tr><th>Préfixe</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($prefixes as $p): ?>
                    <tr>
                        <td class="fw-bold"><?= esc($p['prefixe']) ?></td>
                        <td>
                            <?php if ($p['actif']): ?>
                                <span class="badge bg-success">Actif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="/admin/prefixes/basculer/<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                <?= $p['actif'] ? 'Désactiver' : 'Activer' ?>
                            </a>
                            <a href="/admin/prefixes/supprimer/<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Supprimer ce préfixe ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
