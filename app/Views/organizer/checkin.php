<?php
use App\Core\Barcode;
use App\Core\View;

$total = $stats['registered'] + $stats['checked_in'];
$rate = $total ? round(100 * $stats['checked_in'] / $total) : 0;
$path = '/organizer/events/' . (int) $event['id'];
$closed = $event['status'] !== 'published' || strtotime($event['end_time']) <= time();
?>
<div class="pass-tools">
    <a class="more" href="<?= e(url('/organizer/events')) ?>"><?= icon('prev', 15) ?> 活动管理</a>
    <a class="btn ghost sm" href="<?= e(url($path . '/registrations')) ?>"><?= icon('people') ?> 报名名单</a>
</div>
<header class="gate-banner">
    <?php View::partial('partials/cover', ['event' => $event]); ?>
    <div>
        <div class="pass-brand"><?= icon('ticket', 22) ?> 现场签到 <span>CHECK-IN</span></div>
        <h1><?= e($event['title']) ?></h1>
        <div class="slide-meta">
            <span><?= icon('date') ?> <?= e(format_datetime($event['start_time'])) ?></span>
            <span><?= icon('pin') ?> <?= e($event['venue_name'] ?? '地点待定') ?></span>
        </div>
    </div>
    <div class="gate-progress">
        <div><span>入场进度</span><strong><?= $rate ?>%</strong></div>
        <progress aria-label="入场进度" value="<?= $stats['checked_in'] ?>" max="<?= max(1, $total) ?>"></progress>
        <div><span>已签到 <b><?= $stats['checked_in'] ?></b> 人</span><span>待签到 <b><?= $stats['registered'] ?></b> 人</span></div>
    </div>
</header>
<div class="gate-layout">
    <section class="card gate-desk">
        <h2>核验电子票</h2>
        <?php if ($closed): ?>
            <p>活动已结束或未发布，暂不开放签到。</p>
        <?php else: ?>
            <form method="post" action="<?= e(url($path . '/checkin')) ?>">
                <?= csrf_field() ?>
                <label class="scan-zone" for="scan-file">
                    <svg width="56" height="45" viewBox="0 0 56 45" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path d="M2 13V3h11m30 0h11v10M2 32v10h11m30 0h11V32M10 12v21m5-21v21m8-21v21m6-21v21m12-21v21m5-21v21"/>
                        <path d="M19 12v21m16-21v21" stroke-width="4"/>
                    </svg>
                    <strong>选择条形码图片</strong><span>在浏览器内识别，图片不会上传</span>
                    <input id="scan-file" type="file" accept="image/png,image/jpeg,image/webp" data-patterns="<?= e(json_encode(Barcode::patterns())) ?>">
                </label>
                <label for="ticket_code">电子票号</label>
                <div class="gate-input">
                    <input id="ticket_code" name="ticket_code" type="text" placeholder="扫描或手动输入票号" maxlength="40" autocomplete="off" spellcheck="false" required>
                    <button class="btn primary" type="submit"><?= icon('check') ?> 确认签到</button>
                </div>
                <div class="read-result" role="status">支持扫码枪输入。请核对票号后再确认签到。</div>
            </form>
        <?php endif; ?>
    </section>
    <section class="card arrivals">
        <div class="card-head"><h2>最近入场</h2><a class="more" href="<?= e(url($path . '/checkin')) ?>">刷新</a></div>
        <?php if (!$recent): ?>
            <div class="empty"><?= icon('people', 36) ?><strong>还没有人签到</strong>核验成功后，这里会显示最近五条记录。</div>
        <?php endif; ?>
        <?php foreach ($recent as $row): ?>
            <div class="arrival">
                <b><?= icon('check', 22) ?></b>
                <div><strong><?= e(mask_name($row['real_name'])) ?></strong><small>票号尾号 <?= e($row['suffix']) ?></small></div>
                <time><?= e(format_datetime($row['checked_in_at'], 'H:i:s')) ?></time>
            </div>
        <?php endforeach; ?>
    </section>
</div>
<script defer src="<?= e(asset('js/admission.js')) ?>"></script>
