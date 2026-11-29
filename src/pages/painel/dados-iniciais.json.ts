import type { APIRoute } from 'astro';
import { OFERTAS } from '../../data/ofertas';
import { SEGMENTOS } from '../../data/site';

/** Lista inicial de ofertas, importada pelo painel na primeira utilização. */
export const GET: APIRoute = () =>
  new Response(JSON.stringify({ ofertas: OFERTAS, segmentos: SEGMENTOS.map((s) => ({ slug: s.slug, nome: s.nome })) }), {
    headers: { 'Content-Type': 'application/json; charset=utf-8' },
  });
