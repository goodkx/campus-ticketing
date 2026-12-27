<?php
use App\Core\Auth;

$state = event_state($event);
$capacity = max(1, (int) $event['capacity']);
$registered = (int) $event['registered_count'];
$percent = min(100, (int) round($registered / $capacity * 100));
$eventStarted = strtotime($event['start_time']) < time();
$isOwner = Auth::check() && Auth::id() === (int) $event['organizer_id'];
$isAdmin = Auth::check() && Auth::is('admin');
$isStudent = Auth::check() && Auth::is('student');
$activeRegistration = $registration && in_array($registration['status'], ['registered', 'checked_in'], true);
?>
<div class="split">
    <article>
        <div class="card" style="overflow:hidden;">
            <div class="detail-pic"><?php \App\Core\View::partial('partials/cover', ['event' => $event]); ?></div>
            <div class="card-body">
                <div class="flex items-center gap-1 wrap">
                    <span class="badge" style="color:<?= e($event['category_color'] ?? '#3559e6') ?>;background:<?= e(($event['category_color'] ?? '#3559e6') . '18') ?>;">
                        <?= e($event['category_name'] ?? '未分类') ?>
                    </span>
                    <span class="badge <?= status_class($event['status']) ?>"><?= e($event['status'] === 'published' ? $state : status_text($event['status'], 'event')) ?></span>
                    <span class="badge muted">浏览 <?= (int) $event['view_count'] ?></span>
                </div>
                <h1 class="detail-title"><?= e($event['title']) ?></h1>
                <div class="detail-meta">
                    <span><?= icon('date') ?> <?= e(format_datetime($event['start_time'])) ?> - <?= e(format_datetime($event['end_time'], 'H:i')) ?></span>
                    <span><?= icon('pin') ?> <?= e($event['venue_name'] ?? '待定') ?></span>
                    <span><?= icon('people') ?> <?= e($event['organizer_name'] ?? '主办方') ?></span>
                </div>
                <div class="prose mt-3">
                    <?= nl2br(e($event['description'])) ?>
                </div>
            </div>
        </div>

        <section class="card mt-3">
            <div class="card-head">
                <h3>活动评价</h3>
                <span class="rating"><?= $rating > 0 ? str_repeat('★', (int) round($rating)) : '暂无评分' ?> <span class="text-muted" style="letter-spacing:0;"><?= $rating > 0 ? $rating . ' 分' : '' ?></span></span>
            </div>
            <div class="card-body">
                <?php if ($isStudent && $activeRegistration && !$hasFeedback): ?>
                    <form method="post" action="<?= e(url('/student/events/' . (int) $event['id'] . '/feedback')) ?>" class="mb-3">
                        <?= csrf_field() ?>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="rating">你的评分</label>
                                <select id="rating" name="rating" required>
                                    <option value="5">5 分 · 非常满意</option>
                                    <option value="4">4 分 · 满意</option>
                                    <option value="3">3 分 · 一般</option>
                                    <option value="2">2 分 · 不太满意</option>
                                    <option value="1">1 分 · 不满意</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="content">评价内容</label>
                                <input id="content" type="text" name="content" placeholder="用一句话说说你的感受" required>
                            </div>
                        </div>
                        <button class="btn soft" type="submit">提交评价</button>
                    </form>
                <?php elseif ($isStudent && $activeRegistration && $hasFeedback): ?>
                    <div class="alert info mb-3">你已经评价过该活动，感谢你的反馈。</div>
                <?php endif; ?>

                <?php if (!$feedbacks): ?>
                    <div class="empty" style="padding:26px 10px;"><strong>还没有评价</strong>活动结束后欢迎留下真实感受。</div>
                <?php else: ?>
                    <div class="grid" style="gap:14px;">
                        <?php foreach ($feedbacks as $feedback): ?>
                            <div style="padding-bottom:14px;border-bottom:1px solid var(--line);">
                                <div class="flex items-center justify-between gap-2 wrap">
                                    <strong><?= e(mask_name($feedback['real_name'])) ?></strong>
                                    <span class="rating"><?= str_repeat('★', (int) $feedback['rating']) ?></span>
                                </div>
                                <p style="margin:7px 0 0;"><?= e($feedback['content']) ?></p>
                                <div class="text-muted" style="font-size:12px;margin-top:5px;"><?= e(format_datetime($feedback['created_at'])) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </article>

    <aside>
        <div class="card sidebar-card">
            <h3 style="margin:0 0 18px;">报名信息</h3>
            <div class="info-list">
                <div class="info-item"><span class="ico"><?= icon('date') ?></span><div><small>活动时间</small><strong><?= e(format_datetime($event['start_time'])) ?></strong></div></div>
                <div class="info-item"><span class="ico"><?= icon('pin') ?></span><div><small>活动地点</small><strong><?= e($event['venue_name'] ?? '待定') ?></strong><span class="text-muted" style="font-size:12px;"><?= e($event['venue_address'] ?? '') ?></span></div></div>
                <div class="info-item"><span class="ico"><?= icon('clock') ?></span><div><small>报名截止</small><strong><?= e(format_datetime($event['registration_deadline'])) ?></strong></div></div>
                <div class="info-item"><span class="ico"><?= icon('people') ?></span><div><small>主办方</small><strong><?= e($event['organizer_name'] ?? '—') ?></strong></div></div>
            </div>

            <div class="mt-3">
                <div class="flex items-center justify-between" style="font-size:12px;color:#667085;margin-bottom:7px;">
                    <span>报名进度</span>
                    <span><?= $registered ?> / <?= $capacity ?></span>
                </div>
                <div class="progress <?= $percent >= 100 ? 'danger' : ($percent >= 80 ? 'warning' : '') ?>"><span style="width:<?= $percent ?>%"></span></div>
            </div>

            <div class="mt-3">
                <?php if (!$isStudent): ?>
                    <?php if (!Auth::check() && $state !== '报名中'): ?>
                        <button class="btn block" disabled><?= e($state) ?></button>
                    <?php elseif (!Auth::check()): ?>
                        <a class="btn primary block" href="<?= e(url('/login?next=' . urlencode('/events/' . (int) $event['id']))) ?>">登录后报名</a>
                    <?php endif; ?>
                    <?php if ($isOwner): ?>
                        <a class="btn primary block" href="<?= e(url('/organizer/events/' . (int) $event['id'] . '/edit')) ?>">管理该活动</a>
                        <a class="btn ghost block mt-1" href="<?= e(url('/organizer/events/' . (int) $event['id'] . '/checkin')) ?>">现场签到</a>
                    <?php elseif ($isAdmin): ?>
                        <a class="btn primary block" href="<?= e(url('/admin/events')) ?>">进入活动审核</a>
                    <?php endif; ?>
                <?php else: ?>
                    <?php if ($activeRegistration): ?>
                        <div class="alert success" style="margin-bottom:12px;">你已报名，状态：<?= e(status_text($registration['status'], 'registration')) ?></div>
                        <a class="btn primary block" href="<?= e(url('/student/tickets/' . (int) $registration['id'])) ?>">查看电子票</a>
                        <?php if ($registration['status'] === 'registered' && !$eventStarted): ?>
                            <form method="post" action="<?= e(url('/student/registrations/' . (int) $registration['id'] . '/cancel')) ?>" class="mt-1">
                                <?= csrf_field() ?>
                                <button class="btn ghost block" type="submit" data-confirm="确定取消报名吗？名额将释放给其他同学。">取消报名</button>
                            </form>
                        <?php endif; ?>
                    <?php elseif ($state !== '报名中'): ?>
                        <button class="btn block" disabled><?= e($state) ?></button>
                    <?php else: ?>
                        <form method="post" action="<?= e(url('/student/events/' . (int) $event['id'] . '/register')) ?>">
                            <?= csrf_field() ?>
                            <button class="btn primary block" type="submit">立即报名</button>
                        </form>
                        <p class="text-muted text-center mt-1" style="font-size:12px;">报名成功后自动生成电子票</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($isOwner || $isAdmin): ?>
            <div class="card sidebar-card mt-2">
                <h3 style="margin:0 0 10px;font-size:15px;">管理提示</h3>
                <p class="text-muted" style="margin:0;font-size:13px;">
                    当前活动状态为「<?= e(status_text($event['status'], 'event')) ?>」。
                    <?php if ($event['status'] === 'draft'): ?>请编辑完善后提交审核。<?php endif; ?>
                    <?php if ($event['status'] === 'rejected'): ?>驳回原因：<?= e($event['reject_reason'] ?? '—') ?><?php endif; ?>
                </p>
            </div>
        <?php endif; ?>
    </aside>
</div>
