/*
 * Draws the donor's certificate and Instagram story on <canvas>, and wires
 * the download / share / copy buttons on the donation thank-you page.
 * Data comes from window.CT_CERT (set by pages/donationThanks.blade.php).
 */
(function () {
    'use strict';

    var data = window.CT_CERT;
    if (!data) return;

    var C = {
        deep: '#1E3F7E', ink: '#0F2A57', leaf: '#85BF18', leaf2: '#73C643',
        sea: '#1FA3D1', cream: '#FBFAF4', muted: '#5C6F6B'
    };
    var FONT = '"Philosopher", Georgia, serif';

    function loadImage(src) {
        return new Promise(function (resolve) {
            if (!src) return resolve(null);
            var img = new Image();
            img.onload = function () { resolve(img); };
            img.onerror = function () { resolve(null); };
            img.src = src;
        });
    }

    function fontsReady() {
        if (!document.fonts || !document.fonts.load) return Promise.resolve();
        return Promise.all([
            document.fonts.load('700 64px "Philosopher"'),
            document.fonts.load('400 32px "Philosopher"'),
            document.fonts.load('italic 400 32px "Philosopher"')
        ]).catch(function () {});
    }

    // Shrink the font until the text fits the given width.
    function fitText(ctx, text, maxWidth, size, weight, style) {
        var s = size;
        do {
            ctx.font = (style || '') + ' ' + (weight || 400) + ' ' + s + 'px ' + FONT;
            s -= 2;
        } while (ctx.measureText(text).width > maxWidth && s > 18);
    }

    // Word-wrap text centred at x; returns the y after the last line.
    function wrapText(ctx, text, x, y, maxWidth, lineHeight, maxLines) {
        var words = String(text).split(/\s+/), line = '', lines = [];
        words.forEach(function (w) {
            var test = line ? line + ' ' + w : w;
            if (ctx.measureText(test).width > maxWidth && line) { lines.push(line); line = w; }
            else line = test;
        });
        if (line) lines.push(line);
        if (maxLines && lines.length > maxLines) {
            lines = lines.slice(0, maxLines);
            lines[maxLines - 1] = lines[maxLines - 1].replace(/\s*\S*$/, '') + '…';
        }
        lines.forEach(function (l, i) { ctx.fillText(l, x, y + i * lineHeight); });
        return y + lines.length * lineHeight;
    }

    // Logo-style wave band, reused on both images.
    function waves(ctx, w, h, y, height, alpha) {
        ctx.save();
        ctx.globalAlpha = alpha;
        ctx.fillStyle = C.sea;
        ctx.beginPath();
        ctx.moveTo(0, y + height * 0.45);
        ctx.bezierCurveTo(w * 0.25, y, w * 0.45, y + height * 0.9, w * 0.7, y + height * 0.5);
        ctx.bezierCurveTo(w * 0.85, y + height * 0.25, w * 0.95, y + height * 0.35, w, y + height * 0.3);
        ctx.lineTo(w, h); ctx.lineTo(0, h); ctx.closePath(); ctx.fill();
        ctx.globalAlpha = Math.min(1, alpha * 2.4);
        ctx.fillStyle = C.deep;
        ctx.beginPath();
        ctx.moveTo(0, y + height * 0.8);
        ctx.bezierCurveTo(w * 0.3, y + height * 0.35, w * 0.6, y + height * 1.05, w, y + height * 0.6);
        ctx.lineTo(w, h); ctx.lineTo(0, h); ctx.closePath(); ctx.fill();
        ctx.restore();
    }

    function drawCertificate(canvas, emblem) {
        var ctx = canvas.getContext('2d'), w = canvas.width, h = canvas.height;

        ctx.fillStyle = C.cream; ctx.fillRect(0, 0, w, h);

        // Double frame
        ctx.strokeStyle = C.deep; ctx.lineWidth = 10; ctx.strokeRect(40, 40, w - 80, h - 80);
        var g = ctx.createLinearGradient(0, 0, w, 0);
        g.addColorStop(0, C.leaf); g.addColorStop(0.5, C.leaf2); g.addColorStop(1, C.sea);
        ctx.strokeStyle = g; ctx.lineWidth = 4; ctx.strokeRect(64, 64, w - 128, h - 128);

        waves(ctx, w, h - 70, h - 250, 180, 0.12);

        // Watermark emblem
        if (emblem) {
            ctx.save(); ctx.globalAlpha = 0.06; ctx.drawImage(emblem, w / 2 - 330, h / 2 - 300, 660, 660); ctx.restore();
            ctx.drawImage(emblem, w / 2 - 55, 105, 110, 110);
        }

        ctx.textAlign = 'center'; ctx.fillStyle = C.deep;
        ctx.font = '400 30px ' + FONT;
        ctx.fillText('C O A S T E R R A', w / 2, 262);

        ctx.font = '700 78px ' + FONT;
        ctx.fillText('Certificate of Appreciation', w / 2, 370);

        ctx.fillStyle = C.muted; ctx.font = 'italic 400 32px ' + FONT;
        ctx.fillText('This certificate is proudly presented to', w / 2, 450);

        ctx.fillStyle = C.ink;
        fitText(ctx, data.name, w - 360, 96, 700);
        ctx.fillText(data.name, w / 2, 570);
        ctx.strokeStyle = C.leaf2; ctx.lineWidth = 3;
        ctx.beginPath(); ctx.moveTo(w / 2 - 360, 600); ctx.lineTo(w / 2 + 360, 600); ctx.stroke();

        ctx.fillStyle = C.muted; ctx.font = '400 32px ' + FONT;
        ctx.fillText('for generously supporting the campaign', w / 2, 665);
        ctx.fillStyle = C.deep; ctx.font = '700 44px ' + FONT;
        wrapText(ctx, '“' + data.campaign + '”', w / 2, 730, w - 420, 54, 2);

        ctx.fillStyle = C.muted; ctx.font = '400 28px ' + FONT;
        ctx.fillText('for resilient coasts and empowered coastal communities in Indonesia.', w / 2, 850);

        // Footer: date, seal, reference
        ctx.font = '400 26px ' + FONT; ctx.fillStyle = C.ink;
        ctx.textAlign = 'left';
        ctx.fillText(data.date, 170, 960);
        ctx.fillStyle = C.muted; ctx.fillText('Date', 170, 995);
        ctx.textAlign = 'right'; ctx.fillStyle = C.ink;
        ctx.fillText(data.reference, w - 170, 960);
        ctx.fillStyle = C.muted; ctx.fillText('Reference', w - 170, 995);

        ctx.textAlign = 'center';
        ctx.beginPath(); ctx.arc(w / 2, 960, 62, 0, Math.PI * 2);
        ctx.fillStyle = data.confirmed ? C.leaf2 : '#E9EFE8'; ctx.fill();
        ctx.lineWidth = 4; ctx.strokeStyle = C.deep; ctx.stroke();
        ctx.fillStyle = data.confirmed ? '#fff' : C.muted;
        ctx.font = '700 22px ' + FONT;
        ctx.fillText(data.confirmed ? 'VERIFIED' : 'PENDING', w / 2, 958);
        ctx.font = '400 16px ' + FONT;
        ctx.fillText('coasterra.co', w / 2, 984);
    }

    function coverImage(ctx, img, x, y, w, h) {
        var r = Math.max(w / img.width, h / img.height);
        var sw = w / r, sh = h / r;
        ctx.drawImage(img, (img.width - sw) / 2, (img.height - sh) / 2, sw, sh, x, y, w, h);
    }

    function roundRect(ctx, x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y); ctx.arcTo(x + w, y, x + w, y + h, r); ctx.arcTo(x + w, y + h, x, y + h, r);
        ctx.arcTo(x, y + h, x, y, r); ctx.arcTo(x, y, x + w, y, r); ctx.closePath();
    }

    function drawStory(canvas, emblem, photo) {
        var ctx = canvas.getContext('2d'), w = canvas.width, h = canvas.height;

        var bg = ctx.createLinearGradient(0, 0, 0, h);
        bg.addColorStop(0, '#0F2A57'); bg.addColorStop(0.55, '#14506E'); bg.addColorStop(1, '#0B3B2E');
        ctx.fillStyle = bg; ctx.fillRect(0, 0, w, h);

        // Campaign photo card
        var px = 90, py = 330, pw = w - 180, ph = 760;
        ctx.save(); roundRect(ctx, px, py, pw, ph, 40); ctx.clip();
        if (photo) coverImage(ctx, photo, px, py, pw, ph);
        else { var pg = ctx.createLinearGradient(px, py, px + pw, py + ph); pg.addColorStop(0, C.leaf2); pg.addColorStop(1, C.sea); ctx.fillStyle = pg; ctx.fillRect(px, py, pw, ph); }
        var shade = ctx.createLinearGradient(0, py + ph * 0.45, 0, py + ph);
        shade.addColorStop(0, 'rgba(0,0,0,0)'); shade.addColorStop(1, 'rgba(0,20,25,0.75)');
        ctx.fillStyle = shade; ctx.fillRect(px, py, pw, ph);
        ctx.restore();
        ctx.lineWidth = 6; ctx.strokeStyle = 'rgba(255,255,255,0.85)'; roundRect(ctx, px, py, pw, ph, 40); ctx.stroke();

        // Header
        if (emblem) ctx.drawImage(emblem, w / 2 - 60, 110, 120, 120);
        ctx.textAlign = 'center'; ctx.fillStyle = '#fff';
        ctx.font = '400 34px ' + FONT; ctx.fillText('C O A S T E R R A', w / 2, 285);

        // Campaign title over the photo
        ctx.fillStyle = '#fff'; ctx.font = '700 54px ' + FONT;
        wrapText(ctx, data.campaign, w / 2, py + ph - 130, pw - 100, 64, 2);

        // Message: kicker + headline (an update story uses the update title)
        ctx.fillStyle = '#B7F27F'; ctx.font = '700 40px ' + FONT;
        ctx.fillText(data.kicker || 'I JUST DONATED TO', w / 2, 1190);
        ctx.fillStyle = '#fff';
        var headline = data.headline || 'protect our coasts';
        ctx.font = '700 84px ' + FONT;
        var nameY = 1365;
        if (ctx.measureText(headline).width > w - 160) {
            ctx.font = '700 58px ' + FONT;
            nameY = wrapText(ctx, headline, w / 2, 1265, w - 160, 66, 2) + 20;
        } else {
            ctx.fillText(headline, w / 2, 1290);
        }
        ctx.font = 'italic 400 40px ' + FONT; ctx.fillStyle = 'rgba(255,255,255,0.85)';
        fitText(ctx, '— ' + data.name, w - 200, 40, 400, 'italic');
        ctx.fillText('— ' + data.name, w / 2, nameY);

        ctx.font = '400 38px ' + FONT; ctx.fillStyle = '#fff';
        ctx.fillText('Join me 🌱🌊', w / 2, 1470);

        // Link pill
        ctx.font = '700 36px ' + FONT;
        var pillText = data.url, pillW = Math.min(w - 140, ctx.measureText(pillText).width + 90);
        roundRect(ctx, w / 2 - pillW / 2, 1520, pillW, 84, 42); ctx.fillStyle = C.leaf2; ctx.fill();
        ctx.fillStyle = C.ink; fitText(ctx, pillText, pillW - 60, 36, 700);
        ctx.fillText(pillText, w / 2, 1576);

        waves(ctx, w, h, h - 250, 200, 0.35);
        ctx.fillStyle = '#fff'; ctx.font = '400 32px ' + FONT;
        ctx.fillText('@coast.terra', w / 2, h - 70);
    }

    function canvasBlob(canvas) {
        return new Promise(function (resolve) { canvas.toBlob(resolve, 'image/png'); });
    }

    function download(canvas, filename) {
        canvasBlob(canvas).then(function (blob) {
            var a = document.createElement('a');
            a.href = URL.createObjectURL(blob); a.download = filename;
            document.body.appendChild(a); a.click(); a.remove();
            setTimeout(function () { URL.revokeObjectURL(a.href); }, 2000);
        });
    }

    function share(canvas, filename) {
        canvasBlob(canvas).then(function (blob) {
            var file = new File([blob], filename, { type: 'image/png' });
            if (navigator.canShare && navigator.canShare({ files: [file] })) {
                navigator.share({ files: [file], text: data.caption }).catch(function () {});
            } else {
                // Desktop browsers cannot share files: fall back to download.
                download(canvas, filename);
                alert('Image downloaded. Upload it to Instagram and paste the caption below.');
            }
        });
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-download],[data-share],[data-copy]');
        if (!btn) return;
        if (btn.dataset.download) download(document.getElementById(btn.dataset.download), btn.dataset.filename);
        if (btn.dataset.share) share(document.getElementById(btn.dataset.share), btn.dataset.filename);
        if (btn.dataset.copy) {
            var el = document.querySelector(btn.dataset.copy);
            var text = el.value !== undefined ? el.value : el.textContent;
            (navigator.clipboard ? navigator.clipboard.writeText(text.trim()) : Promise.reject())
                .catch(function () { if (el.select) { el.select(); document.execCommand('copy'); } })
                .then(function () { var old = btn.innerHTML; btn.textContent = 'Copied!'; setTimeout(function () { btn.innerHTML = old; }, 1500); });
        }
    });

    fontsReady().then(function () {
        return Promise.all([loadImage(data.emblem), loadImage(data.photo)]);
    }).then(function (imgs) {
        var cert = document.getElementById('certificate-canvas');
        if (cert) drawCertificate(cert, imgs[0]);
        var story = document.getElementById('story-canvas');
        if (story) drawStory(story, imgs[0], imgs[1]);
    });
})();
