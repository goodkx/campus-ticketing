<?php
use App\Core\View;

$state = pass_state($registration);
$valid = $state === '待入场';
$used = $state === '已签到';
$ticketUrl = '/student/tickets/' . (int) $registration['id'];
?>
<div class="pass-page">
    <div class="pass-tools">
        <a class="more" href="<?= e(url('/student/tickets')) ?>"><?= icon('prev', 15) ?> 我的电子票</a>
        <a class="btn ghost sm" href="<?= e(url($ticketUrl . '/download')) ?>"><?= icon('ticket') ?> 下载电子票</a>
    </div>
    <article class="admission card">
        <header class="admission-art">
            <?php View::partial('partials/cover', ['event' => $registration]); ?>
            <div class="pass-brand"><?= icon('ticket', 23) ?> 校园票务 <span>ADMIT ONE</span></div>
            <div>
                <p><?= e($registration['category_name'] ?? '校园活动') ?>　/　个人入场凭证</p>
                <h1><?= e($registration['title']) ?></h1>
            </div>
        </header>
        <div class="pass-body">
            <dl class="pass-info">
                <div><dt><?= icon('date') ?> 活动时间</dt><dd><?= e(format_datetime($registration['start_time'], 'Y年n月j日 H:i')) ?> – <?= e(format_datetime($registration['end_time'], substr($registration['start_time'], 0, 10) === substr($registration['end_time'], 0, 10) ? 'H:i' : 'n月j日 H:i')) ?></dd></div>
                <div><dt><?= icon('pin') ?> 活动地点</dt><dd><?= e($registration['venue_name'] ?? '待定') ?><small><?= e($registration['venue_address'] ?? '') ?></small></dd></div>
                <div><dt><?= icon('people') ?> 持票人</dt><dd><?= e($registration['user_name']) ?> <small><?= e($registration['username']) ?></small></dd></div>
                <div><dt><?= icon('clock') ?> 报名时间</dt><dd><?= e(format_datetime($registration['registered_at'])) ?></dd></div>
            </dl>
            <div class="pass-stub">
                <?php if ($valid): ?>
                    <div class="watch" data-watch="<?= e(url($ticketUrl . '/status')) ?>" data-code="<?= e($registration['ticket_code']) ?>" role="status">待入场 · 等待验票</div>
                    <button class="show-code" type="button" aria-label="放大出示条形码" data-enlarge>
                        <img src="<?= e(url($ticketUrl . '/barcode')) ?>" alt="电子票条形码">
                    </button>
                    <div class="pass-actions">
                        <button class="btn soft sm" data-copy="<?= e($registration['ticket_code']) ?>" type="button">复制票号</button>
                        <button class="btn primary sm" type="button" data-enlarge>放大出示</button>
                    </div>
                    <a class="save-code" download="campus-ticket.png" href="<?= e(url($ticketUrl . '/barcode')) ?>">保存条形码图片</a>
                    <dialog class="big-code">
                        <form method="dialog"><button class="btn ghost sm">关闭</button></form>
                        <strong><?= e($registration['title']) ?></strong>
                        <img src="<?= e(url($ticketUrl . '/barcode')) ?>" alt="入场条形码">
                        <span>请向工作人员出示，验票后将自动更新</span>
                    </dialog>
                <?php else: ?>
                    <div class="stamp <?= $used ? 'used' : '' ?>"><?= icon($used ? 'check' : 'ticket', 35) ?><strong><?= e($state) ?></strong></div>
                    <p><?= $used ? '入场时间 ' . e(format_datetime($registration['checked_in_at'], 'm月d日 H:i:s')) : '该票当前无法用于入场' ?></p>
                <?php endif; ?>
                <div class="pass-number">票号 <code><?= e($registration['ticket_code']) ?></code></div>
            </div>
        </div>
    </article>
    <div class="pass-tools pass-bottom">
        <span>仅限本人使用，请勿转发票号或条形码。</span>
        <a class="more" href="<?= e(url('/events/' . (int) $registration['event_id'])) ?>">活动详情 <?= icon('next', 15) ?></a>
    </div>
</div>
<?php if ($valid): ?><script defer src="<?= e(asset('js/admission.js')) ?>"></script><?php endif; ?>
