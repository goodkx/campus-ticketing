<h2>欢迎回来</h2>
<p>登录后即可报名活动、查看电子票或进入管理后台。</p>
<div class="card">
    <form method="post" action="<?= e(url('/login')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e($next ?? '') ?>">
        <div class="form-group">
            <label for="login">用户名 / 学号</label>
            <input id="login" type="text" name="login" value="<?= e(old('login', $remembered ?? '')) ?>" placeholder="请输入用户名或学号" autocomplete="username" required>
        </div>
        <div class="form-group">
            <label for="password">密码</label>
            <input id="password" type="password" name="password" placeholder="请输入密码" autocomplete="current-password" required>
        </div>
        <div class="form-group">
            <?php \App\Core\View::partial('partials/captcha'); ?>
        </div>
        <div class="flex items-center justify-between gap-2 wrap">
            <label class="checkbox"><input type="checkbox" name="remember" value="1" <?= !empty($remembered) ? 'checked' : '' ?>> 记住用户名</label>
            <a href="<?= e(url('/register')) ?>" style="font-size:13px;">还没有账号？去注册</a>
        </div>
        <button class="btn primary block mt-2" type="submit">登录系统</button>
    </form>
</div>
