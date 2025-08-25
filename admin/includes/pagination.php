<div class="pagination-container">
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>&filter_date=<?= urlencode($filter_date) ?>&filter_prize=<?= urlencode($filter_prize) ?>" class="pagination-btn prev">
            <span>&laquo;</span> Prev
        </a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>&filter_date=<?= urlencode($filter_date) ?>&filter_prize=<?= urlencode($filter_prize) ?>"
           class="pagination-btn <?= $i == $page ? 'active' : '' ?>">
           <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>&filter_date=<?= urlencode($filter_date) ?>&filter_prize=<?= urlencode($filter_prize) ?>" class="pagination-btn next">
            Next <span>&raquo;</span>
        </a>
    <?php endif; ?>
</div>