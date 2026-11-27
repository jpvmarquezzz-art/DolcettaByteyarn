<?= $this->extend('layouts/staff') ?>

<?= $this->section('topbar_action') ?>
<a href="<?= route_to('staff') ?>" class="btn btn-secondary btn-sm">Back to Staff</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card form-card">
    <div class="card-header">
        <h2 class="card-title"><?= $isEdit ? 'Edit Staff Account' : 'Add Staff Account' ?></h2>
    </div>
    <div class="card-body">
        <?= view('partials/validation_errors') ?>

        <form
            action="<?= $isEdit ? route_to('staff.update', (int) $member['id']) : route_to('staff.store') ?>"
            method="post"
            enctype="multipart/form-data"
            novalidate
        >
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        maxlength="50"
                        class="form-control <?= validation_show_error('username') ? 'is-invalid' : '' ?>"
                        value="<?= esc(old('username', $member['username'] ?? '')) ?>"
                        autocomplete="off"
                        required
                    >
                    <div class="form-hint">Unique username (letters, numbers, dashes, underscores).</div>
                    <?php if ($err = validation_show_error('username')) : ?>
                        <div class="field-error"><?= $err ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        maxlength="100"
                        class="form-control <?= validation_show_error('full_name') ? 'is-invalid' : '' ?>"
                        value="<?= esc(old('full_name', $member['full_name'] ?? '')) ?>"
                        required
                    >
                    <?php if ($err = validation_show_error('full_name')) : ?>
                        <div class="field-error"><?= $err ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password" class="form-label">
                        <?= $isEdit ? 'New Password (Leave blank to keep current)' : 'Password' ?>
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control <?= validation_show_error('password') ? 'is-invalid' : '' ?>"
                        value=""
                        autocomplete="new-password"
                        <?= $isEdit ? '' : 'required' ?>
                    >
                    <div class="form-hint">Minimum 8 characters.</div>
                    <?php if ($err = validation_show_error('password')) : ?>
                        <div class="field-error"><?= $err ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password_confirm" class="form-label">Confirm Password</label>
                    <input
                        type="password"
                        id="password_confirm"
                        name="password_confirm"
                        class="form-control <?= validation_show_error('password_confirm') ? 'is-invalid' : '' ?>"
                        value=""
                        autocomplete="new-password"
                        <?= $isEdit ? '' : 'required' ?>
                    >
                    <?php if ($err = validation_show_error('password_confirm')) : ?>
                        <div class="field-error"><?= $err ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label for="avatar" class="form-label">Staff Avatar (Optional)</label>
                <input
                    type="file"
                    id="avatar"
                    name="avatar"
                    accept="image/jpeg,image/png,image/webp"
                    class="form-control"
                >
                <div class="form-hint">JPEG, PNG, or WebP up to 2 MB. Center-cropped to 256 &times; 256 px.</div>
                <?php if ($isEdit) : ?>
                    <div class="preview-box">
                        <img
                            src="<?= esc(avatar_image_url($member['avatar'] ?? null)) ?>"
                            alt="<?= esc($member['full_name'] ?? 'Current avatar') ?>"
                            style="border-radius:50%;"
                        >
                        <span class="form-hint">Current avatar is kept if no replacement is uploaded.</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Create Staff Account' ?></button>
                <a href="<?= route_to('staff') ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
