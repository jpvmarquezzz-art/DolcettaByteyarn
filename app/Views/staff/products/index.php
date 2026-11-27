<?= $this->extend('layouts/staff') ?>

<?= $this->section('topbar_action') ?>
<a href="<?= route_to('products.create') ?>" class="btn btn-primary btn-sm">Add Product</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-toolbar">
    <p class="toolbar-subtitle">Manage gelato cups, peso pricing, and live inventory counts.</p>
</div>

<form action="<?= route_to('products') ?>" method="get" class="filter-bar">
    <div class="filter-grow">
        <label for="product-search" class="sr-only">Search products by name</label>
        <input
            type="search"
            id="product-search"
            name="q"
            class="form-control"
            placeholder="Search gelato flavors..."
            value="<?= esc($search) ?>"
        >
    </div>
    <button type="submit" class="btn btn-secondary">Search</button>
    <?php if ($search !== '') : ?>
        <a href="<?= route_to('products') ?>" class="btn btn-ghost">Reset</a>
    <?php endif; ?>
</form>

<section class="card">
    <?php if ($products === []) : ?>
        <div class="card-body">
            <p class="toolbar-subtitle">
                <?= $search !== '' ? 'No products match "' . esc($search) . '".' : 'No products found. Add your first gelato flavor to begin.' ?>
            </p>
        </div>
    <?php else : ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Flavor Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product) : ?>
                        <?php
                        $stock  = (int) $product['stock_quantity'];
                        $status = stock_status_info($stock);
                        ?>
                        <tr>
                            <td>
                                <img
                                    src="<?= esc(product_image_url($product['image'] ?? null)) ?>"
                                    alt="<?= esc($product['name']) ?>"
                                    class="thumb-product"
                                    width="48"
                                    height="48"
                                >
                            </td>
                            <td><strong><?= esc($product['name']) ?></strong></td>
                            <td><?= esc(format_peso((string) $product['price'])) ?></td>
                            <td><?= esc((string) $stock) ?></td>
                            <td>
                                <span class="badge badge-<?= esc($status['variant']) ?>">
                                    <?php if ($status['is_empty']) : ?>
                                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"/>
                                            <line x1="8" y1="12" x2="16" y2="12"/>
                                        </svg>
                                    <?php elseif ($status['is_low']) : ?>
                                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                                            <line x1="12" y1="9" x2="12" y2="13"/>
                                            <line x1="12" y1="17" x2="12.01" y2="17"/>
                                        </svg>
                                    <?php else : ?>
                                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"/>
                                            <path d="m9 12 2 2 4-4"/>
                                        </svg>
                                    <?php endif; ?>
                                    <span><?= esc($status['label']) ?></span>
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="<?= route_to('products.edit', (int) $product['id']) ?>" class="btn btn-secondary btn-sm">Edit</a>
                                    <form
                                        action="<?= route_to('products.delete', (int) $product['id']) ?>"
                                        method="post"
                                        data-confirm="Delete <?= esc($product['name'], 'attr') ?>? Products referenced by sales cannot be deleted."
                                    >
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= $pager->links('products', 'dolcetta') ?>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
