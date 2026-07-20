<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titre ?? 'Mobile Money' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f8; }
        .navbar-brand { font-weight: 700; letter-spacing: .5px; }
        .card { border: none; border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        .solde-card { background: linear-gradient(135deg,#0d6efd,#0a58ca); color:#fff; }
    </style>
</head>
<body>
<?php if (session()->get('compte_id')): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="/client/solde">📱 MobileMoney</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/client/solde">Solde</a></li>
                <li class="nav-item"><a class="nav-link" href="/client/depot">Dépôt</a></li>
                <li class="nav-item"><a class="nav-link" href="/client/retrait">Retrait</a></li>
                <li class="nav-item"><a class="nav-link" href="/client/transfert">Transfert</a></li>
                <li class="nav-item"><a class="nav-link" href="/client/envoi_multiple">Envoi multiple</a></li>
                <li class="nav-item"><a class="nav-link" href="/client/historique">Historique</a></li>
            </ul>
            <span class="navbar-text text-white me-3"><?= esc(session()->get('numero_telephone')) ?></span>
            <a href="/logout" class="btn btn-outline-light btn-sm">Déconnexion</a>
        </div>
    </div>
</nav>
<?php endif; ?>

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
