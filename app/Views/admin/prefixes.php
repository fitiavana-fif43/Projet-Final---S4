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
                <div class="mb-4">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control form-control-lg" placeholder="Orange" required>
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
                            <th>Nom</th>
                            <th>Statut</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($prefixes as $p): ?>
                        <tr>
                            <td class="fw-700"><?= esc($p['prefixe']) ?></td>
                            <td><?= esc($p['nom'] ?? '') ?></td>
                            <td>
                                <span class="badge badge-<?= $p['actif'] ? 'depot' : 'retrait' ?>">
                                    <i class="fas fa-<?= $p['actif'] ? 'check-circle' : 'times-circle' ?> me-1"></i>
                                    <?= $p['actif'] ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modifierModal"
                                        data-id="<?= $p['id'] ?>"
                                        data-prefixe="<?= esc($p['prefixe']) ?>"
                                        data-nom="<?= esc($p['nom'] ?? '') ?>"
                                        data-actif="<?= $p['actif'] ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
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

<!-- Modal de modification (unique, hors de la table) -->
<div class="modal fade" id="modifierModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier le préfixe <span id="modalPrefixe"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="modifierForm" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" id="modalNom" class="form-control form-control-lg" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select name="actif" id="modalActif" class="form-select">
                            <option value="1">Actif</option>
                            <option value="0">Inactif</option>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modifierModal = document.getElementById('modifierModal');
    var form = document.getElementById('modifierForm');

    modifierModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var id = button.getAttribute('data-id');
        var prefixe = button.getAttribute('data-prefixe');
        var nom = button.getAttribute('data-nom');
        var actif = button.getAttribute('data-actif');

        modifierModal.querySelector('#modalPrefixe').textContent = prefixe;
        modifierModal.querySelector('#modalNom').value = nom;
        modifierModal.querySelector('#modalActif').value = actif;
        form.action = '/admin/prefixes/modifier/' + id;
    });
});
</script>

<?= $this->endSection() ?>
