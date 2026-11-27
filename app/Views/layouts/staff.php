<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc(($pageTitle ?? 'Portal') . ' — Dolcetta POS') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/dolcetta.css') ?>">
</head>
<body>
    <div class="staff-shell">
        <div id="staff-backdrop" class="staff-backdrop" aria-hidden="true"></div>

        <aside id="staff-sidebar" class="staff-sidebar" aria-label="Staff Navigation">
            <div class="sidebar-brand">
                <a href="<?= route_to('dashboard') ?>" class="wordmark" aria-label="Dolcetta Dashboard">
                    <img
                        src="<?= base_url('assets/images/dolcetta-logo.png') ?>"
                        alt="Dolcetta"
                        class="brand-logo brand-logo-sm"
                        width="394"
                        height="120"
                    >
                </a>
                <button type="button" id="staff-nav-close" class="sidebar-close" aria-label="Close navigation drawer">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <nav class="sidebar-nav">
                <a href="<?= route_to('dashboard') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'dashboard' ? 'is-active' : '' ?>">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="9" rx="1"/>
                        <rect x="14" y="3" width="7" height="5" rx="1"/>
                        <rect x="14" y="12" width="7" height="9" rx="1"/>
                        <rect x="3" y="16" width="7" height="5" rx="1"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="<?= route_to('pos') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'pos' ? 'is-active' : '' ?>">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="2" y="4" width="20" height="14" rx="2"/>
                        <line x1="6" y1="10" x2="10" y2="10"/>
                        <line x1="14" y1="10" x2="18" y2="10"/>
                        <line x1="6" y1="14" x2="18" y2="14"/>
                    </svg>
                    <span>Record Sale</span>
                </a>

                <a href="<?= route_to('products') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'products' ? 'is-active' : '' ?>">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    <span>Products</span>
                </a>

                <a href="<?= route_to('customers') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'customers' ? 'is-active' : '' ?>">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <span>Customers</span>
                </a>

                <a href="<?= route_to('staff') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'staff' ? 'is-active' : '' ?>">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span>Staff</span>
                </a>

                <a href="<?= route_to('sales') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'sales' ? 'is-active' : '' ?>">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    <span>Sales History</span>
                </a>

                <div class="sidebar-divider"></div>

                <a href="<?= route_to('home') ?>" class="sidebar-link">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                        <polyline points="15 3 21 3 21 9"/>
                        <line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                    <span>View Website</span>
                </a>

                <form action="<?= route_to('logout') ?>" method="post" class="sidebar-logout-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="sidebar-link">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
        </aside>

        <div class="staff-main">
            <header class="staff-topbar">
                <div class="topbar-left">
                    <button
                        type="button"
                        id="staff-nav-open"
                        class="sidebar-open-btn"
                        aria-expanded="false"
                        aria-controls="staff-sidebar"
                        aria-label="Open navigation menu"
                    >
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <line x1="3" y1="12" x2="21" y2="12"/>
                            <line x1="3" y1="18" x2="21" y2="18"/>
                        </svg>
                    </button>
                    <h1 class="page-heading"><?= esc($pageTitle ?? 'Dashboard') ?></h1>
                </div>

                <div class="topbar-right">
                    <?= $this->renderSection('topbar_action') ?>
                    <div class="staff-chip">
                        <img
                            src="<?= esc(avatar_image_url($staff['avatar'] ?? null)) ?>"
                            alt="<?= esc($staff['full_name'] ?? 'Staff member') ?>"
                        >
                        <span class="staff-chip-name"><?= esc($staff['full_name'] ?? 'Staff') ?></span>
                    </div>
                </div>
            </header>

            <main class="staff-content">
                <?= view('partials/flash') ?>
                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <script src="<?= base_url('js/dolcetta.js') ?>"></script>
</body>
</html>
