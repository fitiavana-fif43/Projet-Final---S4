<?= $this->extend('layouts/client') ?>
<?= $this->section('contenu') ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4">
            <h4 class="mb-3">⬆️ Faire un retrait</h4>
            <?php if (! empty($erreur)): ?>
                <div class="alert alert-danger"><?= esc($erreur) ?></div>
            <?php endif; ?>
            <form method="post" action="/client/retrait">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Montant (Ar)</label>
                    <input type="number" step="1" min="1" name="montant" class="form-control form-control-lg" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="inclure_frais" value="1" id="inclureFrais">
                    <label class="form-check-label" for="inclureFrais">
                        Inclure les frais dans le montant retiré
                    </label>
                    <div class="form-text">
                        Si coché : vous recevrez exactement le montant saisi, les frais seront déduits en plus.<br>
                        Si décoché : les frais sont déduits du montant saisi.
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">Retirer</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
