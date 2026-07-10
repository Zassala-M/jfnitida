<?php
/**
 * JF NÍTIDA — Endpoint de Logout
 * POST /api/auth/logout.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';

exigirMetodo('POST');
iniciarSessao();

// Registar antes de destruir a sessão
if (!empty($_SESSION['admin_id'])) {
    require_once __DIR__ . '/../../config/db.php';
    registarLog('logout', 'administradores', (int) $_SESSION['admin_id']);
}

// Destruir sessão completamente
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

responderSucesso(null, 'Sessão terminada com sucesso.');
