<div class="page-head">
    <div>
        <span class="badge danger">系统后台</span>
        <h1 style="margin-top:10px;">审计日志</h1>
        <p>记录登录、报名、审核、导出等关键操作，便于追踪问题。</p>
    </div>
</div>

<div class="card">
    <?php if (!$logs): ?>
        <div class="empty">暂无日志。</div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>时间</th><th>操作人</th><th>动作</th><th>对象</th><th>详情</th><th>IP</th></tr></thead>
                <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= e(format_datetime($log['created_at'], 'Y-m-d H:i:s')) ?></td>
                        <td><div class="table-title"><?= e($log['real_name'] ?? '系统') ?></div><div class="table-sub"><?= e($log['username'] ?? '') ?></div></td>
                        <td><span class="badge muted"><?= e($log['action']) ?></span></td>
                        <td><?= e(($log['target_type'] ?? '') . ($log['target_id'] ? ' #' . (int) $log['target_id'] : '')) ?></td>
                        <td><?= e(str_limit((string) ($log['detail'] ?? ''), 80)) ?></td>
                        <td><?= e($log['ip'] ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php \App\Core\View::partial('partials/pagination', ['pagination' => $pagination, 'paginationBase' => '/admin/audit']); ?>
