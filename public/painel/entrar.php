<?php
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';
require __DIR__ . '/inc/layout.php';
iniciar_sessao();

if ((int)bd()->query('SELECT COUNT(*) FROM utilizadores')->fetchColumn() === 0) redirecionar('/painel/configurar.php');
if (utilizador()) redirecionar('/painel/');

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    if (excedeu_limite('login', 5, 15)) {
        $erro = 'Demasiadas tentativas falhadas. Espera 15 minutos e tenta de novo.';
    } else {
        $st = bd()->prepare('SELECT id, hash FROM utilizadores WHERE email = ?');
        $st->execute([trim((string)($_POST['email'] ?? ''))]);
        $u = $st->fetch();
        if ($u && password_verify((string)($_POST['senha'] ?? ''), $u['hash'])) {
            if (password_needs_rehash($u['hash'], PASSWORD_DEFAULT)) {
                bd()->prepare('UPDATE utilizadores SET hash = ? WHERE id = ?')->execute([password_hash((string)$_POST['senha'], PASSWORD_DEFAULT), $u['id']]);
            }
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)$u['id'];
            redirecionar('/painel/');
        }
        registar_tentativa('login');
        usleep(400000);
        $erro = 'E-mail ou palavra-passe incorretos.';
    }
}

cabecalho('Entrar');
?>
<div class="cartao cartao--estreito">
  <p class="marca-entrar"><img src="/favicon.svg" alt="" width="40" height="40"> <span>joclau</span> <small>painel</small></p>
  <h1>Entrar</h1>
  <?php if ($erro): ?><div class="aviso aviso--erro"><?= e($erro) ?></div><?php endif; ?>
  <form method="post" class="formulario">
    <?= campo_csrf() ?>
    <label>E-mail<input type="email" name="email" required autocomplete="username" autofocus></label>
    <label>Palavra-passe<input type="password" name="senha" required autocomplete="current-password"></label>
    <button class="botao">Entrar</button>
  </form>
</div>
<?php rodape();
