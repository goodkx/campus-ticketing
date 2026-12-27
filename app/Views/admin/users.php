<div class="page-head">
    <div>
        <span class="badge danger">系统后台</span>
        <h1 style="margin-top:10px;">用户管理</h1>
        <p>管理学生、主办方与管理员账号，停用后无法登录。</p>
    </div>
</div>

<form class="card filters" method="get" action="<?= e(url('/admin/users')) ?>">
    <input class="grow" type="search" name="keyword" placeholder="用户名 / 姓名 / 学号……" value="<?= e($keyword) ?>">
    <select name="role">
        <option value="">全部角色</option>
        <option value="student" <?= $role === 'student' ? 'selected' : '' ?>>学生</option>
        <option value="organizer" <?= $role === 'organizer' ? 'selected' : '' ?>>活动主办方</option>
        <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>系统管理员</option>
    </select>
    <button class="btn primary" type="submit">筛选</button>
    <a class="btn ghost" href="<?= e(url('/admin/users')) ?>">重置</a>
</form>

<div class="card mt-3">
    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>用户</th><th>学号 / 联系方式</th><th>角色</th><th>状态</th><th>最近登录</th><th>操作</th></tr></thead>
            <tbody>
            <?php foreach ($users as $item): ?>
                <tr>
                    <td><div class="table-title"><?= e($item['real_name']) ?></div><div class="table-sub"><?= e($item['username']) ?> · ID <?= (int) $item['id'] ?></div></td>
                    <td><div><?= e($item['student_no'] ?? '—') ?></div><div class="table-sub"><?= e($item['phone'] ?? '—') ?></div></td>
                    <td>
                        <form method="post" action="<?= e(url('/admin/users/' . (int) $item['id'] . '/role')) ?>" class="flex gap-1">
                            <?= csrf_field() ?>
                            <select name="role" style="width:120px;padding:5px 8px;font-size:12px;">
                                <option value="student" <?= $item['role'] === 'student' ? 'selected' : '' ?>>学生</option>
                                <option value="organizer" <?= $item['role'] === 'organizer' ? 'selected' : '' ?>>主办方</option>
                                <option value="admin" <?= $item['role'] === 'admin' ? 'selected' : '' ?>>管理员</option>
                            </select>
                            <button class="btn soft sm" type="submit">保存</button>
                        </form>
                    </td>
                    <td><span class="badge <?= (int) $item['status'] === 1 ? 'success' : 'muted' ?>"><?= (int) $item['status'] === 1 ? '正常' : '已停用' ?></span></td>
                    <td><?= e(format_datetime($item['last_login_at'])) ?></td>
                    <td>
                        <form method="post" action="<?= e(url('/admin/users/' . (int) $item['id'] . '/status')) ?>">
                            <?= csrf_field() ?>
                            <button class="btn <?= (int) $item['status'] === 1 ? 'danger' : 'success' ?> sm" type="submit" data-confirm="确定切换该用户的启用状态吗？">
                                <?= (int) $item['status'] === 1 ? '停用' : '启用' ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php \App\Core\View::partial('partials/pagination', ['pagination' => $pagination, 'paginationBase' => '/admin/users']); ?>
