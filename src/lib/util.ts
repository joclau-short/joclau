import { readFileSync } from 'node:fs';
import { getCollection, type CollectionEntry } from 'astro:content';

export const dataPT = (d: Date) =>
  new Intl.DateTimeFormat('pt-PT', { day: 'numeric', month: 'long', year: 'numeric' }).format(d);

export const isoDate = (d: Date) => d.toISOString();

export const tempoLeitura = (entrada: { body?: string; filePath?: string } | string = '') => {
  let texto = typeof entrada === 'string' ? entrada : entrada.body ?? '';
  if (!texto && typeof entrada !== 'string' && entrada.filePath) {
    try { texto = readFileSync(entrada.filePath, 'utf8'); } catch { texto = ''; }
  }
  const palavras = texto.trim().split(/\s+/).length;
  return Math.max(1, Math.ceil(palavras / 200));
};

export const urlArtigo = (a: CollectionEntry<'artigos'>) => `/${a.data.segmento}/${a.id}/`;
export const urlNoticia = (n: CollectionEntry<'noticias'>) => `/noticias/${n.id}/`;

const porData = <T extends { data: { publicado: Date } }>(a: T, b: T) =>
  b.data.publicado.getTime() - a.data.publicado.getTime();

export async function artigosPublicados() {
  return (await getCollection('artigos', (e) => !e.data.rascunho)).sort(porData);
}

export async function noticiasPublicadas() {
  return (await getCollection('noticias', (e) => !e.data.rascunho)).sort(porData);
}

export const TIPO_LABEL: Record<string, string> = {
  guia: 'Guia',
  comparacao: 'Comparação',
  analise: 'Análise',
};

export const cartaoArtigo = (a: CollectionEntry<'artigos'>) => ({
  url: urlArtigo(a), titulo: a.data.titulo, descricao: a.data.descricao, segmento: a.data.segmento,
  etiqueta: TIPO_LABEL[a.data.tipo], imagem: a.data.imagem, imagemAlt: a.data.imagemAlt,
});
export const cartaoNoticia = (n: CollectionEntry<'noticias'>) => ({
  url: urlNoticia(n), titulo: n.data.titulo, descricao: n.data.descricao, segmento: n.data.segmento,
  data: n.data.publicado, imagem: n.data.imagem, imagemAlt: n.data.imagemAlt,
});
