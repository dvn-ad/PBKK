<?php
$pageCount = $pager->getPageCount();
$current   = $pager->getCurrentPage();

if ($pageCount > 1):
?>
<nav aria-label="Navigasi halaman">
    <ul class="pagination pagination-sm mb-0">
        <li class="page-item <?= $current <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $current <= 1 ? '#' : esc($pager->getPageURI($current - 1)) ?>">&lsaquo;</a>
        </li>
        <?php for ($i = 1; $i <= $pageCount; $i++): ?>
            <li class="page-item <?= $i === $current ? 'active' : '' ?>">
                <a class="page-link" href="<?= esc($pager->getPageURI($i)) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item <?= $current >= $pageCount ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $current >= $pageCount ? '#' : esc($pager->getPageURI($current + 1)) ?>">&rsaquo;</a>
        </li>
    </ul>
</nav>
<?php endif; ?>
