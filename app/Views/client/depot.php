<?= $this->extend('layouts/client') ?>
<?= $this->section('contenu') ?>

<div class="row justify-content-center animate-fade-in">
    <div class="col-md-5">
        <div class="form-card">
            <h4><i class="fas fa-arrow-down text-success me-2"></i>Faire un dépôt</h4>
            <?php if (! empty($erreur)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= esc($erreur) ?>
                </div>
            <?php endif; ?>
            <form method="post" action="/client/depot">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Montant (Ar)</label>
                    <input type="number" step="1" min="1" name="montant" class="form-control form-control-lg" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-check me-2"></i>Déposer
                </button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
