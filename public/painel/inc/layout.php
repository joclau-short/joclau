<?php
if (!defined('JOCLAU')) { http_response_code(403); exit; }

function cabecalho(string $titulo, ?array $u = null, string $ativo = ''): void {
    $naoLidas = 0;
    if ($u) $naoLidas = (int)bd()->query('SELECT COUNT(*) FROM mensagens WHERE lida = 0')->fetchColumn();
    $menu = [
        'index' => ['Resumo', '/painel/'],
        'ofertas' => ['Ofertas e links', '/painel/ofertas.php'],
        'visitas' => ['Visitas', '/painel/visitas.php'],
        'cliques' => ['Cliques', '/painel/cliques.php'],
        'mensagens' => ['Mensagens' . ($naoLidas ? " <b class=\"bolha\">$naoLidas</b>" : ''), '/painel/mensagens.php'],
        'artigos' => ['Artigos', '/painel/artigos.php'],
        'conta' => ['Conta', '/painel/conta.php'],
    ];
    ?><!doctype html>
<html lang="pt-PT">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($titulo) ?> · Painel Joclau</title>
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/painel/painel.css">
</head>
<body class="<?= $u ? 'com-menu' : 'sem-menu' ?>">
<?php if ($u): ?>
<aside class="lado">
  <a href="/painel/" class="marca"><img src="/favicon.svg" alt="" width="30" height="30"> <span>joclau</span> <small>painel</small></a>
  <nav>
    <?php foreach ($menu as $k => [$nome, $url]): ?>
      <a href="<?= $url ?>" class="<?= $ativo === $k ? 'ativo' : '' ?>"><?= $nome ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="lado__rodape">
    <a href="/" target="_blank" rel="noopener">Ver site ↗</a>
    <span><?= e($u['email']) ?></span>
    <form method="post" action="/painel/sair.php"><?= campo_csrf() ?><button class="ligacao">Terminar sessão</button></form>
  </div>
</aside>
<?php endif; ?>
<main class="conteudo">
  <?php if (!empty($_SESSION['aviso'])): [$t, $m] = $_SESSION['aviso']; unset($_SESSION['aviso']); ?>
    <div class="aviso aviso--<?= e($t) ?>"><?= e($m) ?></div>
  <?php endif; ?>
<?php
}

function rodape(): void {
    echo "</main>\n</body>\n</html>";
}
