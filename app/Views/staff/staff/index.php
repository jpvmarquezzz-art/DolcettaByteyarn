<?= $this->extend('layouts/staff') ?>

<?= $this->section('topbar_action') ?>
<a href="<?= route_to('staff.create') ?>" class="btn btn-primary btn-sm">Add Staff</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-toolbar">
    <p class="toolbar-subtitle">Manage authenticated gelateria staff accounts.</p>
</div>

<form action="<?= route_to('staff') ?>" method="get" class="filter-bar">
    <div class="filter-grow">
        <label for="staff-search" class="sr-only">Search staff</label>
        <input
            type="search"
            id="staff-search"
            name="q"
            class="form-control"
            placeholder="Search by username or full name..."
            value="<?= esc($search) ?>"
        >
    </div>
    <button type="submit" class="btn btn-secondary">Search</button>
    <?php if ($search !== '') : ?>
        <a href="<?= route_to('staff') ?>" class="btn btn-ghost">Reset</a>
    <?php endif; ?>
</form>

<section class="card">
    <?php if ($users === []) : ?>
        <div class="card-body">
            <p class="toolbar-subtitle">No staff accounts found.</p>
        </div>
    <?php else : ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $member) : ?>
                        <?php $isCurrent = (int) $member['id'] === (int) $staff['id']; ?>
                        <tr>
                            <td>
                                <img
                                    src="<?= esc(avatar_image_url($member['avatar'] ?? null)) ?>"
                                    alt="<?= esc($member['full_name']) ?>"
                                    class="thumb-avatar"
                                    width="40"
                                    height="40"
                                >
                            </td>
                            <td>
                                <strong><?= esc($member['full_name']) ?></strong>
                                <?php if ($isCurrent) : ?>
                                    <span class="badge badge-in-stock" style="margin-left:0.4rem;">You</span>
                                <?php endif; ?>
                            </td>
                            <td><code><?= esc($member['username']) ?></code></td>
                            <td><?= esc(format_datetime_ph((string) $member['created_at'])) ?></td>
                            <td>
                                <div class="action-group">
                                    <a href="<?= route_to('staff.edit', (int) $member['id']) ?>" class="btn btn-secondary btn-sm">Edit</a>
                                    <?php if (! $isCurrent) : ?>
                                        <form
                                            action="<?= route_to('staff.delete', (int) $member['id']) ?>"
                                            method="post"
                                            data-confirm="Delete staff account <?= esc($member['full_name'], 'attr') ?>? Staff with recorded sales cannot be deleted."
                                        >
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= $pager->links('staff', 'dolcetta') ?>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
