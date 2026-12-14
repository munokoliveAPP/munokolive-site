const sharp = require('sharp');
(async () => {
  const path = 'munokolive-theme/assets/img/logo.png';
  const { data, info } = await sharp(path).ensureAlpha().raw().toBuffer({ resolveWithObject: true });
  const { width, height, channels } = info;
  const rows = [];
  for (let y = 0; y < height; y++) {
    let count = 0;
    for (let x = 0; x < width; x += 2) {
      if (data[(y * width + x) * channels + 3] > 40) count++;
    }
    rows.push(count);
  }
  // segments de lignes non vides
  const segs = [];
  let start = -1;
  rows.forEach((c, y) => {
    if (c > 2 && start < 0) start = y;
    if (c <= 2 && start >= 0) { segs.push([start, y]); start = -1; }
  });
  if (start >= 0) segs.push([start, height]);
  console.log('segments', JSON.stringify(segs));
  const first = segs[0];
  const last = segs[segs.length - 1];
  // on garde les 2 premiers blocs (aigle + lettrage), on enlève la ligne de baseline
  const second = [first[0], first[1]];
  const cropH = second[1] + 6;
  await sharp(path).extract({ left: 0, top: Math.max(0, first[0] - 6), width, height: Math.min(height, cropH - Math.max(0, first[0] - 6)) })
    .trim({ threshold: 8 })
    .png({ compressionLevel: 9 })
    .toFile('munokolive-theme/assets/img/logo-header.png');
  // version claire
  const { data: d2, info: i2 } = await sharp('munokolive-theme/assets/img/logo-header.png').ensureAlpha().raw().toBuffer({ resolveWithObject: true });
  for (let i = 0; i < d2.length; i += 4) {
    if (d2[i + 3] === 0) continue;
    const r = d2[i], g = d2[i + 1], b = d2[i + 2];
    if (b > 90 && b > r + 20 && b > g + 20) { d2[i] = 255; d2[i + 1] = 255; d2[i + 2] = 255; }
    else { const l = 0.299 * r + 0.587 * g + 0.114 * b; const v = Math.min(255, Math.round(l + 45)); d2[i] = v; d2[i + 1] = v; d2[i + 2] = v; }
  }
  await sharp(d2, { raw: { width: i2.width, height: i2.height, channels: 4 } }).png({ compressionLevel: 9 }).toFile('munokolive-theme/assets/img/logo-header-light.png');
  const m = await sharp('munokolive-theme/assets/img/logo-header.png').metadata();
  console.log('logo-header', m.width + 'x' + m.height);
})();
