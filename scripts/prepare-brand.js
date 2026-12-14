// Prépare le logo officiel (fond blanc -> transparent) et la photo du président.
const sharp = require('sharp');
const path = require('path');

const root = path.join(__dirname, '..');
const imgDir = path.join(root, 'munokolive-theme', 'assets', 'img');

(async () => {
  // 1. Logo : rend le blanc transparent, recadre, exporte en PNG haute qualité.
  const logo = sharp(path.join(root, 'scripts', 'src', 'logo.webp')).ensureAlpha();
  const { data, info } = await logo.raw().toBuffer({ resolveWithObject: true });
  for (let i = 0; i < data.length; i += 4) {
    const r = data[i], g = data[i + 1], b = data[i + 2];
    // Blanc et quasi-blanc -> transparent
    if (r > 235 && g > 235 && b > 235) data[i + 3] = 0;
  }
  await sharp(data, { raw: { width: info.width, height: info.height, channels: 4 } })
    .trim({ threshold: 12 })
    .resize({ width: 900, withoutEnlargement: true })
    .png({ compressionLevel: 9, quality: 92 })
    .toFile(path.join(imgDir, 'logo.png'));

  // 2. Variante monochrome claire pour les fonds sombres (le bleu devient blanc).
  const { data: d2, info: i2 } = await sharp(path.join(imgDir, 'logo.png'))
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });
  for (let i = 0; i < d2.length; i += 4) {
    const r = d2[i], g = d2[i + 1], b = d2[i + 2];
    if (d2[i + 3] === 0) continue;
    const l = 0.299 * r + 0.587 * g + 0.114 * b;
    if (b > 90 && b > r + 20 && b > g + 20) {
      // bleu du lettrage -> blanc
      d2[i] = 255; d2[i + 1] = 255; d2[i + 2] = 255;
    } else {
      const v = Math.min(255, Math.round(l + 45));
      d2[i] = v; d2[i + 1] = v; d2[i + 2] = v;
    }
  }
  await sharp(d2, { raw: { width: i2.width, height: i2.height, channels: 4 } })
    .png({ compressionLevel: 9 })
    .toFile(path.join(imgDir, 'logo-light.png'));

  // 3. Photo du président.
  await sharp(path.join(root, 'scripts', 'src', 'president.webp'))
    .modulate({ brightness: 1.05, saturation: 0.95 })
    .resize({ width: 1200, withoutEnlargement: true })
    .jpeg({ quality: 82, mozjpeg: true })
    .toFile(path.join(imgDir, 'president.jpg'));

  const m = await sharp(path.join(imgDir, 'logo.png')).metadata();
  console.log('logo.png', m.width + 'x' + m.height);
})();
