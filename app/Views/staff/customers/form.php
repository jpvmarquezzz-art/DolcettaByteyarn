<?= $this->extend('layouts/staff') ?>

<?= $this->section('topbar_action') ?>
<a href="<?= route_to('customers') ?>" class="btn btn-secondary btn-sm">Back to Customers</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card form-card">
    <div class="card-header">
        <h2 class="card-title"><?= $isEdit ? 'Edit Customer' : 'Add Customer' ?></h2>
    </div>
    <div class="card-body">
        <?= view('partials/validation_errors') ?>

        <form
            action="<?= $isEdit ? route_to('customers.update', (int) $customer['id']) : route_to('customers.store') ?>"
            method="post"
            novalidate
        >
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="full_name" class="form-label">Full Name</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    maxlength="100"
                    class="form-control <?= validation_show_error('full_name') ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('full_name', $customer['full_name'] ?? '')) ?>"
                    required
                >
                <?php if ($err = validation_show_error('full_name')) : ?>
                    <div class="field-error"><?= $err ?></div>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="100"
                        class="form-control <?= validation_show_error('email') ? 'is-invalid' : '' ?>"
                        value="<?= esc(old('email', $customer['email'] ?? '')) ?>"
                        required
                    >
                    <?php if ($err = validation_show_error('email')) : ?>
                        <div class="field-error"><?= $err ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number (Optional)</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        maxlength="20"
                        class="form-control <?= validation_show_error('phone') ? 'is-invalid' : '' ?>"
                        value="<?= esc(old('phone', $customer['phone'] ?? '')) ?>"
                        placeholder="+63 917 555 0101 or 09175550101"
                    >
                    <div class="form-hint">Stored as text to preserve +63 and leading zeroes.</div>
                    <?php if ($err = validation_show_error('phone')) : ?>
                        <div class="field-error"><?= $err ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Save Customer' ?></button>
                <a href="<?= route_to('customers') ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
