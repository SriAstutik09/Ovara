import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const rootDir = path.resolve(__dirname, '..');
const publicDir = path.join(rootDir, 'public');
const distDir = path.join(rootDir, 'netlify-dist');

function copyRecursive(src, dest) {
    if (!fs.existsSync(src)) return;
    const stat = fs.statSync(src);
    if (stat.isDirectory()) {
        fs.mkdirSync(dest, { recursive: true });
        for (const entry of fs.readdirSync(src)) {
            copyRecursive(path.join(src, entry), path.join(dest, entry));
        }
    } else {
        fs.mkdirSync(path.dirname(dest), { recursive: true });
        fs.copyFileSync(src, dest);
    }
}

// 1. Copy static assets from public/ into netlify-dist/
fs.mkdirSync(distDir, { recursive: true });
const buildOut = path.join(distDir, 'build');
if (fs.existsSync(buildOut)) {
    fs.rmSync(buildOut, { recursive: true, force: true });
}

for (const item of ['build', 'images', 'downloads', 'models3d', 'favicon.ico', 'robots.txt']) {
    copyRecursive(path.join(publicDir, item), path.join(distDir, item));
}

// 2. Sync Vite hashed asset filenames in pre-rendered HTML files using manifest.json
const manifestPath = path.join(publicDir, 'build', 'manifest.json');
if (fs.existsSync(manifestPath)) {
    const manifest = JSON.parse(fs.readFileSync(manifestPath, 'utf8'));
    const cssFile = manifest['resources/css/app.css']?.file;
    const jsFile = manifest['resources/js/app.js']?.file;

    function patchHtmlFiles(dir) {
        for (const entry of fs.readdirSync(dir)) {
            const full = path.join(dir, entry);
            if (fs.statSync(full).isDirectory()) {
                patchHtmlFiles(full);
            } else if (entry.endsWith('.html')) {
                let html = fs.readFileSync(full, 'utf8');
                if (cssFile) {
                    html = html.replace(/\/build\/assets\/app-[A-Za-z0-9_-]+\.css/g, `/build/${cssFile}`);
                }
                if (jsFile) {
                    html = html.replace(/\/build\/assets\/app-[A-Za-z0-9_-]+\.js/g, `/build/${jsFile}`);
                }
                fs.writeFileSync(full, html, 'utf8');
            }
        }
    }

    patchHtmlFiles(distDir);
    console.log('[Ovara Netlify] Synced static assets and Vite manifest into netlify-dist/');
}
