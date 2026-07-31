import { existsSync, mkdirSync, cpSync, rmSync } from 'fs';
import { join } from 'path';

const root = process.cwd();
const sourceDir = join(root, 'public', 'build');
const targetDir = join(root, 'dist');

if (!existsSync(sourceDir)) {
  console.error(`Build output directory not found: ${sourceDir}`);
  process.exit(1);
}

rmSync(targetDir, { recursive: true, force: true });
mkdirSync(targetDir, { recursive: true });
cpSync(sourceDir, targetDir, { recursive: true });

console.log(`Copied build output to ${targetDir}`);
