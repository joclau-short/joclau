<?php
define('JOCLAU', 1);
require __DIR__ . '/inc/nucleo.php';
validar_csrf();
$_SESSION = [];
session_destroy();
redirecionar('/painel/entrar.php');
