<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<div class="animate-fade-in">
    <div class="section-header">
        <div>
            <h2 class="page-title mb-0">
                <i class="fas fa-users me-2 text-primary-custom"></i>Situation des comptes clients
            </h2>
            <p class="text-muted mb-0">Liste de tous les comptes clients et leur solde</p>
        </div>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Numéro</th>
                        <th class="text-end">Solde</th>
                        <th class="text-end">Nb opérations</th>
                        <th>Date de création</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($comptes as $c): ?>
                    <tr>
                        <td class="fw-600"><?= esc($c['numero_telephone']) ?></td>
                        <td class="text-end fw-700 text-primary-custom"><?= number_format((float) $c['solde'], 0, ',', ' ') ?> Ar</td>
                        <td class="text-end"><?= (int) $c['nb_operations'] ?></td>
                        <td><?= esc($c['date_creation']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
