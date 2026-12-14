const sharp = require('sharp');
(async () => {
  const src = await sharp('munokolive-theme/assets/img/logo.png').ensureAlpha().raw().toBuffer({ resolveWithObject: true });
  const { data, info } = src;
  const counts = {};
  for (let i = 0; i < data.length; i += 4) {
    if (data[i + 3] < 200) continue;
    const key = [data[i], data[i+1], data[i+2]].map(v => Math.round(v / 10) * 10).join(',');
    counts[key] = (counts[key] || 0) + 1;
  }
  Object.entries(counts).sort((a, b) => b[1] - a[1]).slice(0, 12).forEach(([k, v]) => {
    const [r, g, b] = k.split(',').map(Number);
    console.log('#' + [r,g,b].map(x => Math.min(255,x).toString(16).padStart(2,'0')).join(''), v);
  });
})();
