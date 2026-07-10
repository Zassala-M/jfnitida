<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('DELETE');
exigirAutenticacao();

$admin = adminActual();
if ($admin['nivel'] < 2) responderErro('Acesso negado.', 403);

$corpo = lerCorpoJson();
$id    = (int) ($corpo['id'] ?? 0);
if ($id <= 0) responderErro('ID inválido.', 400);

// Impedir que o super-admin apague a sua própria conta
if ($id === $admin['id']) responderErro('Não pode apagar a sua própria conta.', 400);

try {
    $pdo = obterPDO();

    // Garantir que fica sempre pelo menos 1 super-admin
    $totalSuper = (int) $pdo->query(
        'SELECT COUNT(*) FROM administradores WHERE nivel = 2 AND ativo = 1'
    )->fetchColumn();

    $nivelAlvo = (int) $pdo->prepare(
        'SELECT nivel FROM administradores WHERE id = ?'
    )->execute([$id]) ? $pdo->query("SELECT nivel FROM administradores WHERE id = {$id}")->fetchColumn() : 1;

    if ($nivelAlvo == 2 && $totalSuper <= 1) {
        responderErro('Não é possível apagar o único super-administrador activo.', 400);
    }

    $stmt = $pdo->prepare('DELETE FROM administradores WHERE id = ?');
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) responderErro('Administrador não encontrado.', 404);

    registarLog('apagou_admin', 'administradores', $id);
    responderSucesso(null, 'Administrador removido.');

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] apagar admin: ' . $e->getMessage());
    responderErro('Erro ao remover administrador.', 500);
}