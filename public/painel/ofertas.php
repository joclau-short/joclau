<?php
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';
require __DIR__ . '/inc/layout.php';
$u = exigir_login();
$pdo = bd();
$redes = ['Tradedoubler', 'Awin', 'Impact', 'Direto', 'Por definir', 'Sem programa'];
$segs = segmentos();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'guardar') {
        $id = strtolower(trim((string)($_POST['id'] ?? '')));
        $url = trim((string)($_POST['url'] ?? ''));
        $erro = '';
        if (!preg_match('/^[a-z0-9-]{2,60}$/', $id)) $erro = 'O identificador só pode ter letras minúsculas, números e hífenes.';
        elseif ($url !== '' && !preg_match('#^https://#i', $url)) $erro = 'O link tem de começar por https://';
        elseif (trim((string)($_POST['marca'] ?? '')) === '') $erro = 'Indica a marca.';
        if ($erro) { aviso($erro, 'erro'); redirecionar('/painel/ofertas.php?editar=' . urlencode($id)); }
        $pdo->prepare('INSERT INTO ofertas (id, marca, segmento, rede, url, aprovado, ativo, notas, atualizado) VALUES (?,?,?,?,?,?,?,?,?)
          ON CONFLICT(id) DO UPDATE SET marca=excluded.marca, segmento=excluded.segmento, rede=excluded.rede, url=excluded.url,
          aprovado=excluded.aprovado, ativo=excluded.ativo, notas=excluded.notas, atualizado=excluded.atualizado')
            ->execute([$id, trim((string)$_POST['marca']), array_key_exists($_POST['segmento'] ?? '', $segs) ? $_POST['segmento'] : 'financas',
                in_array($_POST['rede'] ?? '', $redes, true) ? $_POST['rede'] : 'Por definir', $url,
                !empty($_POST['aprovado']) ? 1 : 0, !empty($_POST['ativo']) ? 1 : 0, trim((string)($_POST['notas'] ?? '')), agora()]);
        aviso('Oferta guardada. O link já está ativo no site.');
        redirecionar('/painel/ofertas.php');
    }
}

$editar = null;
if (isset($_GET['editar'])) {
    $st = $pdo->prepare('SELECT * FROM ofertas WHERE id = ?');
    $st->execute([$_GET['editar']]);
    $editar = $st->fetch() ?: ['id' => '', 'marca' => '', 'segmento' => 'financas', 'rede' => 'Por definir', 'url' => '', 'aprovado' => 0, 'ativo' => 1, 'notas' => ''];
}

$ofertas = $pdo->query("SELECT o.*, (SELECT COUNT(*) FROM cliques c WHERE c.oferta = o.id AND c.data >= " . $pdo->quote(date('Y-m-d', strtotime('-29 days'))) . ") cliques30
  FROM ofertas o ORDER BY o.segmento, o.marca")->fetchAll();

cabecalho('Ofertas e links', $u, 'ofertas');
?>
<div class="titulo-acoes">
  <h1>Ofertas e links de afiliado</h1>
  <a class="botao" href="/painel/ofertas.php?editar=">+ Nova oferta</a>
</div>
<p class="ajuda">Cada oferta tem um endereço fixo no site: <code>joclau.com/ir/<em>identificador</em>/</code>. Quando um programa de afiliados for aprovado, cola aqui o link que a rede te der e marca "Link de afiliado aprovado". A mudança é imediata em todo o site.</p>

<?php if ($editar !== null): $novo = $editar['id'] === ''; ?>
<section class="cartao">
  <h2><?= $novo ? 'Nova oferta' : 'Editar ' . e($editar['marca']) ?></h2>
  <form method="post" class="formulario formulario--grelha">
    <?= campo_csrf() ?><input type="hidden" name="acao" value="guardar">
    <label>Identificador (aparece no link)<input name="id" required pattern="[a-z0-9-]{2,60}" value="<?= e($editar['id']) ?>" <?= $novo ? '' : 'readonly' ?> placeholder="ex.: revolut"></label>
    <label>Marca<input name="marca" required value="<?= e($editar['marca']) ?>"></label>
    <label>Tema<select name="segmento"><?php foreach ($segs as $k => $n): ?><option value="<?= e($k) ?>" <?= $editar['segmento'] === $k ? 'selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?></select></label>
    <label>Rede de afiliados<select name="rede"><?php foreach ($redes as $r): ?><option <?= $editar['rede'] === $r ? 'selected' : '' ?>><?= e($r) ?></option><?php endforeach; ?></select></label>
    <label class="largo">Link de destino (https://…)<input name="url" type="url" value="<?= e($editar['url']) ?>" placeholder="Link de afiliado ou site oficial"></label>
    <label class="largo">Notas internas<textarea name="notas" rows="2" placeholder="Ex.: comissão por lead, condições do programa"><?= e($editar['notas']) ?></textarea></label>
    <label class="caixa"><input type="checkbox" name="aprovado" value="1" <?= $editar['aprovado'] ? 'checked' : '' ?>> Link de afiliado aprovado</label>
    <label class="caixa"><input type="checkbox" name="ativo" value="1" <?= $editar['ativo'] ? 'checked' : '' ?>> Ativa (se desligares, o link envia para a página do tema)</label>
    <div class="largo acoes"><button class="botao">Guardar</button> <a href="/painel/ofertas.php">Cancelar</a></div>
  </form>
</section>
<?php endif; ?>

<section class="cartao">
  <table class="tabela">
    <thead><tr><th>Oferta</th><th>Tema</th><th>Rede</th><th>Estado</th><th class="num">Cliques (30 d)</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($ofertas as $o): ?>
      <tr class="<?= $o['ativo'] ? '' : 'inativa' ?>">
        <td><strong><?= e($o['marca']) ?></strong><br><code class="pequeno">/ir/<?= e($o['id']) ?>/</code></td>
        <td><?= e($segs[$o['segmento']] ?? $o['segmento']) ?></td>
        <td><?= e($o['rede']) ?></td>
        <td>
          <?php if (!$o['ativo']): ?><span class="etq etq--cinza">Desligada</span>
          <?php elseif ($o['url'] === ''): ?><span class="etq etq--vermelho">Sem link</span>
          <?php elseif ($o['aprovado']): ?><span class="etq etq--verde">Afiliado</span>
          <?php else: ?><span class="etq etq--ambar">Site oficial</span><?php endif; ?>
        </td>
        <td class="num"><?= (int)$o['cliques30'] ?></td>
        <td class="num"><a href="/painel/ofertas.php?editar=<?= urlencode($o['id']) ?>">Editar</a> · <a href="/ir/<?= e($o['id']) ?>/" target="_blank" rel="noopener">Testar ↗</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php rodape();
