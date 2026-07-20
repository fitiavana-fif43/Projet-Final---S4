<?= $this->extend('layouts/client') ?>
<?= $this->section('contenu') ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card solde-card p-4 text-center mb-4">
            <div class="opacity-75">Solde disponible</div>
            <div class="display-5 fw-bold"><?= number_format((float) $compte['solde'], 0, ',', ' ') ?> Ar</div>
            <div class="opacity-75 mt-1"><?= esc($compte['numero_telephone']) ?></div>
        </div>

        <div class="row g-3">
            <div class="col-4">
                <a href="/client/depot" class="btn btn-outline-primary w-100 py-3">⬇️<br>Dépôt</a>
            </div>
            <div class="col-4">
                <a href="/client/retrait" class="btn btn-outline-primary w-100 py-3">⬆️<br>Retrait</a>
            </div>
            <div class="col-4">
                <a href="/client/transfert" class="btn btn-outline-primary w-100 py-3">↔️<br>Transfert</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
