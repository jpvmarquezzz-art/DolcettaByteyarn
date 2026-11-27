<?= $this->extend('layouts/staff') ?>

<?= $this->section('topbar_action') ?>
<a href="<?= route_to('pos') ?>" class="btn btn-primary btn-sm">Record Sale</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-toolbar">
    <p class="toolbar-subtitle">Read-only ledger of all recorded gelato sales and stored totals.</p>
</div>

<form action="<?= route_to('sales') ?>" method="get" class="filter-bar">
    <div class="filter-grow">
        <label for="sales-search" class="form-label">Search Product, Customer, or Staff</label>
        <input
            type="search"
            id="sales-search"
            name="q"
            class="form-control"
            placeholder="e.g. Pistachio, Sofia, Elena..."
            value="<?= esc($search) ?>"
        >
    </div>
    <div class="filter-date">
        <label for="date_from" class="form-label">From Date</label>
        <input
            type="date"
            id="date_from"
            name="date_from"
            class="form-control"
            value="<?= esc($dateFrom ?? '') ?>"
        >
    </div>
    <div class="filter-date">
        <label for="date_to" class="form-label">To Date</label>
        <input
            type="date"
            id="date_to"
            name="date_to"
            class="form-control"
            value="<?= esc($dateTo ?? '') ?>"
        >
    </div>
    <button type="submit" class="btn btn-secondary">Filter</button>
    <?php if ($search !== '' || $dateFrom !== null || $dateTo !== null) : ?>
        <a href="<?= route_to('sales') ?>" class="btn btn-ghost">Reset Filters</a>
    <?php endif; ?>
</form>

<section class="card">
    <?php if ($sales === []) : ?>
        <div class="card-body">
            <p class="toolbar-subtitle">
                <?= ($search !== '' || $dateFrom !== null || $dateTo !== null)
                    ? 'No sales transactions matched the active filters.'
                    : 'No sales have been recorded yet.' ?>
            </p>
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
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Date &amp; Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sales as $sale) : ?>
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

        <?= $pager->links('sales', 'dolcetta') ?>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
