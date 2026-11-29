// @ts-check
import { defineConfig } from 'astro/config';
import sitemap from '@astrojs/sitemap';
import rehypeAfiliados from './src/lib/rehype-afiliados.mjs';

export default defineConfig({
  site: 'https://joclau.com',
  trailingSlash: 'always',
  build: { format: 'directory' },
  compressHTML: true,
  markdown: { rehypePlugins: [rehypeAfiliados] },
  integrations: [
    sitemap({
      // As páginas de redirecionamento de afiliados nunca entram no sitemap
      filter: (page) => !page.includes('/ir/') && !page.includes('/painel/') && !page.includes('/pesquisa/'),
      i18n: { defaultLocale: 'pt', locales: { pt: 'pt-PT' } },
    }),
  ],
});
