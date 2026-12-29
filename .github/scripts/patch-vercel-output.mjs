import fs from 'node:fs';
import path from 'node:path';

const functionsDir = path.resolve('.vercel/output/functions');

if (!fs.existsSync(functionsDir)) {
  console.error(`Functions directory not found: ${functionsDir}`);
  process.exit(1);
}

let patchedCount = 0;

function walk(dir) {
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const fullPath = path.join(dir, entry.name);
    if (!entry.isDirectory()) continue;

    if (entry.name.endsWith('.func')) {
      patchFuncDir(fullPath);
    } else {
      walk(fullPath);
    }
  }
}

function patchFuncDir(funcDir) {
  const configPath = path.join(funcDir, '.vc-config.json');
  if (!fs.existsSync(configPath)) return;

  const config = JSON.parse(fs.readFileSync(configPath, 'utf8'));
  if (config.handler !== 'launcher.launcher') return;

  const origLauncher = path.join(funcDir, 'launcher.js');
  const renamedLauncher = path.join(funcDir, 'launcher-orig.cjs');
  const wrapperLauncher = path.join(funcDir, 'launcher.cjs');

  if (!fs.existsSync(origLauncher)) {
    throw new Error(`Expected ${origLauncher} to exist in ${funcDir}`);
  }

  fs.renameSync(origLauncher, renamedLauncher);

  fs.writeFileSync(
    wrapperLauncher,
    `process.env.LAMBDA_TASK_ROOT = process.env.LAMBDA_TASK_ROOT || "/var/task";
const orig = require("./launcher-orig.cjs");

exports.launcher = async (event, context) => {
  const e = { ...event };
  if (Array.isArray(e.body)) {
    e.body = Buffer.from(e.body);
  } else if (typeof e.body === "string") {
    e.body = Buffer.from(e.body, e.isBase64Encoded ? "base64" : "utf8");
  } else {
    e.body = undefined;
  }
  const h = e.headers || {};
  e.host = e.host || h["x-forwarded-host"] || h.host;
  return orig.launcher(e, context);
};
`,
    'utf8'
  );

  config.handler = 'launcher.cjs';
  config.launcherType = 'Nodejs';
  config.awsLambdaHandler = 'launcher.launcher';

  fs.writeFileSync(configPath, JSON.stringify(config, null, 2) + '\n', 'utf8');
  patchedCount++;
  console.log(`Patched ${path.relative(process.cwd(), funcDir)}`);
}

walk(functionsDir);

if (patchedCount === 0) {
  console.error('No .func directories with handler "launcher.launcher" were found.');
  process.exit(1);
}

console.log(`Done. Patched ${patchedCount} function(s).`);
