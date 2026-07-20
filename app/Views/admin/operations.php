<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<div class="animate-fade-in">
    <div class="section-header">
        <div>
            <h2 class="page-title mb-0">
                <i class="fas fa-cogs me-2 text-primary-custom"></i>Types d'opération & barèmes de frais
            </h2>
            <p class="text-muted mb-0">Configurez les types d'opérations et leurs barèmes</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="dashboard-card">
            <h5 class="mb-3"><i class="fas fa-plus-circle me-2 text-primary-custom"></i>Ajouter un type d'opération</h5>
            <form method="post" action="/admin/operations/ajouter">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Code (unique, ex: bonus)</label>
                    <input type="text" name="code" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Libellé</label>
                    <input type="text" name="libelle" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-plus me-2"></i>Ajouter
                </button>
            </form>
        </div>

        <div class="dashboard-card">
            <h5 class="mb-3"><i class="fas fa-list me-2 text-accent"></i>Types configurés</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Libellé</th>
                            <th class="text-end">Barème de frais</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($types as $t): ?>
                        <tr>
                            <td><code><?= esc($t['code']) ?></code></td>
                            <td class="fw-600"><?= esc($t['libelle']) ?></td>
                            <td class="text-end">
                                <a href="/admin/operations/baremes/<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-cog me-1"></i>Gérer les tranches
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
