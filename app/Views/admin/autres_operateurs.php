<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<h3 class="mb-4">Gestion des autres opérateurs</h3>

<div class="row">
    <div class="col-md-4">
        <div class="card p-4 mb-4">
            <h5>Ajouter un opérateur</h5>
            <form method="post" action="/admin/autres_operateurs/ajouter">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" placeholder="Orange Money" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Préfixe (3 chiffres)</label>
                    <input type="text" name="prefixe" class="form-control" maxlength="3" pattern="[0-9]{3}" placeholder="032" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Commission (%)</label>
                    <input type="number" step="0.1" min="0" max="100" name="commission_pourcentage" class="form-control" placeholder="2.0" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Ajouter</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card p-4">
            <h5>Opérateurs configurés</h5>
            <table class="table table-hover align-middle mt-3">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Préfixe</th>
                        <th class="text-end">Commission</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($operateurs as $o): ?>
                    <tr>
                        <td class="fw-bold"><?= esc($o['nom']) ?></td>
                        <td><?= esc($o['prefixe']) ?></td>
                        <td class="text-end"><?= number_format((float) $o['commission_pourcentage'], 1) ?> %</td>
                        <td>
                            <?php if ($o['actif']): ?>
                                <span class="badge bg-success">Actif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modifierModal<?= $o['id'] ?>">
                                Modifier
                            </button>
                            <a href="/admin/autres_operateurs/basculer/<?= $o['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                <?= $o['actif'] ? 'Désactiver' : 'Activer' ?>
                            </a>
                            <a href="/admin/autres_operateurs/supprimer/<?= $o['id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Supprimer cet opérateur ?')">Supprimer</a>
                        </td>
                    </tr>

                    <!-- Modal de modification -->
                    <div class="modal fade" id="modifierModal<?= $o['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Modifier <?= esc($o['nom']) ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="post" action="/admin/autres_operateurs/modifier/<?= $o['id'] ?>">
                                    <?= csrf_field() ?>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nom</label>
                                            <input type="text" name="nom" class="form-control" value="<?= esc($o['nom']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Préfixe (3 chiffres)</label>
                                            <input type="text" name="prefixe" class="form-control" maxlength="3" pattern="[0-9]{3}" value="<?= esc($o['prefixe']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Commission (%)</label>
                                            <input type="number" step="0.1" min="0" max="100" name="commission_pourcentage" class="form-control" value="<?= esc($o['commission_pourcentage']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Statut</label>
                                            <select name="actif" class="form-select">
                                                <option value="1" <?= $o['actif'] ? 'selected' : '' ?>>Actif</option>
                                                <option value="0" <?= ! $o['actif'] ? 'selected' : '' ?>>Inactif</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
