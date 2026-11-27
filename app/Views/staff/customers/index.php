<?= $this->extend('layouts/staff') ?>

<?= $this->section('topbar_action') ?>
<a href="<?= route_to('customers.create') ?>" class="btn btn-primary btn-sm">Add Customer</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-toolbar">
    <p class="toolbar-subtitle">Keep customer contact records for counter lookup at the point of sale.</p>
</div>

<form action="<?= route_to('customers') ?>" method="get" class="filter-bar">
    <div class="filter-grow">
        <label for="customer-search" class="sr-only">Search customers</label>
        <input
            type="search"
            id="customer-search"
            name="q"
            class="form-control"
            placeholder="Search by name, email, or phone..."
            value="<?= esc($search) ?>"
        >
    </div>
    <button type="submit" class="btn btn-secondary">Search</button>
    <?php if ($search !== '') : ?>
        <a href="<?= route_to('customers') ?>" class="btn btn-ghost">Reset</a>
    <?php endif; ?>
</form>

<section class="card">
    <?php if ($customers === []) : ?>
        <div class="card-body">
            <p class="toolbar-subtitle">
                <?= $search !== '' ? 'No customers match "' . esc($search) . '".' : 'No customers recorded yet.' ?>
            </p>
        </div>
    <?php else : ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer) : ?>
                        <tr>
                            <td><strong><?= esc($customer['full_name']) ?></strong></td>
                            <td><?= esc($customer['email']) ?></td>
                            <td><?= esc($customer['phone'] ?: '—') ?></td>
                            <td><?= esc(format_datetime_ph((string) $customer['created_at'])) ?></td>
                            <td>
                                <div class="action-group">
                                    <a href="<?= route_to('customers.edit', (int) $customer['id']) ?>" class="btn btn-secondary btn-sm">Edit</a>
                                    <form
                                        action="<?= route_to('customers.delete', (int) $customer['id']) ?>"
                                        method="post"
                                        data-confirm="Delete customer <?= esc($customer['full_name'], 'attr') ?>? Customers with recorded sales cannot be deleted."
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

        <?= $pager->links('customers', 'dolcetta') ?>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
