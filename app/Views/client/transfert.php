<?= $this->extend('layouts/client') ?>
<?= $this->section('contenu') ?>

<div class="row justify-content-center animate-fade-in">
    <div class="col-md-5">
        <div class="form-card">
            <h4><i class="fas fa-exchange-alt text-accent me-2"></i>Faire un transfert</h4>
            <?php if (! empty($erreur)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= esc($erreur) ?>
                </div>
            <?php endif; ?>
            <form method="post" action="/client/transfert">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Numéro du destinataire</label>
                    <input type="text" name="numero_destinataire" class="form-control form-control-lg"
                           placeholder="0331234567" pattern="0[0-9]{9}" required>
                    <div class="form-text">
                        Interne : 033, 037<br>
                        Externe : 031 (Opérateur B), 032 (Opérateur A)
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Montant (Ar)</label>
                    <input type="number" step="1" min="1" name="montant" class="form-control form-control-lg" required>
                    <div class="form-text">Des frais s'appliquent selon le barème en vigueur. Une commission additionnelle s'applique pour les transferts externes.</div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-paper-plane me-2"></i>Transférer
                </button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
