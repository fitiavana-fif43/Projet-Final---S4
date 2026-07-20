<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<div class="animate-fade-in">
    <div class="section-header">
        <div>
            <h2 class="page-title mb-0">
                <i class="fas fa-phone-alt me-2 text-primary-custom"></i>Configuration des préfixes
            </h2>
            <p class="text-muted mb-0">Gérez les préfixes des numéros de téléphone</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="dashboard-card">
            <h5 class="mb-3"><i class="fas fa-plus-circle me-2 text-primary-custom"></i>Ajouter un préfixe</h5>
            <form method="post" action="/admin/prefixes/ajouter">
                <?= csrf_field() ?>
                <div class="mb-4">
                    <label class="form-label">Préfixe (3 chiffres)</label>
                    <input type="text" name="prefixe" class="form-control form-control-lg" maxlength="3" pattern="[0-9]{3}" placeholder="033" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-plus me-2"></i>Ajouter
                </button>
            </form>
        </div>

        <div class="dashboard-card">
            <h5 class="mb-3"><i class="fas fa-list me-2 text-accent"></i>Préfixes configurés</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Préfixe</th>
                            <th>Statut</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($prefixes as $p): ?>
                        <tr>
                            <td class="fw-700"><?= esc($p['prefixe']) ?></td>
                            <td>
                                <span class="badge badge-<?= $p['actif'] ? 'depot' : 'retrait' ?>">
                                    <i class="fas fa-<?= $p['actif'] ? 'check-circle' : 'times-circle' ?> me-1"></i>
                                    <?= $p['actif'] ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="/admin/prefixes/basculer/<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary me-1">
                                    <i class="fas fa-<?= $p['actif'] ? 'pause' : 'play' ?>"></i>
                                </a>
                                <a href="/admin/prefixes/supprimer/<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Supprimer ce préfixe ?')">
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

<?= $this->endSection() ?>
