import React from 'react';
import { createRoot } from 'react-dom/client';

const CARD_W = 1024;
const CARD_H = 1440;
const FRAME_PAD_X = 48;
const FRAME_PAD_Y = 44;
const INNER_X = FRAME_PAD_X;
const INNER_Y = FRAME_PAD_Y;
const INNER_W = CARD_W - FRAME_PAD_X * 2;
const INNER_H = CARD_H - FRAME_PAD_Y * 2;

const resolveAssetUrl = (rawPath) => {
    if (!rawPath) return null;
    const value = String(rawPath).trim();
    if (!value) return null;
    if (/^(https?:\/\/|data:|blob:)/i.test(value)) return value;
    if (value.startsWith('/storage/')) return value;
    if (value.startsWith('storage/')) return `/${value}`;
    return `/storage/${value.replace(/^\/+/, '')}`;
};

const loadImage = (src) =>
    new Promise((resolve) => {
        if (!src) {
            resolve(null);
            return;
        }
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => resolve(img);
        img.onerror = () => resolve(null);
        img.src = src;
    });

const hasAlphaTransparency = (img) => {
    try {
        const probe = document.createElement('canvas');
        probe.width = 64;
        probe.height = 64;
        const pCtx = probe.getContext('2d');
        pCtx.drawImage(img, 0, 0, 64, 64);
        const { data } = pCtx.getImageData(0, 0, 64, 64);
        for (let i = 3; i < data.length; i += 16) {
            if (data[i] < 245) return true;
        }
        return false;
    } catch {
        return false;
    }
};

const roundRectPath = (ctx, x, y, w, h, r) => {
    const radius = typeof r === 'number' ? { tl: r, tr: r, br: r, bl: r } : r;
    ctx.beginPath();
    ctx.moveTo(x + radius.tl, y);
    ctx.lineTo(x + w - radius.tr, y);
    ctx.quadraticCurveTo(x + w, y, x + w, y + radius.tr);
    ctx.lineTo(x + w, y + h - radius.br);
    ctx.quadraticCurveTo(x + w, y + h, x + w - radius.br, y + h);
    ctx.lineTo(x + radius.bl, y + h);
    ctx.quadraticCurveTo(x, y + h, x, y + h - radius.bl);
    ctx.lineTo(x, y + radius.tl);
    ctx.quadraticCurveTo(x, y, x + radius.tl, y);
    ctx.closePath();
};

const drawCardHolderBase = (ctx) => {
    // Bingkai plastik card holder luar (kiri, kanan, atas, bawah)
    ctx.fillStyle = '#232427';
    roundRectPath(ctx, 0, 0, CARD_W, CARD_H, 54);
    ctx.fill();

    // Bevel halus di tepi luar holder
    ctx.strokeStyle = '#3b3d42';
    ctx.lineWidth = 4;
    roundRectPath(ctx, 3, 3, CARD_W - 6, CARD_H - 6, 51);
    ctx.stroke();

    // Kartu dalam warna krem kertas vintage
    ctx.save();
    roundRectPath(ctx, INNER_X, INNER_Y, INNER_W, INNER_H, 24);
    ctx.clip();

    ctx.fillStyle = '#ece5d3';
    ctx.fillRect(INNER_X, INNER_Y, INNER_W, INNER_H);

    // Garis kontur topografi tipis di seluruh kartu krem
    ctx.strokeStyle = 'rgba(24, 34, 50, 0.10)';
    ctx.lineWidth = 1.8;
    for (let i = -3; i < 14; i++) {
        const baseY = INNER_Y + i * 115;
        ctx.beginPath();
        ctx.moveTo(INNER_X - 40, baseY);
        ctx.bezierCurveTo(
            INNER_X + 260,
            baseY - 75,
            INNER_X + 540,
            baseY + 85,
            INNER_X + INNER_W + 40,
            baseY - 25
        );
        ctx.stroke();
    }

    // Tekstur bintik halus kertas
    ctx.fillStyle = 'rgba(24, 34, 50, 0.045)';
    for (let y = INNER_Y + 12; y < INNER_Y + INNER_H; y += 26) {
        for (let x = INNER_X + 12; x < INNER_X + INNER_W; x += 26) {
            ctx.fillRect(x, y, 2, 2);
        }
    }
    ctx.restore();

    // Garis bayangan dalam antara holder gelap dan kartu krem
    ctx.strokeStyle = '#121316';
    ctx.lineWidth = 4;
    roundRectPath(ctx, INNER_X, INNER_Y, INNER_W, INNER_H, 24);
    ctx.stroke();
};

const drawLanyardPunchHeader = (ctx) => {
    // Tab hitam di bagian tengah atas tempat lubang klip lanyard
    ctx.fillStyle = '#232427';
    roundRectPath(ctx, 372, 34, 280, 66, { tl: 0, tr: 0, br: 32, bl: 32 });
    ctx.fill();

    // Lubang slot oval lanyard
    ctx.fillStyle = '#090a0c';
    roundRectPath(ctx, 434, 52, 156, 30, 15);
    ctx.fill();
    ctx.strokeStyle = '#43464d';
    ctx.lineWidth = 2.5;
    roundRectPath(ctx, 434, 52, 156, 30, 15);
    ctx.stroke();
};

const drawStar = (ctx, cx, cy, outerR, innerR, fill) => {
    ctx.save();
    ctx.beginPath();
    for (let i = 0; i < 10; i++) {
        const r = i % 2 === 0 ? outerR : innerR;
        const angle = (Math.PI / 5) * i - Math.PI / 2;
        const sx = cx + Math.cos(angle) * r;
        const sy = cy + Math.sin(angle) * r;
        if (i === 0) ctx.moveTo(sx, sy);
        else ctx.lineTo(sx, sy);
    }
    ctx.closePath();
    ctx.fillStyle = fill;
    ctx.fill();
    ctx.lineWidth = 0.8;
    ctx.strokeStyle = '#111111';
    ctx.stroke();
    ctx.restore();
};

const drawDarulUlumEmblem = (ctx) => {
    // Perisai segilima luar (garis hitam + bingkai putih)
    const shieldPath = (inset) => {
        ctx.beginPath();
        ctx.moveTo(44, 2 + inset);
        ctx.lineTo(86 - inset * 1.1, 28 + inset * 0.5);
        ctx.lineTo(70 - inset * 0.8, 82 - inset);
        ctx.lineTo(18 + inset * 0.8, 82 - inset);
        ctx.lineTo(2 + inset * 1.1, 28 + inset * 0.5);
        ctx.closePath();
    };

    shieldPath(0);
    ctx.fillStyle = '#ffffff';
    ctx.fill();
    ctx.lineWidth = 2.4;
    ctx.strokeStyle = '#111111';
    ctx.stroke();

    // Isi hijau tua SMK Negeri Darul Ulum
    shieldPath(4.2);
    ctx.fillStyle = '#046a38';
    ctx.fill();
    ctx.lineWidth = 1.4;
    ctx.strokeStyle = '#111111';
    ctx.stroke();

    // Teks melengkung kuning "SMK NEGERI DARUL ULUM"
    const arcText = 'SMK NEGERI DARUL ULUM';
    ctx.save();
    ctx.fillStyle = '#fff200';
    ctx.font = '900 6.3px Arial, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    const centerX = 44;
    const centerY = 44;
    const radius = 31.5;
    const startAngle = -Math.PI * 0.87;
    const endAngle = -Math.PI * 0.13;
    const step = (endAngle - startAngle) / (arcText.length - 1);
    for (let i = 0; i < arcText.length; i++) {
        const angle = startAngle + i * step;
        ctx.save();
        ctx.translate(centerX + Math.cos(angle) * radius, centerY + Math.sin(angle) * radius);
        ctx.rotate(angle + Math.PI / 2);
        ctx.fillText(arcText[i], 0, 0);
        ctx.restore();
    }
    ctx.restore();

    // Tiga bintang kuning (atas tengah, kiri, kanan)
    drawStar(ctx, 44, 24.5, 4.5, 1.9, '#fff200');
    drawStar(ctx, 18.5, 46, 4.2, 1.8, '#fff200');
    drawStar(ctx, 69.5, 46, 4.2, 1.8, '#fff200');

    // Buku putih terbuka di tengah
    ctx.save();
    ctx.fillStyle = '#ffffff';
    ctx.strokeStyle = '#111111';
    ctx.lineWidth = 1.5;

    // Halaman kiri
    ctx.beginPath();
    ctx.moveTo(44, 34);
    ctx.quadraticCurveTo(34, 31, 25, 33);
    ctx.lineTo(20, 56);
    ctx.quadraticCurveTo(32, 54, 44, 59);
    ctx.closePath();
    ctx.fill();
    ctx.stroke();

    // Halaman kanan
    ctx.beginPath();
    ctx.moveTo(44, 34);
    ctx.quadraticCurveTo(54, 31, 63, 33);
    ctx.lineTo(68, 56);
    ctx.quadraticCurveTo(56, 54, 44, 59);
    ctx.closePath();
    ctx.fill();
    ctx.stroke();

    // Garis-garis tulisan pada kedua halaman buku
    ctx.lineWidth = 0.9;
    for (let row = 0; row < 5; row++) {
        const ly = 38 + row * 3.8;
        ctx.beginPath();
        ctx.moveTo(27 - row * 0.5, ly);
        ctx.quadraticCurveTo(34, ly - 1.2, 41, ly + 0.5);
        ctx.stroke();

        ctx.beginPath();
        ctx.moveTo(47, ly + 0.5);
        ctx.quadraticCurveTo(54, ly - 1.2, 61 + row * 0.5, ly);
        ctx.stroke();
    }

    // Pena hitam vertikal di tengah buku mengarah ke bintang atas
    ctx.fillStyle = '#111111';
    ctx.beginPath();
    ctx.moveTo(44, 28.5);
    ctx.lineTo(45.6, 52);
    ctx.lineTo(44, 56.5);
    ctx.lineTo(42.4, 52);
    ctx.closePath();
    ctx.fill();
    ctx.restore();

    // Pita putih "MUNCAR"
    ctx.fillStyle = '#ffffff';
    ctx.strokeStyle = '#111111';
    ctx.lineWidth = 1.3;
    ctx.fillRect(23, 61, 42, 9.5);
    ctx.strokeRect(23, 61, 42, 9.5);

    ctx.fillStyle = '#111111';
    ctx.font = '900 7.2px Arial, sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('MUNCAR', 44, 68.3);

    // Teks putih "BANYUWANGI" di bawah pita
    ctx.fillStyle = '#ffffff';
    ctx.font = '800 5.4px Arial, sans-serif';
    ctx.fillText('BANYUWANGI', 44, 76.5);
};

const drawSchoolLogo = (ctx, x, y, scale = 1, customLogoImg = null) => {
    ctx.save();
    ctx.translate(x, y);
    ctx.scale(scale, scale);

    if (customLogoImg) {
        ctx.drawImage(customLogoImg, 0, 2, 84, 82);
    } else {
        drawDarulUlumEmblem(ctx);
    }

    // Teks SMKN DARUL ULUM MUNCAR di sebelah kanan logo
    ctx.fillStyle = '#182232';
    ctx.textAlign = 'left';
    ctx.font = '900 22px "Arial Black", Impact, sans-serif';
    ctx.fillText('SMKN', 94, 25);
    ctx.fillText('DARUL ULUM', 94, 49);
    ctx.fillText('MUNCAR', 94, 73);

    ctx.restore();
};

const drawOceanPanel = (ctx, x, y, w, h) => {
    ctx.save();
    ctx.beginPath();
    ctx.rect(x, y, w, h);
    ctx.clip();

    // Dasar air laut biru tua
    const grad = ctx.createLinearGradient(x, y, x + w, y + h);
    grad.addColorStop(0, '#132f4c');
    grad.addColorStop(0.5, '#1d466e');
    grad.addColorStop(1, '#0b1e33');
    ctx.fillStyle = grad;
    ctx.fillRect(x, y, w, h);

    // Tekstur gelombang laut
    for (let row = 0; row < h; row += 11) {
        const wy = y + row;
        ctx.beginPath();
        ctx.moveTo(x, wy);
        for (let col = 0; col <= w; col += 24) {
            const waveOffset = Math.sin(col * 0.045 + row * 0.14) * 5 + Math.cos(row * 0.09) * 3;
            ctx.lineTo(x + col, wy + waveOffset);
        }
        ctx.strokeStyle = row % 22 === 0 ? 'rgba(130, 178, 224, 0.28)' : 'rgba(7, 19, 34, 0.48)';
        ctx.lineWidth = row % 33 === 0 ? 3.2 : 2;
        ctx.stroke();
    }

    ctx.restore();
};

const drawMetallicCornerHooks = (ctx) => {
    // Kait krom kiri bawah
    ctx.save();
    const gradLeft = ctx.createLinearGradient(45, 1085, 230, 1390);
    gradLeft.addColorStop(0, '#f4f6f8');
    gradLeft.addColorStop(0.35, '#5b616b');
    gradLeft.addColorStop(0.65, '#eef1f5');
    gradLeft.addColorStop(1, '#262930');

    ctx.lineCap = 'round';
    ctx.strokeStyle = 'rgba(0,0,0,0.45)';
    ctx.lineWidth = 34;
    ctx.beginPath();
    ctx.moveTo(46, 1112);
    ctx.bezierCurveTo(185, 1085, 180, 1255, 50, 1358);
    ctx.stroke();

    ctx.strokeStyle = gradLeft;
    ctx.lineWidth = 26;
    ctx.beginPath();
    ctx.moveTo(44, 1106);
    ctx.bezierCurveTo(182, 1080, 176, 1250, 48, 1352);
    ctx.stroke();

    ctx.strokeStyle = gradLeft;
    ctx.lineWidth = 22;
    ctx.beginPath();
    ctx.arc(185, 1408, 62, Math.PI * 1.08, Math.PI * 1.92);
    ctx.stroke();
    ctx.restore();

    // Kait krom kanan bawah
    ctx.save();
    const gradRight = ctx.createLinearGradient(775, 1150, 975, 1395);
    gradRight.addColorStop(0, '#e8ecf0');
    gradRight.addColorStop(0.4, '#4c525c');
    gradRight.addColorStop(0.75, '#f5f7fa');
    gradRight.addColorStop(1, '#24272e');

    ctx.lineCap = 'round';
    ctx.strokeStyle = 'rgba(0,0,0,0.45)';
    ctx.lineWidth = 32;
    ctx.beginPath();
    ctx.moveTo(785, 1172);
    ctx.bezierCurveTo(935, 1185, 955, 1315, 868, 1365);
    ctx.stroke();

    ctx.strokeStyle = gradRight;
    ctx.lineWidth = 24;
    ctx.beginPath();
    ctx.moveTo(782, 1166);
    ctx.bezierCurveTo(932, 1180, 950, 1310, 864, 1360);
    ctx.stroke();

    ctx.beginPath();
    ctx.moveTo(975, 1345);
    ctx.quadraticCurveTo(915, 1350, 902, 1396);
    ctx.stroke();
    ctx.restore();
};

const drawQrMatrix = (ctx, x, y, size) => {
    const modules = 25;
    const cell = size / modules;
    const isFinder = (r, c) =>
        (r < 7 && c < 7) ||
        (r < 7 && c >= modules - 7) ||
        (r >= modules - 7 && c < 7);

    const drawFinder = (fr, fc) => {
        const fx = x + fc * cell;
        const fy = y + fr * cell;
        ctx.fillStyle = '#ece5d3';
        ctx.fillRect(fx, fy, cell * 7, cell * 7);
        ctx.fillStyle = '#182232';
        ctx.fillRect(fx + cell, fy + cell, cell * 5, cell * 5);
        ctx.fillStyle = '#ece5d3';
        ctx.fillRect(fx + cell * 2, fy + cell * 2, cell * 3, cell * 3);
    };

    drawFinder(0, 0);
    drawFinder(0, modules - 7);
    drawFinder(modules - 7, 0);

    ctx.fillStyle = '#ece5d3';
    for (let r = 0; r < modules; r++) {
        for (let c = 0; c < modules; c++) {
            if (isFinder(r, c)) continue;
            if (r === 6 || c === 6) {
                if ((r + c) % 2 === 0) {
                    ctx.fillRect(x + c * cell, y + r * cell, cell * 0.92, cell * 0.92);
                }
                continue;
            }
            const hash = (r * 31 + c * 17 + r * c * 7) % 11;
            if (hash < 6) {
                ctx.fillRect(x + c * cell, y + r * cell, cell * 0.92, cell * 0.92);
            }
        }
    }
};

const renderFrontCanvas = (profile, photoImg, logoImg) => {
    const canvas = document.createElement('canvas');
    canvas.width = CARD_W;
    canvas.height = CARD_H;
    const ctx = canvas.getContext('2d');

    drawCardHolderBase(ctx);

    ctx.save();
    roundRectPath(ctx, INNER_X, INNER_Y, INNER_W, INNER_H, 24);
    ctx.clip();

    // 1. Top-Left Badge "JUNIOR"
    ctx.fillStyle = '#182232';
    roundRectPath(ctx, 118, 92, 200, 48, 6);
    ctx.fill();
    ctx.fillStyle = '#ece5d3';
    ctx.font = '900 32px Impact, "Arial Narrow", "Arial Black", sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('JUNIOR', 218, 128);

    // 2. Top-Right Logo SMKN DARUL ULUM MUNCAR
    drawSchoolLogo(ctx, 636, 72, 0.95, logoImg);

    // 3. Garis Teknis Atas + Node Bulat
    ctx.strokeStyle = '#182232';
    ctx.fillStyle = '#182232';
    ctx.lineWidth = 2.5;
    ctx.beginPath();
    ctx.moveTo(96, 168);
    ctx.lineTo(928, 168);
    ctx.stroke();

    ctx.beginPath();
    ctx.moveTo(525, 168);
    ctx.lineTo(525, 144);
    ctx.lineTo(568, 144);
    ctx.stroke();

    [96, 525, 928].forEach((cx) => {
        ctx.beginPath();
        ctx.arc(cx, 168, 5.5, 0, Math.PI * 2);
        ctx.fill();
    });

    // 4. Tipografi Besar "DEVELOPER"
    ctx.save();
    ctx.fillStyle = '#182232';
    ctx.textAlign = 'center';
    ctx.font = '900 152px Impact, "Arial Narrow", "Arial Black", sans-serif';
    ctx.fillText('DEVELOPER', 512, 314, 830);
    ctx.restore();

    // 5. Stiker Miring "original"
    ctx.save();
    ctx.translate(362, 252);
    ctx.rotate((-19 * Math.PI) / 180);
    ctx.fillStyle = '#ece5d3';
    ctx.fillRect(-48, -22, 96, 44);
    ctx.strokeStyle = '#182232';
    ctx.lineWidth = 3;
    ctx.strokeRect(-48, -22, 96, 44);
    ctx.fillStyle = '#182232';
    for (let sx = -44; sx < 44; sx += 11) {
        ctx.fillRect(sx, -20, 6, 7);
        ctx.fillRect(sx, 13, 6, 7);
    }
    ctx.font = '900 19px "Arial Black", Arial, sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('original', 0, 7);
    ctx.restore();

    // 6. Garis Teknis Bawah "DEVELOPER"
    ctx.strokeStyle = '#182232';
    ctx.fillStyle = '#182232';
    ctx.lineWidth = 2.5;
    ctx.beginPath();
    ctx.moveTo(96, 336);
    ctx.lineTo(928, 336);
    ctx.stroke();
    [96, 928].forEach((cx) => {
        ctx.beginPath();
        ctx.arc(cx, 336, 5.5, 0, Math.PI * 2);
        ctx.fill();
    });

    // 7. Panel Laut Biru Tua di Kiri
    drawOceanPanel(ctx, 118, 386, 338, 690);

    // 8. Bingkai Teknis Kanan & Teks Vertikal "TEKNIK JARINGAN"
    ctx.strokeStyle = '#182232';
    ctx.fillStyle = '#182232';
    ctx.lineWidth = 2.5;
    ctx.beginPath();
    ctx.moveTo(780, 386);
    ctx.lineTo(918, 386);
    ctx.moveTo(780, 386);
    ctx.lineTo(780, 1076);
    ctx.lineTo(918, 1076);
    ctx.stroke();

    [
        [780, 386],
        [918, 386],
        [780, 1076],
        [918, 1076],
    ].forEach(([cx, cy]) => {
        ctx.beginPath();
        ctx.arc(cx, cy, 5.5, 0, Math.PI * 2);
        ctx.fill();
    });

    ctx.save();
    ctx.translate(876, 732);
    ctx.rotate(-Math.PI / 2);
    ctx.fillStyle = '#182232';
    ctx.textAlign = 'center';
    ctx.font = '900 72px Impact, "Arial Narrow", "Arial Black", sans-serif';
    ctx.fillText('TEKNIK JARINGAN', 0, 0, 650);
    ctx.restore();

    // 9. Foto Profil dari asset('storage/'.$profile->photo)
    if (photoImg) {
        const isCutout = hasAlphaTransparency(photoImg);
        if (isCutout) {
            const targetW = 690;
            const targetH = 925;
            const px = 165;
            const py = 218;
            const scale = Math.max(targetW / photoImg.width, targetH / photoImg.height);
            const dw = photoImg.width * scale;
            const dh = photoImg.height * scale;
            ctx.drawImage(photoImg, px + (targetW - dw) / 2, py, dw, dh);
        } else {
            const boxX = 215;
            const boxY = 362;
            const boxW = 540;
            const boxH = 740;
            ctx.save();
            roundRectPath(ctx, boxX, boxY, boxW, boxH, 10);
            ctx.clip();
            const scale = Math.max(boxW / photoImg.width, boxH / photoImg.height);
            const dw = photoImg.width * scale;
            const dh = photoImg.height * scale;
            ctx.drawImage(photoImg, boxX + (boxW - dw) / 2, boxY, dw, dh);
            ctx.restore();

            ctx.strokeStyle = '#182232';
            ctx.lineWidth = 4;
            roundRectPath(ctx, boxX, boxY, boxW, boxH, 10);
            ctx.stroke();
        }
    } else {
        ctx.fillStyle = '#182232';
        roundRectPath(ctx, 240, 386, 480, 690, 12);
        ctx.fill();
        ctx.fillStyle = '#ece5d3';
        ctx.font = '900 160px "Arial Black", sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText((profile.initials || 'AY').toUpperCase(), 480, 760);
    }

    // 10. Kotak Nama
    const displayName = String(profile.name || 'MUHAMMAD ALFARI YUSUF').toUpperCase();
    ctx.save();
    ctx.translate(445, 1028);
    ctx.rotate((1.3 * Math.PI) / 180);
    ctx.shadowColor = 'rgba(0, 0, 0, 0.35)';
    ctx.shadowBlur = 12;
    ctx.shadowOffsetY = 5;
    ctx.fillStyle = '#f5f0e3';
    ctx.fillRect(-295, -33, 590, 66);
    ctx.shadowColor = 'transparent';
    ctx.fillStyle = '#182232';
    ctx.textAlign = 'center';
    ctx.font = '900 37px Impact, "Arial Narrow", "Arial Black", sans-serif';
    ctx.fillText(displayName, 0, 13, 560);
    ctx.restore();

    // 11. Footer Navy Bawah
    ctx.fillStyle = '#182232';
    ctx.fillRect(INNER_X, 1140, INNER_W, INNER_Y + INNER_H - 1140);

    ctx.fillStyle = '#ece5d3';
    ctx.textAlign = 'left';
    ctx.font = '900 84px Impact, "Arial Narrow", "Arial Black", sans-serif';
    ctx.fillText('PORTFOLIO', 112, 1272);

    ctx.save();
    ctx.strokeStyle = 'rgba(236, 229, 211, 0.38)';
    ctx.lineWidth = 1.4;
    for (let i = 0; i < 14; i++) {
        ctx.beginPath();
        ctx.ellipse(575 + i * 7, 1246, 22, 15, 0.25, 0, Math.PI * 2);
        ctx.stroke();
    }
    ctx.restore();

    ctx.fillStyle = '#d3d9e2';
    ctx.textAlign = 'left';
    ctx.font = '600 22px Arial, sans-serif';
    ctx.fillText("Don't   repeat", 718, 1240);
    ctx.fillText('yourself', 718, 1268);

    // 12. Kait Logam Silver di Pojok Kiri & Kanan Bawah
    drawMetallicCornerHooks(ctx);

    ctx.restore();
    drawLanyardPunchHeader(ctx);

    return canvas.toDataURL('image/png');
};

const renderBackCanvas = (profile, logoImg) => {
    const canvas = document.createElement('canvas');
    canvas.width = CARD_W;
    canvas.height = CARD_H;
    const ctx = canvas.getContext('2d');

    drawCardHolderBase(ctx);

    ctx.save();
    roundRectPath(ctx, INNER_X, INNER_Y, INNER_W, INNER_H, 24);
    ctx.clip();

    // 1. Sudut Kanan Atas Navy dengan 3 Garis Diagonal Krem
    ctx.fillStyle = '#182232';
    ctx.beginPath();
    ctx.moveTo(760, INNER_Y);
    ctx.lineTo(INNER_X + INNER_W, INNER_Y);
    ctx.lineTo(INNER_X + INNER_W, 200);
    ctx.closePath();
    ctx.fill();

    ctx.strokeStyle = '#ece5d3';
    ctx.lineWidth = 11;
    for (let i = 0; i < 3; i++) {
        const offset = i * 26;
        ctx.beginPath();
        ctx.moveTo(855, 58 + offset);
        ctx.lineTo(945, 108 + offset);
        ctx.stroke();
    }

    // 2. Stiker Miring "SCAN HERE" + Garis Hazard di Kiri Atas
    ctx.save();
    ctx.translate(268, 148);
    ctx.rotate((-10 * Math.PI) / 180);
    ctx.shadowColor = 'rgba(0,0,0,0.22)';
    ctx.shadowBlur = 10;
    ctx.shadowOffsetY = 4;
    ctx.fillStyle = '#f4efe2';
    ctx.fillRect(-170, -58, 340, 116);
    ctx.shadowColor = 'transparent';

    ctx.fillStyle = '#182232';
    ctx.textAlign = 'center';
    ctx.font = '900 56px Impact, "Arial Narrow", "Arial Black", sans-serif';
    ctx.fillText('SCAN HERE', 0, 4);

    for (let i = 0; i < 6; i++) {
        const bx = -144 + i * 48;
        ctx.beginPath();
        ctx.moveTo(bx + 12, 20);
        ctx.lineTo(bx + 36, 20);
        ctx.lineTo(bx + 22, 46);
        ctx.lineTo(bx - 2, 46);
        ctx.closePath();
        ctx.fill();
    }
    ctx.restore();

    // 3. Logo & Teks SMKN DARUL ULUM MUNCAR di Tengah Atas
    drawSchoolLogo(ctx, 452, 86, 1.32, logoImg);

    // 4. Panel Navy Utama Tengah ("CONNECT OUR — SOSMED —" + QR Code)
    const boxX = 128;
    const boxY = 248;
    const boxW = 626;
    const boxH = 810;
    ctx.fillStyle = '#182232';
    ctx.fillRect(boxX, boxY, boxW, boxH);

    // Strip dekoratif vertikal di sisi kiri dalam panel navy
    ctx.fillStyle = '#ece5d3';
    for (let i = 0; i < 5; i++) {
        const sy = 335 + i * 82;
        ctx.beginPath();
        ctx.moveTo(152, sy + 20);
        ctx.lineTo(196, sy - 10);
        ctx.lineTo(196, sy + 26);
        ctx.lineTo(152, sy + 56);
        ctx.closePath();
        ctx.fill();
    }

    // Judul CONNECT OUR — SOSMED —
    ctx.fillStyle = '#ece5d3';
    ctx.textAlign = 'center';
    ctx.font = '900 44px "Arial Black", Arial, sans-serif';
    ctx.fillText('CONNECT OUR', 476, 336);

    ctx.font = '700 34px Arial, sans-serif';
    ctx.fillText('SOSMED', 476, 384);
    ctx.strokeStyle = '#ece5d3';
    ctx.lineWidth = 4;
    ctx.beginPath();
    ctx.moveTo(264, 372);
    ctx.lineTo(378, 372);
    ctx.moveTo(574, 372);
    ctx.lineTo(688, 372);
    ctx.stroke();

    // QR Code krem besar di atas latar navy
    drawQrMatrix(ctx, 264, 435, 425);

    // 5. Kolom Vertikal Kanan "TEKNIK JARINGAN KOMPUTER" (Ukuran Diperbesar & Penuh)
    const rightColX = 786;
    const rightColY = 230;
    const rightColW = INNER_X + INNER_W - rightColX;
    const rightColH = 934;
    ctx.fillStyle = '#182232';
    ctx.fillRect(rightColX, rightColY, rightColW, rightColH);

    // Dua garis miring di atas teks vertikal kanan
    ctx.strokeStyle = '#ece5d3';
    ctx.lineWidth = 10;
    ctx.beginPath();
    ctx.moveTo(852, 272);
    ctx.lineTo(914, 242);
    ctx.moveTo(852, 302);
    ctx.lineTo(914, 272);
    ctx.stroke();

    ctx.save();
    ctx.translate(904, 742);
    ctx.rotate(-Math.PI / 2);
    ctx.fillStyle = '#ece5d3';
    ctx.textAlign = 'center';
    ctx.font = '900 72px Impact, "Arial Narrow", "Arial Black", sans-serif';
    ctx.fillText('TEKNIK JARINGAN KOMPUTER', 0, 0, 815);
    ctx.restore();

    // 6. Banner Nama & Role di Bawah
    const displayName = String(profile.name || 'MUHAMMAD ALFARI YUSUF').toUpperCase();
    const roleText = String(profile.headline || 'Junior Developer');

    ctx.fillStyle = '#182232';
    ctx.fillRect(168, 1168, 740, 182);

    ctx.fillStyle = '#ece5d3';
    ctx.textAlign = 'center';
    ctx.font = '900 38px "Arial Black", Arial, sans-serif';
    ctx.fillText(displayName, 540, 1244, 690);

    ctx.font = '700 28px Arial, sans-serif';
    ctx.fillText(roleText, 540, 1304, 420);

    ctx.strokeStyle = '#ece5d3';
    ctx.lineWidth = 3.5;
    ctx.beginPath();
    ctx.moveTo(255, 1294);
    ctx.lineTo(385, 1294);
    ctx.moveTo(695, 1294);
    ctx.lineTo(825, 1294);
    ctx.stroke();

    // 7. Ornamen Ukiran Batik Sudut Kiri Bawah
    ctx.save();
    ctx.fillStyle = '#182232';
    ctx.beginPath();
    ctx.moveTo(INNER_X, 1020);
    ctx.quadraticCurveTo(235, 1065, 255, INNER_Y + INNER_H);
    ctx.lineTo(INNER_X, INNER_Y + INNER_H);
    ctx.closePath();
    ctx.fill();

    ctx.strokeStyle = '#ece5d3';
    ctx.fillStyle = '#ece5d3';
    ctx.lineWidth = 7;
    ctx.beginPath();
    ctx.moveTo(62, 1075);
    ctx.bezierCurveTo(135, 1095, 145, 1210, 75, 1275);
    ctx.bezierCurveTo(155, 1245, 205, 1315, 175, 1385);
    ctx.stroke();

    [
        [98, 1135, 16],
        [118, 1210, 18],
        [88, 1315, 20],
        [152, 1345, 15],
        [212, 1368, 13],
    ].forEach(([cx, cy, r]) => {
        ctx.beginPath();
        ctx.arc(cx, cy, r, 0, Math.PI * 1.45);
        ctx.stroke();
    });
    ctx.restore();

    ctx.restore();
    drawLanyardPunchHeader(ctx);

    return canvas.toDataURL('image/png');
};

const createCardArtwork = async (profile) => {
    if (document.fonts && document.fonts.ready) {
        await document.fonts.ready;
    }
    const [photoImg, logoImg] = await Promise.all([
        loadImage(resolveAssetUrl(profile.photo)),
        loadImage(resolveAssetUrl(profile.logo)),
    ]);

    return {
        front: renderFrontCanvas(profile, photoImg, logoImg),
        back: renderBackCanvas(profile, logoImg),
    };
};

const mountLanyard = async () => {
    const container = document.getElementById('lanyard-react-root');
    if (!container) return;

    let profileData = {};
    try {
        profileData = JSON.parse(container.dataset.profile || '{}');
    } catch {
        profileData = {};
    }

    const [{ default: Lanyard }, artwork] = await Promise.all([
        import('./components/Lanyard.jsx'),
        createCardArtwork(profileData),
    ]);

    const root = createRoot(container);
    const mobileQuery = window.matchMedia('(max-width: 1023px)');

    const getLanyardProps = () => {
        const isCompact = mobileQuery.matches;
        return {
            frontImage: artwork.front,
            backImage: artwork.back,
            imageFit: 'cover',
            cardColor: '#232427',
            orientation: 'portrait',
            finish: 'glossy',
            cornerRadius: 0.24,
            size: isCompact ? 0.63 : 0.64,
            anchor: isCompact ? 'center' : 'right',
            strapLength: isCompact ? 0.36 : 0.45,
            strapColor: '#121316',
            strapWidth: isCompact ? 0.68 : 0.72,
            metal: 'silver',
            gravity: 1,
            damping: 0.58,
            elasticity: 0.46,
            breeze: 0.22,
            interactive: true,
            intro: true,
            bottomBleed: isCompact ? 0 : 220,
            className: 'lanyard-viewport',
        };
    };

    const renderLanyard = () => {
        root.render(React.createElement(Lanyard, getLanyardProps()));
    };

    renderLanyard();
    if (typeof mobileQuery.addEventListener === 'function') {
        mobileQuery.addEventListener('change', renderLanyard);
    } else if (typeof mobileQuery.addListener === 'function') {
        mobileQuery.addListener(renderLanyard);
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountLanyard);
} else {
    mountLanyard();
}