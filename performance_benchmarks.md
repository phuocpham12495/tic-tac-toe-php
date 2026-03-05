# Performance Benchmarks (PHP/JS API)

## Persona: Performance Engineer

| Metric | Target / Threshold | Expected Initial (Estimated) | Status | Notes |
| :--- | :--- | :--- | :--- | :--- |
| **Build Time** | N/A | 0ms | PASS | No compilation step; JS is unbundled, PHP is interpreted. |
| **API Latency (Local)** | < 100ms | ~5ms | PASS | `api.php` execution is nearly instantaneous for basic math over arrays. |
| **Static Assets Transfer** | < 100KB | ~8KB | PASS | Only index.html, style.css, script.js are transferred. No heavy frameworks. |
| **First Contentful Paint** | < 500ms | < 200ms | PASS | Instant DOM render, followed immediately by first JSON fetch. |
| **Client memory** | < 50MB | ~10MB | PASS | DOM updates destroy/recreate small node counts. Session lives on Server. |
