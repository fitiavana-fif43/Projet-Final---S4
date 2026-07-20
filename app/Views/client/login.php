<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Mobile Money</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">
        <div class="login-logo">
            <div class="login-logo-icon">
                <i class="fas fa-mobile-alt"></i>
            </div>
            <h1 class="login-title">Mobile Money</h1>
            <p class="login-subtitle">Connectez-vous avec votre numéro de téléphone</p>
        </div>

        <?php if (! empty($erreur)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <?= esc($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/login" class="login-form">
            <?= csrf_field() ?>
            <div class="mb-4">
                <label class="form-label">Numéro de téléphone</label>
                <input type="text" name="numero_telephone" class="form-control form-control-lg"
                       placeholder="0331234567" pattern="0[0-9]{9}" required autofocus>
                <div class="form-text">Aucune inscription nécessaire : votre compte est créé automatiquement.</div>
            </div>
            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
            </button>
        </form>

        <div class="login-footer">
            <a href="/admin">Accès opérateur <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
</div>
</body>
</html>
