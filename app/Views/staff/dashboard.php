<?= $this->extend('layouts/staff') ?>

<?= $this->section('topbar_action') ?>
<a href="<?= route_to('pos') ?>" class="btn btn-primary btn-sm">
    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <line x1="12" y1="5" x2="12" y2="19"/>
        <line x1="5" y1="12" x2="19" y2="12"/>
    </svg>
    <span>Record Sale</span>
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-toolbar">
    <p class="toolbar-subtitle">
        Today's overview for <?= esc((new DateTimeImmutable($todayDate, new DateTimeZone('Asia/Manila')))->format('F j, Y')) ?> (Asia/Manila)
    </p>
    <div style="display:flex;gap:0.65rem;flex-wrap:wrap;">
        <a href="<?= route_to('products.create') ?>" class="btn btn-secondary btn-sm">Add Product</a>
        <a href="<?= route_to('pos') ?>" class="btn btn-primary btn-sm">Open Point of Sale</a>
    </div>
</div>

<section class="stats-grid" aria-label="Today's Key Metrics">
    <div class="stat-card">
        <div class="stat-label">Today's Revenue</div>
        <div class="stat-value is-accent"><?= esc(format_peso($metrics['revenue'])) ?></div>
        <div class="stat-note">Recorded from today's sales totals</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Today's Transactions</div>
        <div class="stat-value"><?= esc((string) $metrics['transaction_count']) ?></div>
        <div class="stat-note">Completed counter sales today</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Units Sold Today</div>
        <div class="stat-value"><?= esc((string) $metrics['units_sold']) ?></div>
        <div class="stat-note">Total gelato cups served today</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Low Stock Products</div>
        <div class="stat-value"><?= esc((string) $lowStockCount) ?></div>
        <div class="stat-note">
            1–5 units left &middot;
            <strong><?= esc((string) $outOfStockCount) ?></strong> sold out (0 units)
        </div>
    </div>
</section>

<section class="card">
    <div class="card-header">
        <h2 class="card-title">Recent Sales</h2>
        <a href="<?= route_to('sales') ?>" class="btn btn-secondary btn-sm">View All Sales</a>
    </div>

    <?php if ($recentSales === []) : ?>
        <div class="card-body">
            <p class="toolbar-subtitle">No sales have been recorded yet. Use Record Sale to process the first counter order.</p>
        </div>
    <?php else : ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Sale ID</th>
                        <th>Product</th>
                        <th>Customer</th>
                        <th>Staff</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Date &amp; Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentSales as $sale) : ?>
                        <tr>
                            <td>#<?= esc((string) $sale['id']) ?></td>
                            <td><strong><?= esc((string) $sale['product_name']) ?></strong></td>
                            <td><?= esc($sale['customer_name'] ?: 'Walk-in Customer') ?></td>
                            <td><?= esc((string) $sale['staff_name']) ?></td>
                            <td><?= esc((string) $sale['quantity']) ?></td>
                            <td><strong><?= esc(format_peso((string) $sale['total_price'])) ?></strong></td>
                            <td><?= esc(format_datetime_ph((string) $sale['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
