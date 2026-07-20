<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<h3 class="mb-4">Situation des comptes clients</h3>

<div class="card p-4">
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
                <td><?= esc($c['numero_telephone']) ?></td>
                <td class="text-end fw-bold"><?= number_format((float) $c['solde'], 0, ',', ' ') ?> Ar</td>
                <td class="text-end"><?= (int) $c['nb_operations'] ?></td>
                <td><?= esc($c['date_creation']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
