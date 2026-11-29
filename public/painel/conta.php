<?php
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';
require __DIR__ . '/inc/layout.php';
$u = exigir_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $st = bd()->prepare('SELECT hash FROM utilizadores WHERE id = ?');
    $st->execute([$u['id']]);
    $hash = (string)$st->fetchColumn();
    $nova = (string)($_POST['nova'] ?? '');
    if (!password_verify((string)($_POST['atual'] ?? ''), $hash)) aviso('A palavra-passe atual está incorreta.', 'erro');
    elseif (strlen($nova) < 12) aviso('A nova palavra-passe tem de ter pelo menos 12 caracteres.', 'erro');
    elseif ($nova !== (string)($_POST['nova2'] ?? '')) aviso('As palavras-passe novas não coincidem.', 'erro');
    else {
        bd()->prepare('UPDATE utilizadores SET hash = ? WHERE id = ?')->execute([password_hash($nova, PASSWORD_DEFAULT), $u['id']]);
        session_regenerate_id(true);
        aviso('Palavra-passe alterada.');
    }
    redirecionar('/painel/conta.php');
}

cabecalho('Conta', $u, 'conta');
?>
<h1>Conta</h1>
<section class="cartao cartao--estreito">
  <h2>Alterar palavra-passe</h2>
  <form method="post" class="formulario">
    <?= campo_csrf() ?>
    <label>Palavra-passe atual<input type="password" name="atual" required autocomplete="current-password"></label>
    <label>Nova palavra-passe (mínimo 12 caracteres)<input type="password" name="nova" required minlength="12" autocomplete="new-password"></label>
    <label>Repete a nova palavra-passe<input type="password" name="nova2" required minlength="12" autocomplete="new-password"></label>
    <button class="botao">Guardar</button>
  </form>
</section>
<section class="cartao cartao--estreito">
  <h2>Onde ficam os dados</h2>
  <p class="ajuda">Base de dados do painel: <code><?= e(str_replace(dirname(rtrim((string)$_SERVER['DOCUMENT_ROOT'], '/')) . '/', '', pasta_dados())) ?>/joclau.sqlite</code>. Faz parte dos backups diários do Hostinger.</p>
</section>
<?php rodape();
