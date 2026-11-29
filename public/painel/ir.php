<?php
/**
 * /ir/<id>/ → link do parceiro. Regista o clique (sem IP nem dados pessoais) e redireciona.
 */
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';

header('X-Robots-Tag: noindex, nofollow', true);
header('Cache-Control: no-store');

$id = strtolower((string)($_GET['id'] ?? ''));
$destino = '/';
try {
    if (preg_match('/^[a-z0-9-]{2,60}$/', $id)) {
        $st = bd()->prepare('SELECT * FROM ofertas WHERE id = ?');
        $st->execute([$id]);
        $o = $st->fetch();
        if ($o) {
            $destino = ($o['ativo'] && $o['url'] !== '') ? $o['url'] : '/' . $o['segmento'] . '/';
            $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
            $robo = $ua === '' || preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|curl|wget|python|headless|lighthouse/i', $ua);
            if (!$robo && $o['ativo']) {
                $pagina = '';
                $ref = (string)($_SERVER['HTTP_REFERER'] ?? '');
                $host = preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? ''));
                if ($ref !== '' && parse_url($ref, PHP_URL_HOST) === $host) $pagina = substr((string)parse_url($ref, PHP_URL_PATH), 0, 200);
                $disp = preg_match('/Mobile|Android|iPhone/i', $ua) ? 'telemovel' : (preg_match('/iPad|Tablet/i', $ua) ? 'tablet' : 'computador');
                bd()->prepare('INSERT INTO cliques (oferta, pagina, dispositivo, data) VALUES (?,?,?,?)')->execute([$id, $pagina, $disp, agora()]);
            }
        }
    }
} catch (Throwable $e) {
    // Se a base de dados falhar, o visitante nunca fica preso: segue para o tema.
    error_log('joclau ir: ' . $e->getMessage());
}
header('Location: ' . $destino, true, 302);
exit;
