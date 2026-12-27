<div class="page-head">
    <div>
        <span class="badge danger">系统后台</span>
        <h1 style="margin-top:10px;">活动场地</h1>
        <p>维护可预约的校内活动场地与容量。</p>
    </div>
</div>

<div class="split">
    <section class="card">
        <div class="card-head"><h3>场地列表</h3><span class="text-muted" style="font-size:12px;">共 <?= count($venues) ?> 个</span></div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>名称</th><th>地址</th><th>容量</th><th>状态</th><th>活动数</th><th>操作</th></tr></thead>
                <tbody>
                <?php foreach ($venues as $venue): ?>
                    <tr>
                        <td colspan="6" style="padding:0;">
                            <form method="post" action="<?= e(url('/admin/venues/' . (int) $venue['id'])) ?>" class="flex items-center gap-1 wrap" style="padding:10px 14px;">
                                <?= csrf_field() ?>
                                <input type="text" name="name" value="<?= e($venue['name']) ?>" style="width:130px;padding:6px 8px;">
                                <input type="text" name="address" value="<?= e($venue['address']) ?>" style="width:180px;padding:6px 8px;">
                                <input type="number" name="capacity" value="<?= (int) $venue['capacity'] ?>" style="width:80px;padding:6px 8px;">
                                <select name="status" style="width:90px;padding:6px 8px;">
                                    <option value="1" <?= (int) $venue['status'] === 1 ? 'selected' : '' ?>>启用</option>
                                    <option value="0" <?= (int) $venue['status'] === 0 ? 'selected' : '' ?>>停用</option>
                                </select>
                                <span class="badge muted"><?= (int) $venue['event_count'] ?> 场</span>
                                <button class="btn soft sm" type="submit">保存</button>
                                <button class="btn danger sm" type="submit" formaction="<?= e(url('/admin/venues/' . (int) $venue['id'] . '/delete')) ?>" data-confirm="确定删除该场地吗？">删除</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <aside class="card card-pad">
        <h3 style="margin:0 0 16px;font-size:16px;">新增场地</h3>
        <form method="post" action="<?= e(url('/admin/venues')) ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="name">场地名称</label>
                <input id="name" type="text" name="name" placeholder="例如：大学生活动中心" required>
            </div>
            <div class="form-group">
                <label for="address">场地地址</label>
                <input id="address" type="text" name="address" placeholder="例如：综合楼一层" required>
            </div>
            <div class="form-group">
                <label for="capacity">容纳人数</label>
                <input id="capacity" type="number" name="capacity" min="1" value="100" required>
            </div>
            <button class="btn primary block" type="submit">添加场地</button>
        </form>
    </aside>
</div>
