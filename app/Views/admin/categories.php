<div class="page-head">
    <div>
        <span class="badge danger">系统后台</span>
        <h1 style="margin-top:10px;">活动分类</h1>
        <p>分类会显示在活动广场筛选器与活动卡片上。</p>
    </div>
</div>

<div class="split">
    <section class="card">
        <div class="card-head"><h3>分类列表</h3><span class="text-muted" style="font-size:12px;">共 <?= count($categories) ?> 个</span></div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>名称</th><th>颜色</th><th>排序</th><th>状态</th><th>活动数</th><th>操作</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td colspan="6" style="padding:0;">
                            <form method="post" action="<?= e(url('/admin/categories/' . (int) $category['id'])) ?>" class="flex items-center gap-1 wrap" style="padding:10px 14px;">
                                <?= csrf_field() ?>
                                <input type="text" name="name" value="<?= e($category['name']) ?>" style="width:130px;padding:6px 8px;">
                                <input type="color" name="color" value="<?= e($category['color']) ?>" style="width:44px;height:34px;padding:2px;border:1px solid var(--line);border-radius:8px;background:#fff;">
                                <input type="number" name="sort_order" value="<?= (int) $category['sort_order'] ?>" style="width:70px;padding:6px 8px;">
                                <select name="status" style="width:90px;padding:6px 8px;">
                                    <option value="1" <?= (int) $category['status'] === 1 ? 'selected' : '' ?>>启用</option>
                                    <option value="0" <?= (int) $category['status'] === 0 ? 'selected' : '' ?>>停用</option>
                                </select>
                                <span class="badge muted"><?= (int) $category['event_count'] ?> 场</span>
                                <button class="btn soft sm" type="submit">保存</button>
                                <button class="btn danger sm" type="submit" formaction="<?= e(url('/admin/categories/' . (int) $category['id'] . '/delete')) ?>" data-confirm="确定删除该分类吗？">删除</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <aside class="card card-pad">
        <h3 style="margin:0 0 16px;font-size:16px;">新增分类</h3>
        <form method="post" action="<?= e(url('/admin/categories')) ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="name">分类名称</label>
                <input id="name" type="text" name="name" placeholder="例如：学术讲座" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="color">主题色</label>
                    <input id="color" type="color" name="color" value="#3559e6" style="height:40px;padding:3px;">
                </div>
                <div class="form-group">
                    <label for="sort_order">排序</label>
                    <input id="sort_order" type="number" name="sort_order" value="0">
                </div>
            </div>
            <button class="btn primary block" type="submit">添加分类</button>
        </form>
    </aside>
</div>
