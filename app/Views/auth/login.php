<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Staff Login — Dolcetta') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/dolcetta.css') ?>">
</head>
<body>
    <main class="auth-page">
        <div class="auth-card">
            <div class="auth-header">
                <a href="<?= route_to('home') ?>" class="wordmark" aria-label="Dolcetta Homepage">
                    <img
                        src="<?= base_url('assets/images/dolcetta-logo.png') ?>"
                        alt="Dolcetta"
                        class="brand-logo brand-logo-lg"
                        width="394"
                        height="120"
                    >
                </a>
                <h1 class="auth-title">Staff Sign In</h1>
                <p class="auth-subtitle">Access the gelateria point-of-sale and inventory portal.</p>
            </div>

            <?php if (! empty($loggedOut)) : ?>
                <div class="alert alert-info" role="status">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="16" x2="12" y2="12"/>
                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                    <div>You have signed out safely.</div>
                </div>
            <?php endif; ?>

            <?= view('partials/flash') ?>

            <form action="<?= route_to('login.attempt') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control <?= validation_show_error('username') ? 'is-invalid' : '' ?>"
                        value="<?= esc(old('username', '')) ?>"
                        autocomplete="username"
                        required
                        autofocus
                    >
                    <?php if ($err = validation_show_error('username')) : ?>
                        <div class="field-error"><?= $err ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control <?= validation_show_error('password') ? 'is-invalid' : '' ?>"
                        value=""
                        autocomplete="current-password"
                        required
                    >
                    <?php if ($err = validation_show_error('password')) : ?>
                        <div class="field-error"><?= $err ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Sign In to Portal</button>
            </form>

            <div class="auth-footer-link">
                <a href="<?= route_to('home') ?>">&larr; Back to Dolcetta Homepage</a>
            </div>
        </div>
    </main>
</body>
</html>
