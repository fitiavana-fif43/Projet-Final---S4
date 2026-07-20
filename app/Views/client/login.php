<?= $this->extend('layouts/client') ?>
<?= $this->section('contenu') ?>

<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card p-4">
            <h3 class="mb-1 text-center">📱 Mobile Money</h3>
            <p class="text-muted text-center mb-4">Connectez-vous avec votre numéro de téléphone</p>

            <?php if (! empty($erreur)): ?>
                <div class="alert alert-danger"><?= esc($erreur) ?></div>
            <?php endif; ?>

            <form method="post" action="/login">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Numéro de téléphone</label>
                    <input type="text" name="numero_telephone" class="form-control form-control-lg"
                           placeholder="0331234567" pattern="0[0-9]{9}" required>
                    <div class="form-text">Aucune inscription nécessaire : votre compte est créé automatiquement.</div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">Se connecter</button>
            </form>
        </div>
        <p class="text-center mt-3">
            <a href="/admin" class="text-muted">Accès opérateur →</a>
        </p>
    </div>
</div>

<?= $this->endSection() ?>
