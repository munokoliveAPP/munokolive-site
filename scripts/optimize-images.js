const sharp = require('sharp');
const fs = require('fs');
const path = require('path');
const os = require('os');

const dir = 'munokolive-theme/assets/img';
const files = fs.readdirSync(dir).filter(f => f.endsWith('.jpg') && !f.startsWith('opt-'));

(async () => {
  for (const file of files) {
    const input = path.join(dir, file);
    const tmp = path.join(os.tmpdir(), 'mk-' + file);
    const before = fs.statSync(input).size;
    const buffer = await sharp(input).rotate().resize({ width: 1600, height: 1600, fit: 'inside', withoutEnlargement: true }).jpeg({ quality: 80, mozjpeg: true }).toBuffer();
    fs.writeFileSync(tmp, buffer);
    try {
      fs.renameSync(tmp, input);
      console.log(file, Math.round(before / 1024) + 'KB ->', Math.round(buffer.length / 1024) + 'KB');
    } catch (err) {
      console.log(file, 'SKIPPED (locked):', err.code);
    }
  }
})();
