<?php $theme = event_art($event); ?>
<div class="art art-<?= e($theme) ?>" aria-hidden="true">
    <?php if ($theme === 'upload'): ?>
        <img src="<?= e(upload_url(!empty($thumbnail) && !empty($event['poster_thumb']) ? $event['poster_thumb'] : $event['poster'])) ?>"
             alt="" decoding="async" <?= !empty($priority) ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
    <?php endif; ?>
</div>
