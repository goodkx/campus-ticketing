<?php
use App\Core\Flash;

$flashes = Flash::get();
foreach ($flashes as $item):
    $type = in_array($item['type'], ['success', 'error', 'warning', 'info', 'danger'], true) ? $item['type'] : 'info';
?>
    <div class="alert <?= e($type) ?>" data-auto-close>
        <span><?= $type === 'success' ? '✓' : ($type === 'error' || $type === 'danger' ? '!' : 'i') ?></span>
        <div><?= e($item['message']) ?></div>
    </div>
<?php endforeach; ?>
