import rss from '@astrojs/rss';
import type { APIContext } from 'astro';
import { SITE } from '../../data/site';
import { noticiasPublicadas, urlNoticia } from '../../lib/util';

export async function GET(context: APIContext) {
  const noticias = await noticiasPublicadas();
  return rss({
    title: `${SITE.nome} — Notícias e dados`,
    description: SITE.descricao,
    site: context.site ?? SITE.url,
    customData: '<language>pt-PT</language>',
    items: noticias.map((n) => ({
      title: n.data.titulo,
      description: n.data.descricao,
      pubDate: n.data.publicado,
      link: urlNoticia(n),
    })),
  });
}
