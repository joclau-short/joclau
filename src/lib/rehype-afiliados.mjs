/**
 * Nos ficheiros Markdown basta escrever um link normal para /ir/<id>/.
 * Este plugin marca esses links como patrocinados (exigência da Google)
 * e abre-os num separador novo. Links externos normais ficam com noopener.
 */
export default function rehypeAfiliados() {
  return (tree) => {
    const visitar = (no) => {
      if (no.type === 'element' && no.tagName === 'a' && typeof no.properties?.href === 'string') {
        const href = no.properties.href;
        if (href.startsWith('/ir/')) {
          no.properties.rel = ['sponsored', 'nofollow', 'noopener'];
          no.properties.target = '_blank';
          no.properties.className = [...(no.properties.className ?? []), 'link-afiliado'];
        } else if (/^https?:\/\//.test(href) && !href.includes('joclau.com')) {
          no.properties.rel = ['noopener'];
          no.properties.target = '_blank';
        }
      }
      (no.children ?? []).forEach(visitar);
    };
    visitar(tree);
  };
}
