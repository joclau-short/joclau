<?php
/**
 * Primeira configuração: cria a conta de administrador.
 * Para impedir que outra pessoa crie a conta primeiro, é pedido um código
 * guardado num ficheiro que só o dono do alojamento consegue abrir.
 */
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';
require __DIR__ . '/inc/layout.php';
iniciar_sessao();

if ((int)bd()->query('SELECT COUNT(*) FROM utilizadores')->fetchColumn() > 0) redirecionar('/painel/entrar.php');

$ficheiro = pasta_dados() . '/codigo-configuracao.txt';
if (!is_file($ficheiro)) {
    file_put_contents($ficheiro, strtoupper(bin2hex(random_bytes(5))) . "\n");
    @chmod($ficheiro, 0640);
}
$codigoCerto = trim((string)file_get_contents($ficheiro));
$caminhoVisivel = str_replace(dirname(rtrim((string)$_SERVER['DOCUMENT_ROOT'], '/')) . '/', '', $ficheiro);

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    if (excedeu_limite('config', 5, 15)) {
        $erro = 'Demasiadas tentativas. Espera 15 minutos.';
    } else {
        $codigo = strtoupper(trim((string)($_POST['codigo'] ?? '')));
        $email = trim((string)($_POST['email'] ?? ''));
        $pass = (string)($_POST['senha'] ?? '');
        $pass2 = (string)($_POST['senha2'] ?? '');
        if (!hash_equals($codigoCerto, $codigo)) { registar_tentativa('config'); $erro = 'Código de configuração incorreto.'; }
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erro = 'Indica um e-mail válido.';
        elseif (strlen($pass) < 12) $erro = 'A palavra-passe tem de ter pelo menos 12 caracteres.';
        elseif ($pass !== $pass2) $erro = 'As palavras-passe não coincidem.';
        else {
            bd()->prepare('INSERT INTO utilizadores (email, hash, criado) VALUES (?, ?, ?)')->execute([$email, password_hash($pass, PASSWORD_DEFAULT), agora()]);
            @unlink($ficheiro);
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)bd()->lastInsertId();
            aviso('Conta criada. Bem-vindo ao painel!');
            redirecionar('/painel/');
        }
    }
}

cabecalho('Configuração inicial');
?>
<div class="cartao cartao--estreito">
  <h1>Configuração inicial</h1>
  <p>Vamos criar a tua conta de administrador. Por segurança, precisas de um código que está num ficheiro do teu alojamento.</p>
  <ol class="passos">
    <li>No hPanel, abre o <strong>Gestor de Ficheiros</strong> do joclau.com.</li>
    <li>Abre o ficheiro <code><?= e($caminhoVisivel) ?></code>.</li>
    <li>Copia o código e cola-o abaixo. O ficheiro é apagado automaticamente no fim.</li>
  </ol>
  <?php if ($erro): ?><div class="aviso aviso--erro"><?= e($erro) ?></div><?php endif; ?>
  <form method="post" class="formulario">
    <?= campo_csrf() ?>
    <label>Código de configuração<input name="codigo" required autocomplete="off" value="<?= e($_POST['codigo'] ?? '') ?>"></label>
    <label>O teu e-mail<input type="email" name="email" required autocomplete="username" value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Palavra-passe (mínimo 12 caracteres)<input type="password" name="senha" required minlength="12" autocomplete="new-password"></label>
    <label>Repete a palavra-passe<input type="password" name="senha2" required minlength="12" autocomplete="new-password"></label>
    <button class="botao">Criar conta</button>
  </form>
</div>
<?php rodape();
