const sharp = require('sharp');
const fs = require('fs');
const path = require('path');

const baseDir = __dirname;

const filesToOptimize = [
  'assets/images/industries/Distribution1.png',
  'assets/images/industries/FinancialServices.png',
  'assets/images/industries/Manufacturing.png',
  'assets/images/industries/NonProfit.png',
  'assets/images/industries/Professional Services.png',
  'assets/images/industries/Retail.png',
];

async function optimizeImages() {
  for (const file of filesToOptimize) {
    const filePath = path.join(baseDir, file);
    if (!fs.existsSync(filePath)) {
      console.log(`Skipping ${file}, not found`);
      continue;
    }
    
    console.log(`Optimizing ${file}...`);
    const tempPath = filePath + '.temp.png';
    
    try {
      const metadata = await sharp(filePath).metadata();
      
      let transform = sharp(filePath);
      
      // If width is larger than 1200, resize it. 
      if (metadata.width > 800) {
        transform = transform.resize({ width: 800, withoutEnlargement: true });
      }
      
      if (file.endsWith('.png')) {
        transform = transform.png({ quality: 80, compressionLevel: 9 });
      }
      
      await transform.toFile(tempPath);
      
      fs.unlinkSync(filePath);
      fs.renameSync(tempPath, filePath);
      console.log(`Done optimizing ${file}`);
      
    } catch (err) {
      console.error(`Error optimizing ${file}:`, err);
    }
  }
}

optimizeImages();
