<?php
/**
 * JF NÍTIDA — Verificar Sessão Activa
 * GET /api/auth/verificar.php
 *
 * O painel.html chama este endpoint ao carregar
 * para confirmar que o admin ainda está autenticado.
 * Se não estiver, redireciona para login.php.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';

exigirMetodo('GET');
iniciarSessao();

if (empty($_SESSION['admin_id'])) {
    responderErro('Sessão expirada. Faça login novamente.', 401);
}

// Sessão válida — devolver dados básicos do admin
responderSucesso([
    'id'       => $_SESSION['admin_id'],
    'nome'     => $_SESSION['admin_nome'],
    'email'    => $_SESSION['admin_email'],
    'nivel'    => $_SESSION['admin_nivel'],
    'login_em' => $_SESSION['login_em'] ?? null,
]);
