<h2>创建学生账号</h2>
<p>注册后可以报名活动、生成电子票并查看活动记录。</p>
<div class="card">
    <form method="post" action="<?= e(url('/register')) ?>">
        <?= csrf_field() ?>
        <div class="form-row">
            <div class="form-group">
                <label for="username">用户名</label>
                <input id="username" type="text" name="username" value="<?= e(old('username')) ?>" placeholder="3-20 位字母、数字或下划线" required>
            </div>
            <div class="form-group">
                <label for="real_name">真实姓名</label>
                <input id="real_name" type="text" name="real_name" value="<?= e(old('real_name')) ?>" placeholder="请输入真实姓名" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="student_no">学号</label>
                <input id="student_no" type="text" name="student_no" value="<?= e(old('student_no')) ?>" placeholder="8-12 位数字" required>
            </div>
            <div class="form-group">
                <label for="phone">手机号</label>
                <input id="phone" type="tel" name="phone" value="<?= e(old('phone')) ?>" placeholder="用于活动联系" required>
            </div>
        </div>
        <div class="form-group">
            <label for="email">邮箱（选填）</label>
            <input id="email" type="email" name="email" value="<?= e(old('email')) ?>" placeholder="example@campus.edu.cn">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="password">密码</label>
                <input id="password" type="password" name="password" placeholder="至少 6 位" required>
            </div>
            <div class="form-group">
                <label for="password_confirm">确认密码</label>
                <input id="password_confirm" type="password" name="password_confirm" placeholder="再次输入密码" required>
            </div>
        </div>
        <div class="form-group">
            <?php \App\Core\View::partial('partials/captcha'); ?>
        </div>
        <button class="btn primary block" type="submit">注册并登录</button>
    </form>
</div>
<p class="text-muted mt-2" style="font-size:13px;">已有账号？<a href="<?= e(url('/login')) ?>">返回登录</a></p>
