<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<div class="animate-fade-in">
    <div class="section-header">
        <div>
            <h2 class="page-title mb-0">
                <i class="fas fa-handshake me-2 text-primary-custom"></i>Gestion des autres opérateurs
            </h2>
            <p class="text-muted mb-0">Configurez les opérateurs externes pour les transferts</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="dashboard-card">
            <h5 class="mb-3"><i class="fas fa-plus-circle me-2 text-primary-custom"></i>Ajouter un opérateur</h5>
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
                <div class="mb-4">
                    <label class="form-label">Commission (%)</label>
                    <input type="number" step="0.1" min="0" max="100" name="commission_pourcentage" class="form-control" placeholder="2.0" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-plus me-2"></i>Ajouter
                </button>
            </form>
        </div>

        <div class="dashboard-card">
            <h5 class="mb-3"><i class="fas fa-list me-2 text-accent"></i>Opérateurs configurés</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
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
                            <td class="fw-600"><?= esc($o['nom']) ?></td>
                            <td><?= esc($o['prefixe']) ?></td>
                            <td class="text-end fw-600"><?= number_format((float) $o['commission_pourcentage'], 1) ?> %</td>
                            <td>
                                <span class="badge badge-<?= $o['actif'] ? 'depot' : 'retrait' ?>">
                                    <i class="fas fa-<?= $o['actif'] ? 'check-circle' : 'times-circle' ?> me-1"></i>
                                    <?= $o['actif'] ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#modifierModal<?= $o['id'] ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="/admin/autres_operateurs/basculer/<?= $o['id'] ?>" class="btn btn-sm btn-outline-secondary me-1">
                                    <i class="fas fa-<?= $o['actif'] ? 'pause' : 'play' ?>"></i>
                                </a>
                                <a href="/admin/autres_operateurs/supprimer/<?= $o['id'] ?>" class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Supprimer cet opérateur ?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($operateurs as $o): ?>
    <div class="modal fade" id="modifierModal<?= $o['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier <?= esc($o['nom']) ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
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
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?= $this->endSection() ?>
