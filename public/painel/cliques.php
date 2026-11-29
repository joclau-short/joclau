<?php
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';
require __DIR__ . '/inc/layout.php';
$u = exigir_login();
$pdo = bd();

$dias = (int)($_GET['dias'] ?? 30);
if (!in_array($dias, [1, 7, 30, 90, 365], true)) $dias = 30;
$desde = date('Y-m-d 00:00:00', strtotime('-' . ($dias - 1) . ' days'));

if (isset($_GET['csv'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="cliques-joclau-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['data', 'oferta', 'pagina', 'dispositivo'], ';');
    $st = $pdo->prepare('SELECT data, oferta, pagina, dispositivo FROM cliques WHERE data >= ? ORDER BY data DESC');
    $st->execute([$desde]);
    foreach ($st as $r) fputcsv($out, $r, ';');
    exit;
}

$st = $pdo->prepare("SELECT c.oferta, COALESCE(o.marca, c.oferta) marca, COUNT(*) n,
    SUM(CASE WHEN c.dispositivo = 'telemovel' THEN 1 ELSE 0 END) movel
  FROM cliques c LEFT JOIN ofertas o ON o.id = c.oferta WHERE c.data >= ? GROUP BY c.oferta ORDER BY n DESC");
$st->execute([$desde]);
$porOferta = $st->fetchAll();

$st = $pdo->prepare('SELECT c.data, COALESCE(o.marca, c.oferta) marca, c.pagina, c.dispositivo FROM cliques c LEFT JOIN ofertas o ON o.id = c.oferta WHERE c.data >= ? ORDER BY c.data DESC LIMIT 200');
$st->execute([$desde]);
$recentes = $st->fetchAll();

cabecalho('Cliques', $u, 'cliques');
?>
<div class="titulo-acoes">
  <h1>Cliques em ofertas</h1>
  <a class="botao botao--contorno" href="?dias=<?= $dias ?>&csv=1">Exportar CSV</a>
</div>
<p class="filtros">
  <?php foreach ([1 => 'Hoje', 7 => '7 dias', 30 => '30 dias', 90 => '90 dias', 365 => '1 ano'] as $d => $n): ?>
    <a href="?dias=<?= $d ?>" class="<?= $dias === $d ? 'ativo' : '' ?>"><?= $n ?></a>
  <?php endforeach; ?>
</p>
<p class="ajuda">Contamos cliques nos botões e links de ofertas (<code>/ir/…</code>). Não guardamos IPs nem dados pessoais dos visitantes. Robôs conhecidos são ignorados. Para saber quantas vendas resultaram, consulta o painel de cada rede de afiliados.</p>

<section class="cartao">
  <h2>Por oferta</h2>
  <?php if (!$porOferta): ?><p class="vazio">Sem cliques neste período.</p><?php else: ?>
  <table class="tabela"><thead><tr><th>Oferta</th><th class="num">Cliques</th><th class="num">Telemóvel</th></tr></thead><tbody>
    <?php foreach ($porOferta as $r): ?><tr><td><?= e($r['marca']) ?></td><td class="num"><?= (int)$r['n'] ?></td><td class="num"><?= round($r['movel'] / max(1, $r['n']) * 100) ?>%</td></tr><?php endforeach; ?>
  </tbody></table><?php endif; ?>
</section>

<section class="cartao">
  <h2>Últimos cliques</h2>
  <?php if (!$recentes): ?><p class="vazio">Sem cliques neste período.</p><?php else: ?>
  <table class="tabela"><thead><tr><th>Data</th><th>Oferta</th><th>Página de origem</th><th>Dispositivo</th></tr></thead><tbody>
    <?php foreach ($recentes as $r): ?><tr><td><?= e(date('d/m/Y H:i', strtotime($r['data']))) ?></td><td><?= e($r['marca']) ?></td><td><?= e($r['pagina'] ?: '—') ?></td><td><?= e($r['dispositivo']) ?></td></tr><?php endforeach; ?>
  </tbody></table><?php endif; ?>
</section>
<?php rodape();
