<?php
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';
require __DIR__ . '/inc/layout.php';
$u = exigir_login();
$pdo = bd();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'lida') $pdo->prepare('UPDATE mensagens SET lida = 1 WHERE id = ?')->execute([$id]);
    if ($acao === 'nao_lida') $pdo->prepare('UPDATE mensagens SET lida = 0 WHERE id = ?')->execute([$id]);
    if ($acao === 'apagar') { $pdo->prepare('DELETE FROM mensagens WHERE id = ?')->execute([$id]); aviso('Mensagem apagada.'); }
    if ($acao === 'notificacao') {
        $email = trim((string)($_POST['email_notificacao'] ?? ''));
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL)) { guardar_definicao('email_notificacao', $email); aviso('Preferência guardada.'); }
        else aviso('E-mail inválido.', 'erro');
    }
    redirecionar('/painel/mensagens.php' . ($acao === 'lida' || $acao === 'nao_lida' ? '?ver=' . $id : ''));
}

$ver = null;
if (isset($_GET['ver'])) {
    $st = $pdo->prepare('SELECT * FROM mensagens WHERE id = ?');
    $st->execute([(int)$_GET['ver']]);
    $ver = $st->fetch() ?: null;
    if ($ver && !$ver['lida']) { $pdo->prepare('UPDATE mensagens SET lida = 1 WHERE id = ?')->execute([$ver['id']]); $ver['lida'] = 1; }
}
$lista = $pdo->query('SELECT id, nome, email, assunto, data, lida FROM mensagens ORDER BY data DESC LIMIT 300')->fetchAll();

cabecalho('Mensagens', $u, 'mensagens');
?>
<h1>Mensagens de contacto</h1>

<?php if ($ver): ?>
<section class="cartao mensagem">
  <p class="mensagem__meta"><?= e(date('d/m/Y H:i', strtotime($ver['data']))) ?><?= $ver['pagina'] ? ' · enviada a partir de ' . e($ver['pagina']) : '' ?></p>
  <h2><?= e($ver['assunto'] ?: '(sem assunto)') ?></h2>
  <p><strong><?= e($ver['nome']) ?></strong> &lt;<a href="mailto:<?= e($ver['email']) ?>?subject=<?= rawurlencode('Re: ' . $ver['assunto']) ?>"><?= e($ver['email']) ?></a>&gt;</p>
  <div class="mensagem__texto"><?= nl2br(e($ver['mensagem'])) ?></div>
  <div class="acoes">
    <a class="botao" href="mailto:<?= e($ver['email']) ?>?subject=<?= rawurlencode('Re: ' . $ver['assunto']) ?>">Responder por e-mail</a>
    <form method="post"><?= campo_csrf() ?><input type="hidden" name="id" value="<?= (int)$ver['id'] ?>"><input type="hidden" name="acao" value="nao_lida"><button class="botao botao--contorno">Marcar como não lida</button></form>
    <form method="post" onsubmit="return confirm('Apagar esta mensagem? Não dá para recuperar.')"><?= campo_csrf() ?><input type="hidden" name="id" value="<?= (int)$ver['id'] ?>"><input type="hidden" name="acao" value="apagar"><button class="botao botao--perigo">Apagar</button></form>
  </div>
</section>
<?php endif; ?>

<section class="cartao">
  <?php if (!$lista): ?><p class="vazio">Ainda não há mensagens. O formulário está na página <a href="/contacto/" target="_blank">Contacto</a>.</p><?php else: ?>
  <table class="tabela tabela--clicavel"><thead><tr><th>Data</th><th>De</th><th>Assunto</th></tr></thead><tbody>
    <?php foreach ($lista as $m): ?>
      <tr class="<?= $m['lida'] ? '' : 'nao-lida' ?>"><td><?= e(date('d/m/Y H:i', strtotime($m['data']))) ?></td><td><?= e($m['nome']) ?><br><small><?= e($m['email']) ?></small></td><td><a href="?ver=<?= (int)$m['id'] ?>"><?= e($m['assunto'] ?: '(sem assunto)') ?></a></td></tr>
    <?php endforeach; ?>
  </tbody></table><?php endif; ?>
</section>

<section class="cartao">
  <h2>Avisos por e-mail</h2>
  <p class="ajuda">Recebe um aviso sempre que chegar uma mensagem nova. Deixa em branco para desligar.</p>
  <form method="post" class="formulario formulario--linha">
    <?= campo_csrf() ?><input type="hidden" name="acao" value="notificacao">
    <input type="email" name="email_notificacao" value="<?= e(definicao('email_notificacao')) ?>" placeholder="o.teu@email.pt">
    <button class="botao botao--contorno">Guardar</button>
  </form>
</section>
<?php rodape();
