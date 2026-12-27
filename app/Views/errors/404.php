<div class="card card-pad text-center" style="max-width:620px;margin:60px auto;">
    <div style="font-size:64px;font-weight:800;color:#c9d4f7;line-height:1;">404</div>
    <h1 style="margin:10px 0 8px;">页面走丢了</h1>
    <p class="text-muted"><?= e($message ?? '你访问的页面不存在，或活动已经下线。') ?></p>
    <a class="btn primary mt-2" href="<?= e(url('/')) ?>">返回首页</a>
</div>
