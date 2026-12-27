<?php
$formId = bin2hex(random_bytes(16));
$imageUrl = url('/captcha?id=' . $formId);
?>
<input type="hidden" name="captcha_id" value="<?= e($formId) ?>">
<label for="captcha">验证码</label>
<div class="captcha-row">
    <input id="captcha" type="text" name="captcha" placeholder="输入右图字符" maxlength="4" minlength="4" autocomplete="off" required>
    <img src="<?= e($imageUrl) ?>" alt="验证码" data-captcha="<?= e($imageUrl) ?>" title="点击换一张">
</div>
<div class="form-help">不区分大小写，5 分钟内有效。看不清可点击图片换一张。</div>
