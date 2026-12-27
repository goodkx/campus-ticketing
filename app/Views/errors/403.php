<div class="card card-pad text-center" style="max-width:620px;margin:60px auto;">
    <div style="font-size:64px;font-weight:800;color:#f3c3ce;line-height:1;">403</div>
    <h1 style="margin:10px 0 8px;">没有访问权限</h1>
    <p class="text-muted"><?= e($message ?? '当前账号无权访问该页面。') ?></p>
    <a class="btn primary mt-2" href="<?= e(url('/')) ?>">返回首页</a>
</div>
