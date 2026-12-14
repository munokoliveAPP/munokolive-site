// Icône du site : logo officiel complet (aigle + lettrage + pastilles + « 1er Plateforme »)
// sur fond blanc, pour que les symboles restent visibles.
const sharp = require('sharp');

(async () => {
  const logo = await sharp('munokolive-theme/assets/img/logo.png')
    .resize({ width: 470 })
    .png()
    .toBuffer();

  await sharp({ create: { width: 512, height: 512, channels: 4, background: '#FFFFFF' } })
    .composite([{ input: logo, gravity: 'center' }])
    .png({ compressionLevel: 9 })
    .toFile('munokolive-theme/assets/img/favicon.png');

  const m = await sharp('munokolive-theme/assets/img/favicon.png').metadata();
  console.log('favicon', m.width + 'x' + m.height);
})();
