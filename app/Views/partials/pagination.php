<?php
if (!isset($pagination) || ($pagination['pages'] ?? 1) <= 1) {
    return;
}
$base = $paginationBase ?? (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$configBase = rtrim((string) config('app.base_path', ''), '/');
if ($configBase !== '' && strpos($base, $configBase) === 0) {
    $base = substr($base, strlen($configBase)) ?: '/';
}
$query = $_GET;
unset($query['page']);
$anchor = $anchor ?? '';
$pageUrl = function (int $page) use ($base, $query, $anchor): string {
    $query['page'] = $page;
    return url($base) . '?' . http_build_query($query) . $anchor;
};
?>
<nav class="pagination" aria-label="分页">
    <?php if ($pagination['has_prev']): ?>
        <a href="<?= e($pageUrl($pagination['current'] - 1)) ?>">上一页</a>
    <?php else: ?>
        <span class="disabled">上一页</span>
    <?php endif; ?>

    <?php foreach ($pagination['numbers'] as $number): ?>
        <?php if ($number === $pagination['current']): ?>
            <span class="current"><?= (int) $number ?></span>
        <?php else: ?>
            <a href="<?= e($pageUrl($number)) ?>"><?= (int) $number ?></a>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if ($pagination['has_next']): ?>
        <a href="<?= e($pageUrl($pagination['current'] + 1)) ?>">下一页</a>
    <?php else: ?>
        <span class="disabled">下一页</span>
    <?php endif; ?>
</nav>
