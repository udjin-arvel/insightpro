import { copyFileSync, cpSync, existsSync, mkdirSync, readdirSync, rmSync, writeFileSync } from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const src = path.join(root, "dist", "client");
const dest = path.resolve(root, "..", "public", "_site");
const indexOut = path.resolve(root, "..", "storage", "landing-index.html");
const excursionOut = path.resolve(root, "..", "storage", "excursion-index.html");
const clientAcquisitionOut = path.resolve(root, "..", "storage", "client-acquisition-index.html");

const siteHtaccess = `# Главная отдаётся только с /. Если index.html остался в каталоге — на корень.
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^index\\.html$ / [R=301,L]
</IfModule>
`;

if (!existsSync(src)) {
  console.error(`Build output not found: ${src}. Run vite build first.`);
  process.exit(1);
}

rmSync(dest, { recursive: true, force: true });
mkdirSync(dest, { recursive: true });
mkdirSync(path.dirname(indexOut), { recursive: true });

function copyPrerenderPage(relativeHtmlPath, destination) {
  const from = path.join(src, relativeHtmlPath);
  if (existsSync(from)) {
    copyFileSync(from, destination);
    console.log(`Landing HTML -> ${destination}`);
  }
}

for (const entry of readdirSync(src)) {
  if (entry === "index.html") {
    copyFileSync(path.join(src, entry), indexOut);
    continue;
  }
  // Vite puts hashed files in dist/client/_site/assets — merge into public/_site/assets.
  if (entry === "_site") {
    cpSync(path.join(src, entry), dest, { recursive: true });
    continue;
  }
  cpSync(path.join(src, entry), path.join(dest, entry), { recursive: true });
}

writeFileSync(path.join(dest, ".htaccess"), siteHtaccess, "utf8");

copyPrerenderPage(path.join("excursion", "index.html"), excursionOut);
copyPrerenderPage(path.join("client-acquisition", "index.html"), clientAcquisitionOut);

console.log(`Copied static assets ${src} -> ${dest}`);
console.log(`Landing HTML -> ${indexOut}`);