<?php
$searchQuery = '';
if (!empty($search ?? '')) {
    $searchQuery = '&search=' . urlencode((string)$search);
}
?>
<?php if (($pagination['last_page'] ?? 1) > 1): ?>
<nav aria-label="Pagination">
    <ul class="pagination justify-content-center">
        <li class="page-item <?= ($pagination['current_page'] ?? 1) <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= ($pagination['current_page'] ?? 1) - 1 ?><?= $searchQuery ?>" aria-label="Previous">
                <i class="bi bi-chevron-left"></i>
            </a>
        </li>

        <?php
        $currentPage = $pagination['current_page'] ?? 1;
        $lastPage = $pagination['last_page'] ?? 1;
        $start = max(1, $currentPage - 2);
        $end = min($lastPage, $currentPage + 2);
        ?>

        <?php for ($i = $start; $i <= $end; $i++): ?>
            <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?><?= $searchQuery ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <li class="page-item <?= $currentPage >= $lastPage ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $currentPage + 1 ?><?= $searchQuery ?>" aria-label="Next">
                <i class="bi bi-chevron-right"></i>
            </a>
        </li>
    </ul>
</nav>

<div class="text-center text-muted small mt-2">
    Showing <?= $pagination['from'] ?? 0 ?> to <?= $pagination['to'] ?? 0 ?> of <?= $pagination['total'] ?? 0 ?> entries
</div>
<?php endif; ?>
