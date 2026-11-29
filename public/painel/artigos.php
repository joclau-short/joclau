<?php
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';
require __DIR__ . '/inc/layout.php';
$u = exigir_login();

$cfg = (string)@file_get_contents(__DIR__ . '/editor/config.yml');
$ligado = $cfg !== '' && !str_contains($cfg, 'repo: DONO/');
preg_match('/^\s*repo:\s*([^\s#]+)/m', $cfg, $m);
$repo = $m[1] ?? '';

cabecalho('Artigos', $u, 'artigos');
?>
<div class="titulo-acoes">
  <h1>Artigos e notícias</h1>
  <?php if ($ligado): ?><a class="botao" href="/painel/editor/" target="_blank" rel="noopener">Abrir editor ↗</a><?php endif; ?>
</div>

<?php if ($ligado): ?>
<section class="cartao">
  <p class="estado-ok">✓ Editor ligado ao repositório <code><?= e($repo) ?></code></p>
  <ol class="passo-lista">
    <li><span>Abre o <a href="/painel/editor/" target="_blank" rel="noopener">editor</a> e entra com a tua conta GitHub (na primeira vez, com um <em>token</em> pessoal).</span></li>
    <li><span>Cria ou edita um guia ou notícia. Podes carregar a imagem de destaque diretamente no editor.</span></li>
    <li><span>Clica em <strong>Guardar</strong>. Em cerca de 1 a 2 minutos o site é reconstruído e publicado sozinho.</span></li>
  </ol>
  <p class="ajuda">Para links de ofertas dentro do texto, usa <code>/ir/identificador/</code> (vê a lista em <a href="/painel/ofertas.php">Ofertas e links</a>). Marca "Rascunho" para guardar sem publicar.</p>
</section>
<?php else: ?>
<section class="cartao">
  <p class="estado-pendente">● O editor está instalado, mas ainda falta ligá-lo ao GitHub.</p>
  <p class="ajuda">O site é estático (por isso é rápido e seguro). Para publicar artigos a partir daqui, cada alteração é guardada no GitHub, que reconstrói o site e o envia para o Hostinger automaticamente. Passos (uma única vez):</p>
  <ol class="passo-lista">
    <li><span>Criar uma conta gratuita em <a href="https://github.com/signup" target="_blank" rel="noopener">github.com</a> e ligá-la ao Claude (Definições → Conectores → GitHub).</span></li>
    <li><span>Pedir ao Claude para criar o repositório <code>joclau</code> com o código do site e atualizar este editor.</span></li>
    <li><span>No GitHub, em <em>Settings → Secrets → Actions</em>, criar <code>FTP_SERVER</code>, <code>FTP_USERNAME</code> e <code>FTP_PASSWORD</code> com os dados FTP do hPanel (és tu que os introduzes).</span></li>
    <li><span>Criar um <em>token</em> pessoal no GitHub para entrares no editor.</span></li>
  </ol>
</section>
<?php endif; ?>

<section class="cartao">
  <h2>Boas práticas para artigos que posicionam no Google</h2>
  <ul class="ajuda">
    <li>Um tema por artigo, com a pergunta que as pessoas pesquisam no título.</li>
    <li>Responder logo no primeiro parágrafo; depois aprofundar com subtítulos.</li>
    <li>Números sempre com fonte e data. Rever artigos de finanças e seguros pelo menos de 6 em 6 meses.</li>
    <li>Ligar a outros guias e ferramentas do site.</li>
  </ul>
</section>
<?php rodape();
