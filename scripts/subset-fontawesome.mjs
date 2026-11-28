// Generates a Font Awesome subset CSS containing only the icons used in resources/views.
// Usage: node scripts/subset-fontawesome.mjs
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const srcCss = path.join(root, 'public/vendor/font-awesome/css/all.min.css');
const outCss = path.join(root, 'public/vendor/font-awesome/css/subset.min.css');
const viewsDir = path.join(root, 'resources/views');

// Recursively collect .blade.php files
function walk(dir, files = []) {
    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        const full = path.join(dir, entry.name);
        if (entry.isDirectory()) walk(full, files);
        else if (entry.name.endsWith('.blade.php')) files.push(full);
    }
    return files;
}

// Extract every "fa-xxx" token used in views (after a fas/far/fab/fa class)
const iconRegex = /\bfa-([a-z0-9-]+)\b/g;
const skipTokens = new Set(['fw', 'lg', 'xs', 'sm', 'spin', 'pulse', 'border', 'pull-left', 'pull-right', 'rotate-90', 'rotate-180', 'rotate-270', 'flip-horizontal', 'flip-vertical', '2x', '3x', '4x', '5x', '6x', '7x', '8x', '9x', '10x', 'solid-900', 'regular-400', 'brands-400', 'v4compatibility']);
const used = new Set();
for (const file of walk(viewsDir)) {
    const content = fs.readFileSync(file, 'utf8');
    let m;
    while ((m = iconRegex.exec(content)) !== null) {
        const name = m[1];
        if (!skipTokens.has(name) && !/^\d/.test(name)) used.add(name);
    }
}

console.log(`Found ${used.size} unique icon tokens in views.`);

const css = fs.readFileSync(srcCss, 'utf8');

// An icon rule can group several selectors: ".fa-a:before,.fa-b:before{content:\"\\fXXX\"}".
// The whole selector list must be matched; otherwise dropped names stay behind and
// attach to the next rule, showing the wrong icon.
const iconRule = /(?:\.fa-[a-z0-9-]+:before,)*\.fa-[a-z0-9-]+:before\{content:"(?:\\.|[^"\\])*"\}/gi;

// Find the cut point: keep everything before the first icon rule, then only matching ones.
const cutIndex = css.search(new RegExp(iconRule.source, 'i'));
if (cutIndex === -1) {
    console.error('Could not detect icon block start.');
    process.exit(1);
}
const prefix = css.slice(0, cutIndex);
const iconsBlock = css.slice(cutIndex);

let kept = 0;
let dropped = 0;
const filtered = iconsBlock.replace(iconRule, (rule) => {
    const names = [...rule.slice(0, rule.indexOf('{')).matchAll(/\.fa-([a-z0-9-]+):before/gi)].map((m) => m[1]);
    if (names.some((name) => used.has(name))) {
        kept++;
        return rule;
    }
    dropped++;
    return '';
});

const output = prefix + filtered + '\n';
fs.writeFileSync(outCss, output, 'utf8');

const before = fs.statSync(srcCss).size;
const after = fs.statSync(outCss).size;
console.log(`Kept ${kept} icon rules, dropped ${dropped}.`);
console.log(`Original: ${before} bytes -> Subset: ${after} bytes (${Math.round((1 - after / before) * 100)}% smaller).`);
console.log(`Wrote: ${outCss}`);

// Sanity check: verify each used icon is present
const missing = [];
for (const name of used) {
    if (!new RegExp(`\\.fa-${name}:before\\{`).test(output) && !new RegExp(`\\.fa-${name}\\b`).test(output)) {
        missing.push(name);
    }
}
if (missing.length) {
    console.warn('WARNING: icons referenced in views but not found in CSS:', missing.join(', '));
}
