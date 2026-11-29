<?php
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';
require __DIR__ . '/inc/layout.php';
$u = exigir_login();
$pdo = bd();

$conta = fn(string $desde) => (int)$pdo->query("SELECT COUNT(*) FROM cliques WHERE data >= " . $pdo->quote($desde))->fetchColumn();
$hoje = $conta(date('Y-m-d 00:00:00'));
$d7 = $conta(date('Y-m-d 00:00:00', strtotime('-6 days')));
$d30 = $conta(date('Y-m-d 00:00:00', strtotime('-29 days')));
$naoLidas = (int)$pdo->query('SELECT COUNT(*) FROM mensagens WHERE lida = 0')->fetchColumn();
$vis = fn(string $desde) => (int)$pdo->query("SELECT COUNT(*) FROM visitas WHERE data >= " . $pdo->quote($desde))->fetchColumn();
$visHoje = $vis(date('Y-m-d 00:00:00'));
$vis30 = $vis(date('Y-m-d 00:00:00', strtotime('-29 days')));
$unicos30 = (int)$pdo->query("SELECT COUNT(DISTINCT visitante || substr(data,1,10)) FROM visitas WHERE data >= " . $pdo->quote(date('Y-m-d', strtotime('-29 days'))))->fetchColumn();
$taxa = $vis30 ? round($d30 / $vis30 * 100, 1) : 0;
$semLink = (int)$pdo->query("SELECT COUNT(*) FROM ofertas WHERE ativo = 1 AND aprovado = 0")->fetchColumn();

// Cliques por dia (30 dias)
$porDia = [];
for ($i = 29; $i >= 0; $i--) $porDia[date('Y-m-d', strtotime("-$i days"))] = 0;
$st = $pdo->query("SELECT substr(data,1,10) d, COUNT(*) n FROM cliques WHERE data >= " . $pdo->quote(date('Y-m-d', strtotime('-29 days'))) . " GROUP BY d");
foreach ($st as $r) if (isset($porDia[$r['d']])) $porDia[$r['d']] = (int)$r['n'];
$max = max(1, max($porDia));

$topOfertas = $pdo->query("SELECT c.oferta, COALESCE(o.marca, c.oferta) marca, COUNT(*) n FROM cliques c LEFT JOIN ofertas o ON o.id = c.oferta WHERE c.data >= " . $pdo->quote(date('Y-m-d', strtotime('-29 days'))) . " GROUP BY c.oferta ORDER BY n DESC LIMIT 6")->fetchAll();
$topPaginas = $pdo->query("SELECT pagina, COUNT(*) n FROM cliques WHERE data >= " . $pdo->quote(date('Y-m-d', strtotime('-29 days'))) . " AND pagina <> '' GROUP BY pagina ORDER BY n DESC LIMIT 6")->fetchAll();

cabecalho('Resumo', $u, 'index');
?>
<h1>Resumo</h1>
<div class="kpis">
  <a class="kpi kpi--ligacao" href="/painel/visitas.php"><span>Visitas hoje</span><b><?= $visHoje ?></b></a>
  <a class="kpi kpi--ligacao" href="/painel/visitas.php"><span>Visitas · 30 dias</span><b><?= $vis30 ?></b></a>
  <a class="kpi kpi--ligacao" href="/painel/visitas.php"><span>Visitantes únicos/dia · 30 dias</span><b><?= $unicos30 ?></b></a>
  <div class="kpi"><span>Taxa de clique em ofertas</span><b><?= str_replace('.', ',', (string)$taxa) ?>%</b></div>
</div>
<div class="kpis">
  <div class="kpi"><span>Cliques hoje</span><b><?= $hoje ?></b></div>
  <div class="kpi"><span>Últimos 7 dias</span><b><?= $d7 ?></b></div>
  <div class="kpi"><span>Últimos 30 dias</span><b><?= $d30 ?></b></div>
  <a class="kpi kpi--ligacao" href="/painel/mensagens.php"><span>Mensagens por ler</span><b><?= $naoLidas ?></b></a>
</div>

<?php if ($semLink): ?>
<div class="aviso aviso--info"><?= $semLink ?> ofertas ativas ainda não têm link de afiliado aprovado (estão a ir para o site oficial). <a href="/painel/ofertas.php">Atualizar ofertas</a></div>
<?php endif; ?>

<section class="cartao">
  <h2>Cliques em ofertas · últimos 30 dias</h2>
  <div class="grafico" role="img" aria-label="Cliques por dia nos últimos 30 dias">
    <?php foreach ($porDia as $d => $n): ?>
      <div class="grafico__barra" style="--h:<?= round($n / $max * 100) ?>%" title="<?= e(date('d/m', strtotime($d))) ?>: <?= $n ?> cliques"><span><?= $n ?: '' ?></span></div>
    <?php endforeach; ?>
  </div>
  <div class="grafico__eixo"><span><?= date('d/m', strtotime('-29 days')) ?></span><span>hoje</span></div>
</section>

<div class="duas">
  <section class="cartao">
    <h2>Ofertas mais clicadas</h2>
    <?php if (!$topOfertas): ?><p class="vazio">Ainda sem cliques. Assim que alguém clicar num botão de oferta, aparece aqui.</p><?php else: ?>
    <table class="tabela"><thead><tr><th>Oferta</th><th class="num">Cliques</th></tr></thead><tbody>
      <?php foreach ($topOfertas as $r): ?><tr><td><?= e($r['marca']) ?></td><td class="num"><?= (int)$r['n'] ?></td></tr><?php endforeach; ?>
    </tbody></table><?php endif; ?>
  </section>
  <section class="cartao">
    <h2>Páginas que geram mais cliques</h2>
    <?php if (!$topPaginas): ?><p class="vazio">Sem dados ainda.</p><?php else: ?>
    <table class="tabela"><thead><tr><th>Página</th><th class="num">Cliques</th></tr></thead><tbody>
      <?php foreach ($topPaginas as $r): ?><tr><td><a href="<?= e($r['pagina']) ?>" target="_blank" rel="noopener"><?= e($r['pagina']) ?></a></td><td class="num"><?= (int)$r['n'] ?></td></tr><?php endforeach; ?>
    </tbody></table><?php endif; ?>
  </section>
</div>
<?php rodape();
