<div class="page-head">
    <div>
        <span class="badge info">学生中心</span>
        <h1 style="margin-top:10px;">个人资料</h1>
        <p>完善联系方式，方便主办方在活动变动时联系你。</p>
    </div>
</div>

<div class="split">
    <section class="card card-pad">
        <h2 style="margin:0 0 18px;font-size:18px;">基本信息</h2>
        <form method="post" action="<?= e(url('/student/profile')) ?>">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group">
                    <label>用户名</label>
                    <input type="text" value="<?= e($user['username']) ?>" disabled>
                </div>
                <div class="form-group">
                    <label>角色</label>
                    <input type="text" value="<?= e(role_name($user['role'])) ?>" disabled>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="real_name">真实姓名</label>
                    <input id="real_name" type="text" name="real_name" value="<?= e(old('real_name', $user['real_name'])) ?>" required>
                </div>
                <div class="form-group">
                    <label for="student_no">学号</label>
                    <input id="student_no" type="text" name="student_no" value="<?= e(old('student_no', $user['student_no'] ?? '')) ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="phone">手机号</label>
                    <input id="phone" type="tel" name="phone" value="<?= e(old('phone', $user['phone'] ?? '')) ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">邮箱</label>
                    <input id="email" type="email" name="email" value="<?= e(old('email', $user['email'] ?? '')) ?>">
                </div>
            </div>
            <button class="btn primary" type="submit">保存资料</button>
        </form>
    </section>

    <aside class="card card-pad text-center">
        <?php if (!empty($user['avatar'])): ?>
            <img class="avatar avatar-lg" style="margin:0 auto 14px;" src="<?= e(upload_url($user['avatar'])) ?>" alt="头像">
        <?php else: ?>
            <div class="avatar avatar-lg" style="margin:0 auto 14px;display:grid;place-items:center;font-size:34px;font-weight:800;color:#fff;background:linear-gradient(135deg,#3559e6,#6d5dfc);">
                <?= e(mb_substr($user['real_name'], 0, 1)) ?>
            </div>
        <?php endif; ?>
        <h3 style="margin:0 0 4px;"><?= e($user['real_name']) ?></h3>
        <p class="text-muted" style="margin:0 0 16px;"><?= e($user['student_no'] ?? '') ?></p>
        <form method="post" action="<?= e(url('/student/profile/avatar')) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="file" name="avatar" accept="image/*" required>
            <button class="btn ghost block mt-2" type="submit">上传新头像</button>
        </form>
        <p class="text-muted mt-2" style="font-size:12px;">支持 jpg / png / gif / webp，不超过 2MB。</p>
    </aside>
</div>
