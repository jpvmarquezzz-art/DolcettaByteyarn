<?= $this->extend('layouts/staff') ?>

<?= $this->section('topbar_action') ?>
<a href="<?= route_to('sales') ?>" class="btn btn-secondary btn-sm">Sales History</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (is_array($saleReceipt)) : ?>
    <section class="receipt-banner" aria-live="polite">
        <h2>Sale #<?= esc((string) $saleReceipt['sale_id']) ?> Completed</h2>
        <div class="receipt-details">
            <span><strong>Product:</strong> <?= esc((string) $saleReceipt['product_name']) ?></span>
            <span><strong>Quantity:</strong> <?= esc((string) $saleReceipt['quantity']) ?></span>
            <span><strong>Total:</strong> <?= esc(format_peso((string) $saleReceipt['total_price'])) ?></span>
            <span><strong>Remaining Stock:</strong> <?= esc((string) $saleReceipt['remaining_stock']) ?></span>
        </div>
        <a href="<?= route_to('sales') ?>" class="btn btn-secondary btn-sm">View Sales History</a>
    </section>
<?php endif; ?>

<?= view('partials/validation_errors') ?>

<?php
$oldProductId  = (int) old('product_id', '0');
$oldCustomerId = (string) old('customer_id', '');
$oldQuantity   = (string) old('quantity', '1');
?>

<form id="pos-sale-form" action="<?= route_to('pos.record') ?>" method="post" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="pos_token" value="<?= esc($posToken) ?>">

    <div class="pos-layout">
        <section class="card">
            <div class="card-header">
                <h2 class="card-title">1. Select Gelato Flavor</h2>
                <span class="toolbar-subtitle">One product per transaction</span>
            </div>
            <div class="card-body">
                <div>
                    <label for="pos-product-search" class="form-label">Filter Flavors</label>
                    <input
                        type="search"
                        id="pos-product-search"
                        class="form-control"
                        placeholder="Type flavor name (e.g. Pistachio, Mango)..."
                    >
                </div>

                <?php if ($products === []) : ?>
                    <p class="toolbar-subtitle" style="margin-top:1rem;">No products exist yet. Add a product first.</p>
                <?php else : ?>
                    <div class="pos-product-grid" role="radiogroup" aria-label="Gelato Products">
                        <?php foreach ($products as $product) : ?>
                            <?php
                            $pid      = (int) $product['id'];
                            $stock    = (int) $product['stock_quantity'];
                            $status   = stock_status_info($stock);
                            $disabled = $stock <= 0;
                            $checked  = $oldProductId === $pid;
                            ?>
                            <div
                                class="pos-item <?= $disabled ? 'is-disabled' : '' ?>"
                                data-product-name="<?= esc((string) $product['name']) ?>"
                            >
                                <input
                                    type="radio"
                                    id="pos-product-<?= $pid ?>"
                                    name="product_id"
                                    value="<?= $pid ?>"
                                    class="pos-radio"
                                    data-name="<?= esc((string) $product['name']) ?>"
                                    data-price="<?= esc((string) $product['price']) ?>"
                                    data-stock="<?= $stock ?>"
                                    <?= $checked ? 'checked' : '' ?>
                                    <?= $disabled ? 'disabled' : '' ?>
                                >
                                <label for="pos-product-<?= $pid ?>" class="pos-item-card">
                                    <img
                                        src="<?= esc(product_image_url($product['image'] ?? null)) ?>"
                                        alt="<?= esc((string) $product['name']) ?>"
                                        class="pos-item-thumb"
                                        width="64"
                                        height="64"
                                    >
                                    <div class="pos-item-meta">
                                        <div class="pos-item-name"><?= esc((string) $product['name']) ?></div>
                                        <div class="pos-item-row">
                                            <span class="pos-item-price"><?= esc(format_peso((string) $product['price'])) ?></span>
                                            <span class="pos-item-stock"><?= esc((string) $stock) ?> left</span>
                                            <span class="badge badge-<?= esc($status['variant']) ?>"><?= esc($status['label']) ?></span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p id="pos-empty-search" class="toolbar-subtitle" style="display:none;margin-top:1rem;">
                        No matching flavors found.
                    </p>
                <?php endif; ?>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2 class="card-title">2. Order Summary</h2>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="customer_id" class="form-label">Customer</label>
                    <select id="customer_id" name="customer_id" class="form-control">
                        <option value="" <?= $oldCustomerId === '' ? 'selected' : '' ?>>Walk-in Customer</option>
                        <?php foreach ($customers as $customer) : ?>
                            <?php $cid = (string) $customer['id']; ?>
                            <option value="<?= esc($cid) ?>" <?= $oldCustomerId === $cid ? 'selected' : '' ?>>
                                <?= esc($customer['full_name']) ?> (<?= esc($customer['email']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="pos-quantity" class="form-label">Quantity</label>
                    <div class="qty-control">
                        <button type="button" id="qty-dec" class="qty-btn" aria-label="Decrease quantity">&minus;</button>
                        <input
                            type="number"
                            id="pos-quantity"
                            name="quantity"
                            min="1"
                            step="1"
                            class="qty-input"
                            value="<?= esc($oldQuantity) ?>"
                            required
                        >
                        <button type="button" id="qty-inc" class="qty-btn" aria-label="Increase quantity">+</button>
                    </div>
                    <?php if ($err = validation_show_error('quantity')) : ?>
                        <div class="field-error"><?= $err ?></div>
                    <?php endif; ?>
                </div>

                <div class="pos-summary-box" aria-live="polite">
                    <div class="summary-line">
                        <span>Selected Flavor</span>
                        <strong id="summary-product-name">Select a flavor</strong>
                    </div>
                    <div class="summary-line">
                        <span>Unit Price</span>
                        <span id="summary-unit-price">₱0.00</span>
                    </div>
                    <div class="summary-line">
                        <span>Quantity</span>
                        <span id="summary-qty">1</span>
                    </div>
                    <div class="summary-line">
                        <span>Cashier</span>
                        <span><?= esc($staff['full_name']) ?></span>
                    </div>
                    <div class="summary-line is-total">
                        <span>Total</span>
                        <strong id="summary-total">₱0.00</strong>
                    </div>
                </div>

                <button type="submit" id="pos-submit-btn" class="btn btn-primary" style="width:100%;">
                    Record Sale
                </button>
                <p class="form-hint" style="text-align:center;margin-top:0.65rem;">
                    Final prices and stock deductions are verified atomically on the server.
                </p>
            </div>
        </section>
    </div>
</form>
<?= $this->endSection() ?>
