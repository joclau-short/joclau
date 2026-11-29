<?php
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';
require __DIR__ . '/inc/layout.php';
$u = exigir_login();
$pdo = bd();

$dias = (int)($_GET['dias'] ?? 30);
if (!in_array($dias, [1, 7, 30, 90, 365], true)) $dias = 30;
$desde = date('Y-m-d 00:00:00', strtotime('-' . ($dias - 1) . ' days'));
$q = fn(string $sql) => (function () use ($pdo, $sql, $desde) { $st = $pdo->prepare($sql); $st->execute([':d' => $desde]); return $st->fetchAll(); })();

$total = (int)($q('SELECT COUNT(*) n FROM visitas WHERE data >= :d')[0]['n'] ?? 0);
$unicos = (int)($q('SELECT COUNT(DISTINCT visitante || substr(data,1,10)) n FROM visitas WHERE data >= :d')[0]['n'] ?? 0);
$cliquesTot = (int)($q('SELECT COUNT(*) n FROM cliques WHERE data >= :d')[0]['n'] ?? 0);

// Por dia
$nDias = min($dias, 90);
$porDia = [];
for ($i = $nDias - 1; $i >= 0; $i--) $porDia[date('Y-m-d', strtotime("-$i days"))] = 0;
foreach ($q('SELECT substr(data,1,10) d, COUNT(*) n FROM visitas WHERE data >= :d GROUP BY d') as $r) if (isset($porDia[$r['d']])) $porDia[$r['d']] = (int)$r['n'];
$max = max(1, max($porDia ?: [0]));

$paginas = $q("SELECT v.pagina, COUNT(*) n,
    (SELECT COUNT(*) FROM cliques c WHERE c.pagina = v.pagina AND c.data >= :d) cl
  FROM visitas v WHERE v.data >= :d GROUP BY v.pagina ORDER BY n DESC LIMIT 25");
$origens = $q("SELECT CASE WHEN origem = '' THEN '(direto / desconhecido)' ELSE origem END o, COUNT(*) n FROM visitas WHERE data >= :d GROUP BY o ORDER BY n DESC LIMIT 15");
$disp = $q('SELECT dispositivo, COUNT(*) n FROM visitas WHERE data >= :d GROUP BY dispositivo ORDER BY n DESC');

cabecalho('Visitas', $u, 'visitas');
?>
<h1>Visitas ao site</h1>
<p class="filtros">
  <?php foreach ([1 => 'Hoje', 7 => '7 dias', 30 => '30 dias', 90 => '90 dias', 365 => '1 ano'] as $d => $n): ?>
    <a href="?dias=<?= $d ?>" class="<?= $dias === $d ? 'ativo' : '' ?>"><?= $n ?></a>
  <?php endforeach; ?>
</p>
<p class="ajuda">Contagem anónima, sem cookies nem IPs guardados. Robôs conhecidos são ignorados. As tuas próprias visitas também contam: abre o site numa janela privada se não as quiseres misturar.</p>

<div class="kpis">
  <div class="kpi"><span>Visualizações de páginas</span><b><?= $total ?></b></div>
  <div class="kpi"><span>Visitantes únicos por dia (soma)</span><b><?= $unicos ?></b></div>
  <div class="kpi"><span>Cliques em ofertas</span><b><?= $cliquesTot ?></b></div>
  <div class="kpi"><span>Taxa de clique</span><b><?= $total ? str_replace('.', ',', (string)round($cliquesTot / $total * 100, 1)) : 0 ?>%</b></div>
</div>

<?php if ($dias > 1): ?>
<section class="cartao">
  <h2>Visualizações por dia</h2>
  <div class="grafico" style="grid-template-columns:repeat(<?= count($porDia) ?>,1fr)" role="img" aria-label="Visualizações por dia">
    <?php foreach ($porDia as $d => $n): ?>
      <div class="grafico__barra" style="--h:<?= round($n / $max * 100) ?>%" title="<?= e(date('d/m', strtotime($d))) ?>: <?= $n ?>"><span><?= count($porDia) <= 31 && $n ? $n : '' ?></span></div>
    <?php endforeach; ?>
  </div>
  <div class="grafico__eixo"><span><?= e(date('d/m', strtotime(array_key_first($porDia)))) ?></span><span>hoje</span></div>
</section>
<?php endif; ?>

<section class="cartao">
  <h2>Páginas mais vistas</h2>
  <?php if (!$paginas): ?><p class="vazio">Sem visitas neste período.</p><?php else: ?>
  <table class="tabela"><thead><tr><th>Página</th><th class="num">Visualizações</th><th class="num">Cliques em ofertas</th><th class="num">Taxa</th></tr></thead><tbody>
    <?php foreach ($paginas as $r): ?>
      <tr><td><a href="<?= e($r['pagina']) ?>" target="_blank" rel="noopener"><?= e($r['pagina']) ?></a></td><td class="num"><?= (int)$r['n'] ?></td><td class="num"><?= (int)$r['cl'] ?></td><td class="num"><?= $r['n'] ? str_replace('.', ',', (string)round($r['cl'] / $r['n'] * 100, 1)) : 0 ?>%</td></tr>
    <?php endforeach; ?>
  </tbody></table><?php endif; ?>
</section>

<div class="duas">
  <section class="cartao">
    <h2>De onde vêm</h2>
    <?php if (!$origens): ?><p class="vazio">Sem dados.</p><?php else: ?>
    <table class="tabela"><thead><tr><th>Origem</th><th class="num">Visitas</th></tr></thead><tbody>
      <?php foreach ($origens as $r): ?><tr><td><?= e($r['o']) ?></td><td class="num"><?= (int)$r['n'] ?></td></tr><?php endforeach; ?>
    </tbody></table><?php endif; ?>
  </section>
  <section class="cartao">
    <h2>Dispositivos</h2>
    <?php if (!$disp): ?><p class="vazio">Sem dados.</p><?php else: ?>
    <table class="tabela"><thead><tr><th>Tipo</th><th class="num">Visitas</th><th class="num">%</th></tr></thead><tbody>
      <?php foreach ($disp as $r): ?><tr><td><?= e(ucfirst($r['dispositivo'])) ?></td><td class="num"><?= (int)$r['n'] ?></td><td class="num"><?= $total ? round($r['n'] / $total * 100) : 0 ?>%</td></tr><?php endforeach; ?>
    </tbody></table><?php endif; ?>
  </section>
</div>
<?php rodape();
