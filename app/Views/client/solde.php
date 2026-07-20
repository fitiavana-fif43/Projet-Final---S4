<?= $this->extend('layouts/client') ?>
<?= $this->section('contenu') ?>

<div class="animate-fade-in">
    <div class="solde-card">
        <div class="opacity-75">Solde disponible</div>
        <div class="display-5 fw-bold"><?= number_format((float) $compte['solde'], 0, ',', ' ') ?> Ar</div>
        <div class="opacity-75 mt-1">
            <i class="fas fa-phone me-2"></i><?= esc($compte['numero_telephone']) ?>
        </div>
    </div>

    <div class="action-grid animate-fade-in-delay-1">
        <a href="/client/depot" class="action-btn">
            <span class="action-btn-icon">⬇️</span>
            <span>Dépôt</span>
        </a>
        <a href="/client/retrait" class="action-btn">
            <span class="action-btn-icon">⬆️</span>
            <span>Retrait</span>
        </a>
        <a href="/client/transfert" class="action-btn">
            <span class="action-btn-icon">↔️</span>
            <span>Transfert</span>
        </a>
    </div>
</div>

<?= $this->endSection() ?>
