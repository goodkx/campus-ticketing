<?php $state = event_state($event); ?>
<a class="card listing" href="<?= e(url('/events/' . (int) $event['id'])) ?>">
    <div class="listing-pic">
        <?php \App\Core\View::partial('partials/cover', ['event' => $event, 'thumbnail' => true]); ?>
        <span class="availability <?= $state === '报名中' ? 'open' : '' ?>"><?= e($state) ?></span>
    </div>
    <div class="listing-text">
        <h3><?= e($event['title']) ?></h3>
        <div><?= icon('date', 16) ?><?= e(format_datetime($event['start_time'], 'Y.m.d H:i')) ?></div>
        <div><?= icon('pin', 16) ?><?= e($event['venue_name'] ?? '地点待定') ?></div>
    </div>
    <div class="listing-foot">
        <span><?= e($event['category_name'] ?? '其他活动') ?></span>
        <span><?= icon('people', 16) ?><?= (int) $event['registered_count'] ?> / <?= (int) $event['capacity'] ?> 人</span>
    </div>
</a>
