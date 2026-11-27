<?php

$pager->setSurroundCount(2);
?>
<?php if ($pager->hasPreviousPage() || $pager->hasNextPage()) : ?>
<nav class="pager-nav" aria-label="<?= lang('Pager.pageNavigation') ?>">
    <span class="toolbar-subtitle">
        Page <?= esc((string) $pager->getCurrentPageNumber()) ?> of <?= esc((string) $pager->getPageCount()) ?>
    </span>
    <ul class="pager-list">
        <?php if ($pager->hasPreviousPage()) : ?>
            <li><a href="<?= esc($pager->getFirst()) ?>" aria-label="First">&laquo;</a></li>
            <li><a href="<?= esc($pager->getPreviousPage()) ?>" aria-label="Previous">Prev</a></li>
        <?php endif; ?>

        <?php foreach ($pager->links() as $link) : ?>
            <li class="<?= $link['active'] ? 'active' : '' ?>">
                <?php if ($link['active']) : ?>
                    <span aria-current="page"><?= esc((string) $link['title']) ?></span>
                <?php else : ?>
                    <a href="<?= esc($link['uri']) ?>"><?= esc((string) $link['title']) ?></a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>

        <?php if ($pager->hasNextPage()) : ?>
            <li><a href="<?= esc($pager->getNextPage()) ?>" aria-label="Next">Next</a></li>
            <li><a href="<?= esc($pager->getLast()) ?>" aria-label="Last">&raquo;</a></li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>
