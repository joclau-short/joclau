# joclau.com

Site de afiliação multi-segmento (Finanças e Seguros, Tecnologia, Viagens, Casa e Energia, Auto e Mobilidade, Notícias e dados), feito em [Astro](https://astro.build): gera HTML estático, rápido e otimizado para SEO.

## Comandos

```bash
npm install        # instalar dependências (uma vez)
npm run dev        # pré-visualizar em http://localhost:4321 enquanto editas
npm run build      # gerar o site final na pasta dist/
```

## Onde está cada coisa

| O quê | Onde |
|---|---|
| Nome, slogan, e-mail, segmentos (hubs) | `src/data/site.ts` |
| Links de afiliados (um sítio só) | `src/data/ofertas.ts` |
| Guias, comparações e análises | `src/content/artigos/*.md` |
| Notícias e dados (blog) | `src/content/noticias/*.md` |
| Calculadoras | `src/pages/ferramentas/` |
| Aspeto visual | `src/styles/global.css` |
| Regras do servidor (HTTPS, cache, redirecionamentos) | `public/.htaccess` |

## Escrever um artigo

Cria `src/content/artigos/nome-do-artigo.md`:

```md
---
titulo: "Título com a palavra-chave principal"
descricao: "Resumo até 170 caracteres, aparece no Google."
segmento: financas          # financas | tecnologia | viagens | casa | auto
tipo: guia                  # guia | comparacao | analise
publicado: 2026-12-01
afiliados: true             # mostra o aviso de transparência
faq:
  - p: "Pergunta?"
    r: "Resposta."
---

Texto em Markdown. Links de afiliado: [Revolut](/ir/revolut/)
```

O URL fica `/financas/nome-do-artigo/`. As notícias vão para `src/content/noticias/` e aceitam `fontes:` (nome + url).

## Links de afiliado

Nunca colar o link do parceiro no artigo. Usa sempre `/ir/<id>/` e regista o link em `src/data/ofertas.ts`. Quando um programa for aprovado, troca o `url` e põe `aprovado: true`: todos os artigos ficam atualizados. Estes links levam `rel="sponsored nofollow"` automaticamente e as páginas `/ir/` não são indexadas.

## SEO incluído

Títulos e descrições por página, URL canónico, Open Graph e Twitter, dados estruturados (Article, NewsArticle, BreadcrumbList, FAQPage, WebSite, Organization, WebApplication), sitemap automático, robots.txt, feed RSS das notícias (`/noticias/rss.xml`), HTTPS e sem-www forçados, cache e compressão.

## Publicar no Hostinger

**Manual:** `npm run build`, depois no hPanel → Gestor de Ficheiros → `public_html`, carrega o conteúdo de `dist/` (incluindo o `.htaccess`).

**Automático:** repositório `joclau-short/joclau`. Cada alteração no ramo `main` (incluindo artigos guardados no editor em `/painel/editor/`) é construída e publicada pelo GitHub Actions via uma conta FTP dedicada ao joclau.com (ver `.github/workflows/deploy.yml`).

## Depois de publicar

1. Google Search Console: adicionar `joclau.com` e submeter `https://joclau.com/sitemap-index.xml`.
2. Candidatar-se às redes de afiliados (Tradedoubler, Awin, Impact).
3. Rever todos os textos antes de os promover: confirmar factos, condições e preços.
