<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found — Dolcetta</title>
    <link rel="stylesheet" href="<?= base_url('css/dolcetta.css') ?>">
</head>
<body>
    <main class="auth-page">
        <div class="auth-card" style="text-align:center;">
            <span class="eyebrow">404</span>
            <h1 class="auth-title">Page Not Found</h1>
            <p class="auth-subtitle" style="margin-bottom:1.5rem;">
                <?php if (ENVIRONMENT !== 'production' && ! empty($message)) : ?>
                    <?= esc((string) $message) ?>
                <?php else : ?>
                    We could not find the Dolcetta page or record you requested.
                <?php endif; ?>
            </p>
            <a href="<?= base_url('/') ?>" class="btn btn-primary">Return to Homepage</a>
        </div>
    </main>
</body>
</html>
