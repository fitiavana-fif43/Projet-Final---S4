<?= $this->extend('layouts/client') ?>
<?= $this->section('contenu') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h4 class="mb-3">↔️ Envoi multiple</h4>
            <?php if (! empty($erreur)): ?>
                <div class="alert alert-danger"><?= esc($erreur) ?></div>
            <?php endif; ?>
            <?php if (! empty($succes)): ?>
                <div class="alert alert-success"><?= esc($succes) ?></div>
            <?php endif; ?>
            <form method="post" action="/client/envoi_multiple">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Montant total à répartir (Ar)</label>
                    <input type="number" step="1" min="1" name="montant_total" class="form-control form-control-lg" required>
                    <div class="form-text">Le montant sera divisé équitablement entre tous les destinataires.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Destinataires</label>
                    <div id="destinataires">
                        <div class="input-group mb-2">
                            <input type="text" name="destinataires[]" class="form-control" placeholder="0331234567" pattern="0[0-9]{9}" required>
                            <button type="button" class="btn btn-outline-secondary" onclick="ajouterDestinataire()">+</button>
                        </div>
                    </div>
                    <div class="form-text">Ajoutez les numéros de téléphone des destinataires (interne ou externe).</div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">Effectuer l'envoi multiple</button>
            </form>
        </div>
    </div>
</div>

<script>
let destinataireCount = 1;

function ajouterDestinataire() {
    const container = document.getElementById('destinataires');
    const div = document.createElement('div');
    div.className = 'input-group mb-2';
    div.innerHTML = `
        <input type="text" name="destinataires[]" class="form-control" placeholder="0331234567" pattern="0[0-9]{9}" required>
        <button type="button" class="btn btn-outline-danger" onclick="supprimerDestinataire(this)">×</button>
    `;
    container.appendChild(div);
    destinataireCount++;
}

function supprimerDestinataire(btn) {
    btn.closest('.input-group').remove();
}
</script>

<?= $this->endSection() ?>
