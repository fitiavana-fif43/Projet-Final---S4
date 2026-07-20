<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenu') ?>

<h3 class="mb-4">Situation des gains de l'opérateur</h3>

<div class="card p-4 mb-4 text-center bg-dark text-white">
    <div class="opacity-75">Gain total (frais internes + commissions externes)</div>
    <div class="display-5 fw-bold"><?= number_format((float) ($gainTotal['gain_total'] ?? 0), 0, ',', ' ') ?> Ar</div>
    <div class="opacity-75"><?= (int) ($gainTotal['nb_operations'] ?? 0) ?> opération(s)</div>
</div>

<!-- Gains internes -->
<div class="card p-4 mb-4">
    <h5 class="mb-3">Gains opérateur interne</h5>
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Type</th>
                <th class="text-end">Nb opérations</th>
                <th class="text-end">Montant total traité</th>
                <th class="text-end">Frais perçus</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($gainsOperateur as $g): ?>
            <tr>
                <td><?= esc($g['libelle']) ?></td>
                <td class="text-end"><?= (int) $g['nb_operations'] ?></td>
                <td class="text-end"><?= number_format((float) $g['total_montant'], 0, ',', ' ') ?> Ar</td>
                <td class="text-end fw-bold"><?= number_format((float) $g['total_frais'], 0, ',', ' ') ?> Ar</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Gains externes -->
<div class="card p-4">
    <h5 class="mb-3">Gains opérateurs externes (transferts sortants)</h5>
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Opérateur</th>
                <th class="text-end">Nb transferts</th>
                <th class="text-end">Montant total</th>
                <th class="text-end">Frais perçus</th>
                <th class="text-end">Commissions</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($gainsExterne as $g): ?>
            <tr>
                <td><?= esc($g['nom']) ?> (<?= esc($g['prefixe']) ?>)</td>
                <td class="text-end"><?= (int) $g['nb_operations'] ?></td>
                <td class="text-end"><?= number_format((float) $g['total_montant'], 0, ',', ' ') ?> Ar</td>
                <td class="text-end"><?= number_format((float) $g['total_frais'], 0, ',', ' ') ?> Ar</td>
                <td class="text-end"><?= number_format((float) $g['total_commission'], 0, ',', ' ') ?> Ar</td>
                <td class="text-end fw-bold">
                    <?= number_format((float) ($g['total_frais'] + $g['total_commission']), 0, ',', ' ') ?> Ar
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
