/** A local static preview server, not the later PHP backend. No packages needed. */
import http from "node:http";
import fs from "node:fs/promises";
import path from "node:path";
import { fileURLToPath } from "node:url";
const root = path.dirname(fileURLToPath(import.meta.url));
const port = Number(process.env.PORT || 5500);
const types = {
  ".html": "text/html; charset=utf-8",
  ".css": "text/css; charset=utf-8",
  ".js": "text/javascript; charset=utf-8",
  ".svg": "image/svg+xml",
  ".woff2": "font/woff2",
  ".ttf": "font/ttf",
  ".txt": "text/plain; charset=utf-8",
  ".json": "application/json; charset=utf-8",
};
const server = http.createServer(async (req, res) => {
  if (!["GET", "HEAD"].includes(req.method)) {
    res.writeHead(405, {
      "Content-Type": "text/plain; charset=utf-8",
      Allow: "GET, HEAD",
    });
    res.end(
      "Deze lokale preview gebruikt JavaScript. Formulieren worden later door PHP verwerkt.",
    );
    return;
  }
  try {
    const url = new URL(req.url, "http://localhost");
    let name = decodeURIComponent(url.pathname);
    if (name.endsWith("/")) name += "index.html";
    const filename = path.resolve(root, "." + name);
    if (!filename.startsWith(root + path.sep) && filename !== root) {
      res.writeHead(403);
      res.end();
      return;
    }
    let bytes;
    let status = 200;
    let ext = path.extname(filename);
    try {
      bytes = await fs.readFile(filename);
    } catch {
      if (ext !== ".html" && ext !== "") {
        res.writeHead(404);
        res.end();
        return;
      }
      bytes = await fs.readFile(path.join(root, "404.html"));
      bytes = Buffer.from(bytes.toString("utf8").replace("<head>", '<head><base href="/">'));
      status = 404;
      ext = ".html";
    }
    res.writeHead(status, {
      "Content-Type": types[ext] || "application/octet-stream",
      "Cache-Control": "no-store",
      "X-Content-Type-Options": "nosniff",
    });
    res.end(req.method === "HEAD" ? undefined : bytes);
  } catch {
    res.writeHead(400);
    res.end("Ongeldige aanvraag.");
  }
});
server.listen(port, "127.0.0.1", () =>
  console.log(`Pechpunt: http://127.0.0.1:${port}`),
);
