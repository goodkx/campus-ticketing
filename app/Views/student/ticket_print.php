<?php
use App\Core\Barcode;

$state = pass_state($registration);
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <title>电子票 <?= e($registration['ticket_code']) ?></title>
    <style>
        body{font-family:"Microsoft YaHei",Arial,sans-serif;background:#f5f7fb;color:#172033;padding:30px;}
        .ticket{max-width:760px;margin:0 auto;background:#fff;border:1px solid #e4e9f2;border-radius:18px;overflow:hidden;}
        .top{padding:26px 30px;color:#fff;background:linear-gradient(120deg,#2442b8,#3559e6 55%,#6d5dfc);}
        .top h1{margin:8px 0 5px;font-size:24px;}
        .top p{margin:0;color:rgba(255,255,255,.8);}
        .body{display:grid;grid-template-columns:1fr 280px;gap:26px;padding:28px 30px;}
        .label{color:#667085;font-size:12px;}
        .value{font-weight:700;margin-bottom:12px;}
        .code{font-family:Consolas,monospace;font-size:18px;font-weight:800;letter-spacing:1.4px;color:#3559e6;word-break:break-all;margin:8px 0;}
        .barcode{width:100%;max-width:300px;display:block;margin:10px auto;}
        .note{margin-top:18px;padding:12px 14px;border-radius:10px;background:#fff5e5;color:#8a5208;font-size:12px;}
        @media print{body{background:#fff;padding:0}.ticket{border:0;border-radius:0}}
    </style>
</head>
<body>
<div class="ticket">
    <div class="top">
        <div style="font-size:12px;letter-spacing:2px;">CAMPUS TICKET</div>
        <h1><?= e($registration['title']) ?></h1>
        <p><?= e(format_datetime($registration['start_time'])) ?> · <?= e($registration['venue_name'] ?? '待定') ?></p>
    </div>
    <div class="body">
        <div>
            <div class="label">持票人</div>
            <div class="value"><?= e($registration['user_name']) ?>（<?= e($registration['username']) ?>）</div>
            <div class="label">活动时间</div>
            <div class="value"><?= e(format_datetime($registration['start_time'])) ?> - <?= e(format_datetime($registration['end_time'], 'H:i')) ?></div>
            <div class="label">活动地点</div>
            <div class="value"><?= e($registration['venue_name'] ?? '待定') ?> <?= e($registration['venue_address'] ?? '') ?></div>
            <div class="label">报名时间</div>
            <div class="value"><?= e(format_datetime($registration['registered_at'])) ?></div>
            <div class="label">票状态</div>
            <div class="value"><?= e($state) ?></div>
            <div class="note">此为下载时的记录，入场资格以现场在线核验结果为准。本票仅限本人使用。</div>
        </div>
        <div style="border-left:1px dashed #cfd7e6;padding-left:24px;text-align:center;">
            <div class="label">TICKET NO.</div>
            <div class="code"><?= e($registration['ticket_code']) ?></div>
            <?php if ($state === '待入场'): ?>
                <img class="barcode" src="<?= e(Barcode::dataUri((string) $registration['ticket_code'])) ?>" alt="电子票条形码">
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
