import { createHash } from 'node:crypto';
import { mkdir, readFile, writeFile } from 'node:fs/promises';
import { fileURLToPath } from 'node:url';

// Published SIL/Keyman engine, not a replacement implementation of its rules.
export const engineVersion = '18.0.252';
export const engineURL = `https://s.keyman.com/kmw/engine/${engineVersion}/keymanweb.js`;
export const engineSHA256 = '80f60e6c4cc463a7e2d59e0907665b89a9ffe6611652cda27c17a56b2130464e';
export const enginePath = new URL('.cache/keymanweb.js', import.meta.url);

const hash = data => createHash('sha256').update(data).digest('hex');
export async function prepareEngine() {
  let data;
  try { data = await readFile(enginePath); } catch (error) {
    if (error.code !== 'ENOENT') throw error;
  }
  if (data && hash(data) === engineSHA256) return;
  const response = await fetch(engineURL, { signal: AbortSignal.timeout(60000) });
  if (!response.ok) throw new Error(`Keyman engine download failed: HTTP ${response.status}`);
  data = Buffer.from(await response.arrayBuffer());
  if (hash(data) !== engineSHA256) throw new Error('Published Keyman engine checksum mismatch');
  await mkdir(new URL('.cache/', import.meta.url), { recursive: true });
  await writeFile(enginePath, data);
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  await prepareEngine();
  console.log(`Verified official KeymanWeb ${engineVersion} (${engineSHA256})`);
}
