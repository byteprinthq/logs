import { defineExtensionConfig } from '@pterodactyl/sdk/vite';
import { words } from './scripts/lang.mjs';
import { signs } from './scripts/signs.mjs';

export default defineExtensionConfig({ entry: 'src/index.tsx', plugins: [words(), signs()] });
