<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<div class="animate-fade-in">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin/operations">Types d'opération</a></li>
            <li class="breadcrumb-item active"><?= esc($type['libelle']) ?></li>
        </ol>
    </nav>

    <div class="section-header">
        <div>
            <h2 class="page-title mb-0">
                <i class="fas fa-sliders-h me-2 text-primary-custom"></i>Barème de frais — <?= esc($type['libelle']) ?>
            </h2>
            <p class="text-muted mb-0">Configurez les tranches de frais pour ce type d'opération</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="dashboard-card">
            <h5 class="mb-3"><i class="fas fa-plus-circle me-2 text-primary-custom"></i>Ajouter une tranche</h5>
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
                <div class="mb-4">
                    <label class="form-label">Valeur des frais</label>
                    <input type="number" step="0.01" name="valeur_frais" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-plus me-2"></i>Ajouter la tranche
                </button>
            </form>
        </div>

        <div class="dashboard-card">
            <h5 class="mb-3"><i class="fas fa-list me-2 text-accent"></i>Tranches configurées</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Min</th>
                            <th>Max</th>
                            <th>Type</th>
                            <th>Valeur</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($baremes as $b): ?>
                        <tr>
                            <td><?= number_format((float) $b['montant_min'], 0, ',', ' ') ?> Ar</td>
                            <td><?= number_format((float) $b['montant_max'], 0, ',', ' ') ?> Ar</td>
                            <td>
                                <span class="badge badge-<?= $b['frais_type'] === 'fixe' ? 'retrait' : 'transfert' ?>">
                                    <?= $b['frais_type'] === 'fixe' ? 'Fixe' : 'Pourcentage' ?>
                                </span>
                            </td>
                            <td class="fw-600"><?= esc($b['valeur_frais']) ?><?= $b['frais_type'] === 'pourcentage' ? ' %' : ' Ar' ?></td>
                            <td class="text-end">
                                <a href="/admin/operations/baremes/supprimer/<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Supprimer cette tranche ?')">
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
