<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titre ?? 'Back-office opérateur' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f8; }
        .card { border: none; border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/admin/gains">⚙️ Opérateur</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/admin/prefixes">Préfixes</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/operations">Types & barèmes</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/autres_operateurs">Autres opérateurs</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/gains">Situation des gains</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/montants_a_envoyer">Montants à envoyer</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/comptes">Comptes clients</a></li>
            </ul>
            <a href="/login" class="btn btn-outline-light btn-sm">Espace client</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <?php if (session()->getFlashdata('succes')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('succes')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('erreur')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('erreur')) ?></div>
    <?php endif; ?>

    <?= $this->renderSection('contenu') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
