(function () {
    'use strict';

    const watch = document.querySelector('[data-watch]');
    if (watch) {
        const dialog = document.querySelector('.big-code');
        document.querySelectorAll('[data-enlarge]').forEach(function (button) {
            button.addEventListener('click', function () { dialog.showModal(); });
        });
        const copy = document.querySelector('[data-copy]');
        copy.addEventListener('click', async function () {
            try {
                await navigator.clipboard.writeText(copy.dataset.copy);
                copy.textContent = '已复制';
                setTimeout(function () { copy.textContent = '复制票号'; }, 1800);
            } catch (error) {
                window.prompt('复制下方票号', copy.dataset.copy);
            }
        });
        let timer;
        let pending = false;
        async function refresh() {
            clearTimeout(timer);
            if (document.hidden || pending) return;
            pending = true;
            const request = new AbortController();
            const timeout = setTimeout(function () { request.abort(); }, 7000);
            try {
                const response = await fetch(watch.dataset.watch, {cache: 'no-store', signal: request.signal});
                if (response.redirected || [401, 403, 404].includes(response.status)) {
                    location.reload();
                    return;
                }
                if (!response.ok) throw new Error('status unavailable');
                const ticket = await response.json();
                if (ticket.state !== '待入场' || ticket.code !== watch.dataset.code) {
                    location.reload();
                    return;
                }
                watch.textContent = '待入场 · 等待验票';
                watch.classList.remove('offline');
            } catch (error) {
                watch.textContent = '状态同步中断，正在重试';
                watch.classList.add('offline');
            } finally {
                clearTimeout(timeout);
                pending = false;
            }
            timer = setTimeout(refresh, 3000);
        }
        document.addEventListener('visibilitychange', refresh);
        window.addEventListener('pageshow', refresh);
    }

    const picker = document.getElementById('scan-file');
    if (!picker) return;
    const input = document.getElementById('ticket_code');
    const message = document.querySelector('.read-result');
    const patterns = JSON.parse(picker.dataset.patterns);
    const alphabet = {};
    for (const symbol of Object.keys(patterns)) {
        const widths = patterns[symbol].match(/1+|0+/g).map(function (run) { return run.length; });
        alphabet[widths.join('')] = symbol;
    }

    function readLine(pixels, offset, width) {
        const runs = [0];
        for (let column = 0; column < width; column++) {
            const position = offset + column * 4;
            const dark = pixels[position] + pixels[position + 1] + pixels[position + 2] < 390;
            if ((runs.length % 2 === 1) === dark) runs.push(0);
            runs[runs.length - 1]++;
        }
        const symbols = 19;
        for (let start = 1; start + symbols * 10 <= runs.length; start += 2) {
            const unit = runs.slice(start, start + 9).reduce(function (sum, run) { return sum + run; }, 0) / 12;
            if (unit < 0.9 || runs[start - 1] < unit * 5) continue;
            let result = '';
            for (let index = 0; index < symbols; index++) {
                const first = start + 10 * index;
                const key = runs.slice(first, first + 9).map(function (run) {
                    return run > unit * 1.5 ? 2 : 1;
                }).join('');
                const symbol = alphabet[key];
                if (!symbol || (index === 0 && symbol !== '*')) break;
                result += symbol;
            }
            if (/^\*T\d{8}[A-Z0-9]{8}\*$/.test(result)) return result.slice(1, -1);
        }
        return '';
    }

    async function readImage(file) {
        if (!file || file.size > 10 * 1024 * 1024 || !/^image\/(png|jpeg|webp)$/.test(file.type)) {
            throw new Error('请选择不超过 10 MB 的 PNG、JPEG 或 WebP 图片。');
        }
        const image = await createImageBitmap(file);
        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d', {willReadFrequently: true});
        try {
            if (image.width * image.height > 16000000) throw new Error('图片尺寸过大，请裁剪条形码区域后重试。');
            canvas.width = image.width;
            canvas.height = image.height;
            context.fillStyle = 'white';
            context.fillRect(0, 0, canvas.width, canvas.height);
            context.drawImage(image, 0, 0);
        } finally {
            image.close();
        }
        const pixels = context.getImageData(0, 0, canvas.width, canvas.height).data;
        const step = Math.max(1, Math.floor(canvas.height / 150));
        for (let row = 0; row < canvas.height; row += step) {
            const code = readLine(pixels, row * canvas.width * 4, canvas.width);
            if (code) return code;
        }
        throw new Error('未识别到完整条码。请使用“保存条形码图片”得到的原图，或手动输入票号。');
    }

    picker.addEventListener('change', async function () {
        if (!picker.files.length) return;
        input.value = '';
        picker.disabled = true;
        input.readOnly = true;
        const confirm = picker.form.querySelector('button[type=submit]');
        confirm.disabled = true;
        message.textContent = '正在读取条形码…';
        try {
            input.value = await readImage(picker.files[0]);
            message.textContent = '已读取票号，请核对后点击“确认签到”。';
        } catch (error) {
            message.textContent = error.name === 'Error' ? error.message : '无法读取图片，请尝试原图或手动输入。';
        } finally {
            picker.value = '';
            picker.disabled = false;
            input.readOnly = false;
            confirm.disabled = false;
            input.focus();
        }
    });
})();
