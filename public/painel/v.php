<?php
/**
 * Contador de visitas anónimo (sem cookies).
 * Guarda: página, domínio de origem, tipo de dispositivo, data e um identificador
 * diário irreversível (muda todos os dias, não permite seguir ninguém).
 */
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';

header('Cache-Control: no-store');
http_response_code(204);

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') exit;
$ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
if ($ua === '' || preg_match('/bot|crawl|spider|slurp|preview|headless|lighthouse|python|curl|wget|facebookexternalhit/i', $ua)) exit;

$d = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($d)) exit;

$pagina = (string)($d['p'] ?? '');
if (!preg_match('#^/[a-z0-9/_\-.]*$#i', $pagina) || str_starts_with($pagina, '/painel/') || strlen($pagina) > 200) exit;

$origem = '';
$ref = (string)($d['r'] ?? '');
if ($ref !== '') {
    $h = strtolower((string)parse_url($ref, PHP_URL_HOST));
    $proprio = preg_replace('/:\d+$/', '', strtolower((string)($_SERVER['HTTP_HOST'] ?? '')));
    if ($h !== '' && $h !== $proprio && $h !== 'www.' . $proprio) $origem = substr(preg_replace('/^www\./', '', $h), 0, 100);
}
$disp = preg_match('/Mobile|Android|iPhone/i', $ua) ? 'telemovel' : (preg_match('/iPad|Tablet/i', $ua) ? 'tablet' : 'computador');

try {
    $pdo = bd();
    $pdo->exec('CREATE TABLE IF NOT EXISTS visitas (id INTEGER PRIMARY KEY, pagina TEXT NOT NULL, origem TEXT NOT NULL DEFAULT \'\', dispositivo TEXT NOT NULL DEFAULT \'\', visitante TEXT NOT NULL DEFAULT \'\', data TEXT NOT NULL);
      CREATE INDEX IF NOT EXISTS visitas_data ON visitas(data);');
    if (definicao('sal') === '') guardar_definicao('sal', bin2hex(random_bytes(16)));
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
    $visitante = substr(hash('sha256', date('Y-m-d') . '|' . $ip . '|' . $ua . '|' . definicao('sal')), 0, 16);
    $pdo->prepare('INSERT INTO visitas (pagina, origem, dispositivo, visitante, data) VALUES (?,?,?,?,?)')->execute([$pagina, $origem, $disp, $visitante, agora()]);
    if (random_int(1, 500) === 1) $pdo->prepare('DELETE FROM visitas WHERE data < ?')->execute([date('Y-m-d', strtotime('-400 days'))]);
} catch (Throwable $e) {
    error_log('joclau visitas: ' . $e->getMessage());
}
