<?php
/** @var string $loadMoreTarget */
/** @var int $loadMoreBatch */
?>
<button
    class="load-more-btn"
    type="button"
    data-load-more-btn="<?= e($loadMoreTarget ?? '') ?>"
    data-batch="<?= (int) ($loadMoreBatch ?? 12) ?>"
    hidden
>
    Показать ещё <span class="load-more-count mono" data-load-more-count></span>
</button>
