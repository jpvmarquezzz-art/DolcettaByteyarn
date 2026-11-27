<?= $this->extend('layouts/staff') ?>

<?= $this->section('topbar_action') ?>
<a href="<?= route_to('products') ?>" class="btn btn-secondary btn-sm">Back to Products</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card form-card">
    <div class="card-header">
        <h2 class="card-title"><?= $isEdit ? 'Edit Product Details' : 'Create New Gelato Product' ?></h2>
    </div>
    <div class="card-body">
        <?= view('partials/validation_errors') ?>

        <form
            action="<?= $isEdit ? route_to('products.update', (int) $product['id']) : route_to('products.store') ?>"
            method="post"
            enctype="multipart/form-data"
            novalidate
        >
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="name" class="form-label">Product Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="100"
                    class="form-control <?= validation_show_error('name') ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('name', $product['name'] ?? '')) ?>"
                    placeholder="e.g. Pistachio Gelato — Single Cup"
                    required
                >
                <?php if ($err = validation_show_error('name')) : ?>
                    <div class="field-error"><?= $err ?></div>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="price" class="form-label">Price (₱)</label>
                    <input
                        type="text"
                        inputmode="decimal"
                        id="price"
                        name="price"
                        class="form-control <?= validation_show_error('price') ? 'is-invalid' : '' ?>"
                        value="<?= esc(old('price', $product['price'] ?? '')) ?>"
                        placeholder="185.00"
                        required
                    >
                    <div class="form-hint">Positive amount in Philippine pesos (up to 2 decimals).</div>
                    <?php if ($err = validation_show_error('price')) : ?>
                        <div class="field-error"><?= $err ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="stock_quantity" class="form-label">Available Stock (Units)</label>
                    <input
                        type="number"
                        id="stock_quantity"
                        name="stock_quantity"
                        min="0"
                        step="1"
                        class="form-control <?= validation_show_error('stock_quantity') ? 'is-invalid' : '' ?>"
                        value="<?= esc((string) old('stock_quantity', (string) ($product['stock_quantity'] ?? '0'))) ?>"
                        required
                    >
                    <div class="form-hint">Whole number of units available at the counter.</div>
                    <?php if ($err = validation_show_error('stock_quantity')) : ?>
                        <div class="field-error"><?= $err ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Product Photograph (Optional)</label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="form-control"
                >
                <div class="form-hint">JPEG, PNG, or WebP up to 2 MB. Center-cropped to 800 &times; 800 px.</div>
                <?php if ($isEdit) : ?>
                    <div class="preview-box">
                        <img
                            src="<?= esc(product_image_url($product['image'] ?? null)) ?>"
                            alt="<?= esc($product['name'] ?? 'Current product image') ?>"
                        >
                        <span class="form-hint">Current image is retained if no replacement is uploaded.</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Create Product' ?></button>
                <a href="<?= route_to('products') ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
