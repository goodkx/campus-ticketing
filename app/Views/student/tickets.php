<?php
use App\Core\View;

$passes = array_filter($registrations, function (array $row): bool {
    return pass_state($row) === '待入场';
});
?>
<div class="page-head">
    <div><h1>我的电子票</h1><p><?= count($passes) ?> 张待入场，共 <?= count($registrations) ?> 张电子票</p></div>
    <a class="btn primary" href="<?= e(url('/events')) ?>">发现活动 <?= icon('arrow') ?></a>
</div>
<?php if (!$registrations): ?>
    <div class="card empty"><strong>还没有电子票</strong>报名成功后，电子票会出现在这里。</div>
<?php else: ?>
    <div class="wallet">
        <?php foreach ($registrations as $registration): ?>
            <?php $state = pass_state($registration); $ticketUrl = '/student/tickets/' . (int) $registration['id']; ?>
            <article class="card wallet-pass">
                <div class="wallet-art"><?php View::partial('partials/cover', ['event' => $registration, 'thumbnail' => true]); ?></div>
                <div class="wallet-info">
                    <span class="badge <?= $state === '待入场' ? 'info' : ($state === '已签到' ? 'success' : 'muted') ?>"><?= e($state) ?></span>
                    <h2><a href="<?= e(url('/events/' . (int) $registration['event_id'])) ?>"><?= e($registration['title']) ?></a></h2>
                    <div><?= icon('date', 16) ?> <?= e(format_datetime($registration['start_time'], 'Y.m.d H:i')) ?></div>
                    <div><?= icon('pin', 16) ?> <?= e($registration['venue_name'] ?? '待定') ?></div>
                </div>
                <div class="wallet-actions">
                    <a class="btn <?= $state === '待入场' ? 'primary' : 'soft' ?>" href="<?= e(url($ticketUrl)) ?>"><?= icon('ticket') ?> 查看电子票</a>
                    <div>
                        <a href="<?= e(url($ticketUrl . '/download')) ?>">下载</a>
                        <?php if ($registration['status'] === 'registered' && strtotime($registration['start_time']) > time()): ?>
                            <form method="post" action="<?= e(url('/student/registrations/' . (int) $registration['id'] . '/cancel')) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" data-confirm="确定取消报名吗？取消后原票号将失效。">取消报名</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
