// Dev helper: drive headless Edge through CDP. Usage: node tools/cdp.mjs <script.json>
import { spawn } from 'node:child_process';
import fs from 'node:fs';
const steps = JSON.parse(fs.readFileSync(process.argv[2], 'utf8'));
const EDGE = 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe';
const port = 9300 + Math.floor(Math.random() * 500);
const proc = spawn(EDGE, ['--headless=new', '--disable-gpu', `--remote-debugging-port=${port}`, `--user-data-dir=${process.env.TEMP}/yw-cdp-${port}`, '--window-size=1440,900', 'about:blank'], { stdio: 'ignore' });
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
let targets; for (let i = 0; i < 50; i++) { try { targets = await (await fetch(`http://127.0.0.1:${port}/json`)).json(); if (targets.length) break; } catch {} await sleep(200); }
const page = targets.find((t) => t.type === 'page');
const ws = new WebSocket(page.webSocketDebuggerUrl); await new Promise((r) => (ws.onopen = r));
let id = 0; const pending = new Map(); const logs = [];
ws.onmessage = (m) => { const d = JSON.parse(m.data); if (d.id && pending.has(d.id)) { pending.get(d.id)(d); pending.delete(d.id); }
  if (d.method === 'Runtime.consoleAPICalled' && ['error', 'warning'].includes(d.params.type)) logs.push(d.params.type + ': ' + d.params.args.map((a) => a.value ?? a.description).join(' '));
  if (d.method === 'Runtime.exceptionThrown') logs.push('EXC: ' + (d.params.exceptionDetails.exception?.description || d.params.exceptionDetails.text));
  if (d.method === 'Network.responseReceived' && d.params.response.status >= 400) logs.push(`HTTP ${d.params.response.status} ${d.params.response.url}`); };
const send = (method, params = {}) => new Promise((r) => { const i = ++id; pending.set(i, r); ws.send(JSON.stringify({ id: i, method, params })); });
await send('Page.enable'); await send('Runtime.enable'); await send('Network.enable');
const evalJs = async (expr) => { const r = await send('Runtime.evaluate', { expression: expr, awaitPromise: true, returnByValue: true }); return r.result?.result?.value ?? r.result?.exceptionDetails?.text; };
for (const s of steps) {
  if (s.size) await send('Emulation.setDeviceMetricsOverride', { width: s.size[0], height: s.size[1], deviceScaleFactor: 1, mobile: s.size[0] < 600 });
  if (s.goto) { await send('Page.navigate', { url: s.goto }); await sleep(s.wait ?? 2500); }
  if (s.eval) { const v = await evalJs(s.eval); console.log('eval:', JSON.stringify(v)?.slice(0, +(process.env.CDP_MAX || 600))); if (s.wait && !s.goto) await sleep(s.wait); }
  if (s.shot) {
    const h = s.full ? await evalJs('Math.max(document.documentElement.scrollHeight, 900)') : (s.size ? s.size[1] : 900);
    if (s.full) await send('Emulation.setDeviceMetricsOverride', { width: s.size ? s.size[0] : 1440, height: Math.min(h, 7000), deviceScaleFactor: 1, mobile: false });
    const r = await send('Page.captureScreenshot', { format: 'png' }); fs.writeFileSync(s.shot, Buffer.from(r.result.data, 'base64')); console.log('shot', s.shot);
  }
}
console.log('console issues:', logs.length ? '\n' + [...new Set(logs)].join('\n') : 'none');
ws.close(); proc.kill();
