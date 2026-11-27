<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Dolcetta — Artisanal Gelateria') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/dolcetta.css') ?>">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="<?= route_to('home') ?>" class="wordmark" aria-label="Dolcetta Home">
                <img
                    src="<?= base_url('assets/images/dolcetta-logo.png') ?>"
                    alt="Dolcetta"
                    class="brand-logo"
                    width="394"
                    height="120"
                >
            </a>

            <nav class="nav-desktop" aria-label="Primary Navigation">
                <a href="#flavors" class="nav-link">Flavors</a>
                <a href="#our-story" class="nav-link">Our Story</a>
                <a href="<?= route_to('login') ?>" class="btn btn-primary btn-sm btn-pill btn-uppercase">Staff Login</a>
            </nav>

            <button
                type="button"
                id="public-nav-toggle"
                class="nav-toggle"
                aria-expanded="false"
                aria-controls="public-mobile-menu"
                aria-label="Toggle navigation menu"
            >
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
        </div>

        <nav id="public-mobile-menu" class="nav-mobile-panel" aria-label="Mobile Navigation">
            <ul class="nav-mobile-list">
                <li><a href="#flavors">Flavors</a></li>
                <li><a href="#our-story">Our Story</a></li>
                <li><a href="<?= route_to('login') ?>" class="btn btn-primary btn-pill">Staff Login</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="site-footer">
        <svg class="footer-watermark" viewBox="0 0 200 200" fill="none" aria-hidden="true">
            <path d="M135 28c-44 0-80 34-80 76s36 74 80 74c24 0 44-10 56-26" stroke="currentColor" stroke-width="34" stroke-linecap="round"/>
        </svg>
        <div class="container footer-inner">
            <a href="<?= route_to('home') ?>" class="footer-logo-badge" aria-label="Dolcetta Home">
                <img
                    src="<?= base_url('assets/images/dolcetta-logo.png') ?>"
                    alt="Dolcetta"
                    class="brand-logo brand-logo-sm"
                    width="394"
                    height="120"
                >
            </a>

            <nav class="footer-nav" aria-label="Footer Navigation">
                <a href="#flavors">Flavors</a>
                <a href="#our-story">Our Story</a>
                <a href="<?= route_to('login') ?>">Staff Login</a>
            </nav>

            <p class="footer-copy">&copy; <?= date('Y') ?> Dolcetta. Artisanal Gelato.</p>
        </div>
    </footer>

    <script src="<?= base_url('js/dolcetta.js') ?>"></script>
</body>
</html>
