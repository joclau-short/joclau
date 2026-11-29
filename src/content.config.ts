import { defineCollection } from 'astro:content';
import { glob } from 'astro/loaders';
import { z } from 'astro/zod';

const segmentos = ['financas', 'tecnologia', 'viagens', 'casa', 'auto'] as const;

/** Conteúdo "perene": guias, comparações e análises que vivem dentro de cada hub. */
const artigos = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/artigos' }),
  schema: z.object({
    titulo: z.string(),
    descricao: z.string().max(170),
    segmento: z.enum(segmentos),
    tipo: z.enum(['guia', 'comparacao', 'analise']).default('guia'),
    publicado: z.coerce.date(),
    atualizado: z.coerce.date().optional(),
    destaque: z.boolean().default(false),
    afiliados: z.boolean().default(false),
    faq: z.array(z.object({ p: z.string(), r: z.string() })).default([]),
    imagem: z.string().optional(),
    imagemAlt: z.string().optional(),
    rascunho: z.boolean().default(false),
  }),
});

/** Blog de notícias e dados: atualidade e números sobre os mesmos temas. */
const noticias = defineCollection({
  loader: glob({ pattern: '**/*.md', base: './src/content/noticias' }),
  schema: z.object({
    titulo: z.string(),
    descricao: z.string().max(170),
    segmento: z.enum(segmentos),
    publicado: z.coerce.date(),
    atualizado: z.coerce.date().optional(),
    fontes: z.array(z.object({ nome: z.string(), url: z.string().url() })).default([]),
    imagem: z.string().optional(),
    imagemAlt: z.string().optional(),
    rascunho: z.boolean().default(false),
  }),
});

export const collections = { artigos, noticias };
