<?php
/**
 * Joclau — núcleo do painel (base de dados, sessão, segurança).
 * Os dados ficam numa base SQLite FORA do public_html sempre que possível.
 */
declare(strict_types=1);

if (!defined('JOCLAU')) { http_response_code(403); exit; }

date_default_timezone_set('Europe/Lisbon');
header('X-Robots-Tag: noindex, nofollow', true);
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

/** Pasta de dados: ../joclau-dados (fora do public_html) ou, em último caso, painel/dados protegida. */
function pasta_dados(): string {
    static $p = null;
    if ($p !== null) return $p;
    $raiz = rtrim((string)($_SERVER['DOCUMENT_ROOT'] ?? dirname(__DIR__, 2)), '/');
    $fora = dirname($raiz) . '/joclau-dados';
    if ((is_dir($fora) || @mkdir($fora, 0750, true)) && is_writable($fora)) return $p = $fora;
    $dentro = dirname(__DIR__) . '/dados';
    if (!is_dir($dentro)) @mkdir($dentro, 0750, true);
    if (!file_exists($dentro . '/.htaccess')) @file_put_contents($dentro . '/.htaccess', "Require all denied\nDeny from all\n");
    return $p = $dentro;
}

function bd(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $pdo = new PDO('sqlite:' . pasta_dados() . '/joclau.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA journal_mode = WAL; PRAGMA foreign_keys = ON; PRAGMA busy_timeout = 3000;');
    criar_tabelas($pdo);
    return $pdo;
}

function criar_tabelas(PDO $pdo): void {
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS utilizadores (
        id INTEGER PRIMARY KEY, email TEXT UNIQUE NOT NULL, hash TEXT NOT NULL, criado TEXT NOT NULL
      );
      CREATE TABLE IF NOT EXISTS ofertas (
        id TEXT PRIMARY KEY, marca TEXT NOT NULL, segmento TEXT NOT NULL DEFAULT 'financas',
        rede TEXT NOT NULL DEFAULT 'Por definir', url TEXT NOT NULL DEFAULT '', aprovado INTEGER NOT NULL DEFAULT 0,
        ativo INTEGER NOT NULL DEFAULT 1, notas TEXT NOT NULL DEFAULT '', atualizado TEXT NOT NULL
      );
      CREATE TABLE IF NOT EXISTS cliques (
        id INTEGER PRIMARY KEY, oferta TEXT NOT NULL, pagina TEXT NOT NULL DEFAULT '', dispositivo TEXT NOT NULL DEFAULT '', data TEXT NOT NULL
      );
      CREATE INDEX IF NOT EXISTS cliques_data ON cliques(data);
      CREATE INDEX IF NOT EXISTS cliques_oferta ON cliques(oferta);
      CREATE TABLE IF NOT EXISTS mensagens (
        id INTEGER PRIMARY KEY, nome TEXT NOT NULL, email TEXT NOT NULL, assunto TEXT NOT NULL DEFAULT '',
        mensagem TEXT NOT NULL, pagina TEXT NOT NULL DEFAULT '', data TEXT NOT NULL, lida INTEGER NOT NULL DEFAULT 0
      );
      CREATE TABLE IF NOT EXISTS tentativas (chave TEXT NOT NULL, data TEXT NOT NULL);
      CREATE TABLE IF NOT EXISTS visitas (
        id INTEGER PRIMARY KEY, pagina TEXT NOT NULL, origem TEXT NOT NULL DEFAULT '', dispositivo TEXT NOT NULL DEFAULT '', visitante TEXT NOT NULL DEFAULT '', data TEXT NOT NULL
      );
      CREATE INDEX IF NOT EXISTS visitas_data ON visitas(data);
      CREATE TABLE IF NOT EXISTS definicoes (chave TEXT PRIMARY KEY, valor TEXT NOT NULL);
    ");
    importar_ofertas_iniciais($pdo);
}

/** Na primeira utilização, importa as ofertas definidas no site (painel/dados-iniciais.json). */
function importar_ofertas_iniciais(PDO $pdo): void {
    if ((int)$pdo->query('SELECT COUNT(*) FROM ofertas')->fetchColumn() > 0) return;
    $f = dirname(__DIR__) . '/dados-iniciais.json';
    if (!is_file($f)) return;
    $j = json_decode((string)file_get_contents($f), true);
    $st = $pdo->prepare('INSERT OR IGNORE INTO ofertas (id, marca, segmento, rede, url, aprovado, ativo, notas, atualizado) VALUES (?,?,?,?,?,?,1,\'\',?)');
    foreach ($j['ofertas'] ?? [] as $o) {
        $st->execute([$o['id'], $o['marca'], $o['segmento'], $o['rede'], $o['url'], $o['aprovado'] ? 1 : 0, agora()]);
    }
}

function segmentos(): array {
    static $s = null;
    if ($s !== null) return $s;
    $f = dirname(__DIR__) . '/dados-iniciais.json';
    $j = is_file($f) ? json_decode((string)file_get_contents($f), true) : [];
    $s = [];
    foreach ($j['segmentos'] ?? [] as $x) $s[$x['slug']] = $x['nome'];
    return $s ?: ['financas' => 'Finanças e Seguros'];
}

function definicao(string $chave, string $padrao = ''): string {
    $st = bd()->prepare('SELECT valor FROM definicoes WHERE chave = ?');
    $st->execute([$chave]);
    $v = $st->fetchColumn();
    return $v === false ? $padrao : (string)$v;
}
function guardar_definicao(string $chave, string $valor): void {
    bd()->prepare('INSERT INTO definicoes (chave, valor) VALUES (?, ?) ON CONFLICT(chave) DO UPDATE SET valor = excluded.valor')->execute([$chave, $valor]);
}

function agora(): string { return date('Y-m-d H:i:s'); }
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

/** Chave anónima para limitar tentativas (o IP nunca é guardado em claro). */
function chave_cliente(string $tipo): string {
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
    return $tipo . ':' . hash('sha256', $ip . '|' . definicao('sal', ''));
}
function excedeu_limite(string $tipo, int $max, int $minutos): bool {
    $pdo = bd();
    if (definicao('sal') === '') guardar_definicao('sal', bin2hex(random_bytes(16)));
    $pdo->prepare('DELETE FROM tentativas WHERE data < ?')->execute([date('Y-m-d H:i:s', time() - 86400)]);
    $st = $pdo->prepare('SELECT COUNT(*) FROM tentativas WHERE chave = ? AND data > ?');
    $st->execute([chave_cliente($tipo), date('Y-m-d H:i:s', time() - $minutos * 60)]);
    return (int)$st->fetchColumn() >= $max;
}
function registar_tentativa(string $tipo): void {
    bd()->prepare('INSERT INTO tentativas (chave, data) VALUES (?, ?)')->execute([chave_cliente($tipo), agora()]);
}

/* ---------- Sessão e autenticação ---------- */
function iniciar_sessao(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('joclau_painel');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/painel/', 'secure' => !empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
        'httponly' => true, 'samesite' => 'Strict',
    ]);
    session_start();
    if (!empty($_SESSION['uid']) && (time() - (int)($_SESSION['ultimo'] ?? 0)) > 8 * 3600) {
        $_SESSION = []; session_destroy(); session_start();
    }
    $_SESSION['ultimo'] = time();
}
function utilizador(): ?array {
    iniciar_sessao();
    if (empty($_SESSION['uid'])) return null;
    $st = bd()->prepare('SELECT id, email FROM utilizadores WHERE id = ?');
    $st->execute([$_SESSION['uid']]);
    return $st->fetch() ?: null;
}
function exigir_login(): array {
    $u = utilizador();
    if (!$u) {
        $tem = (int)bd()->query('SELECT COUNT(*) FROM utilizadores')->fetchColumn() > 0;
        header('Location: /painel/' . ($tem ? 'entrar.php' : 'configurar.php'));
        exit;
    }
    return $u;
}
function token_csrf(): string {
    iniciar_sessao();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function campo_csrf(): string { return '<input type="hidden" name="csrf" value="' . e(token_csrf()) . '">'; }
function validar_csrf(): void {
    iniciar_sessao();
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400); exit('Pedido inválido. Volta atrás e tenta de novo.');
    }
}
function aviso(string $txt, string $tipo = 'ok'): void { iniciar_sessao(); $_SESSION['aviso'] = [$tipo, $txt]; }
function redirecionar(string $url): never { header('Location: ' . $url); exit; }
