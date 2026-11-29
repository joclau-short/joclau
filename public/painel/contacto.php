<?php
/** Recebe o formulário da página /contacto/ e guarda a mensagem no painel. */
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') redirecionar('/contacto/');

$voltar = fn(string $estado) => redirecionar('/contacto/?estado=' . $estado . '#formulario');

// Armadilhas anti-spam: campo escondido preenchido ou envio demasiado rápido.
if (trim((string)($_POST['website'] ?? '')) !== '') $voltar('ok');
$inicio = (int)($_POST['t'] ?? 0);
if ($inicio > 0 && (time() - (int)($inicio / 1000)) < 3) $voltar('ok');

try {
    if (excedeu_limite('contacto', 5, 60)) $voltar('limite');

    $nome = trim(mb_substr((string)($_POST['nome'] ?? ''), 0, 120));
    $email = trim(mb_substr((string)($_POST['email'] ?? ''), 0, 200));
    $assunto = trim(mb_substr((string)($_POST['assunto'] ?? ''), 0, 150));
    $mensagem = trim(mb_substr((string)($_POST['mensagem'] ?? ''), 0, 5000));

    if ($nome === '' || $mensagem === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $voltar('erro');
    if (preg_match_all('#https?://#i', $mensagem) > 3) $voltar('ok'); // spam com muitos links

    registar_tentativa('contacto');
    bd()->prepare('INSERT INTO mensagens (nome, email, assunto, mensagem, pagina, data) VALUES (?,?,?,?,?,?)')
        ->execute([$nome, $email, $assunto, $mensagem, '/contacto/', agora()]);

    $aviso = definicao('email_notificacao');
    if ($aviso !== '') {
        $host = preg_replace('/[^a-z0-9.-]/i', '', (string)($_SERVER['HTTP_HOST'] ?? 'joclau.com'));
        @mail($aviso, '=?UTF-8?B?' . base64_encode('Nova mensagem no Joclau: ' . ($assunto ?: $nome)) . '?=',
            "Tens uma nova mensagem no painel.\n\nDe: $nome <$email>\nAssunto: $assunto\n\nVer: https://$host/painel/mensagens.php\n",
            "From: Joclau <nao-responder@$host>\r\nContent-Type: text/plain; charset=UTF-8");
    }
    $voltar('ok');
} catch (Throwable $e) {
    error_log('joclau contacto: ' . $e->getMessage());
    $voltar('erro');
}
