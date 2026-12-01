import fs from "node:fs/promises";
import path from "node:path";
import { fileURLToPath } from "node:url";
const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const html = [];
async function walk(dir) {
  for (const entry of await fs.readdir(dir, { withFileTypes: true })) {
    const name = path.join(dir, entry.name);
    if (entry.isDirectory()) {
      if (!["node_modules", ".git"].includes(entry.name)) await walk(name);
    } else if (name.endsWith(".html")) html.push(name);
  }
}
await walk(root);
const errors = [];
let localLinks = 0;
for (const file of html) {
  const text = await fs.readFile(file, "utf8");
  if (!text.includes('name="viewport"'))
    errors.push(`${file}: viewport ontbreekt`);
  for (const [, url] of text.matchAll(/(?:src|srcset|href|action)="([^"]+)"/g)) {
    if (/^(?:https?:|mailto:|tel:|#|data:)/.test(url)) continue;
    const clean = decodeURIComponent(url.split(/[?#]/)[0]);
    if (!clean) continue;
    localLinks++;
    try {
      const s = await fs.stat(path.resolve(path.dirname(file), clean));
      if (!s.isFile() || !s.size) errors.push(`${file}: leeg doel ${url}`);
    } catch {
      errors.push(`${file}: ontbrekend doel ${url}`);
    }
  }
  if (/type="password"/.test(text) && /method="get"/.test(text))
    errors.push(`${file}: wachtwoord mag niet met GET worden verstuurd`);
  if (/figma\.com\/api\/mcp\/asset/.test(text))
    errors.push(`${file}: tijdelijk assetadres`);
}
if (errors.length) {
  console.error(errors.join("\n"));
  process.exitCode = 1;
} else
  console.log(
    `${html.length} HTML-pagina's, ${localLinks} lokale verwijzingen en alle bijbehorende assets gecontroleerd.`,
  );
