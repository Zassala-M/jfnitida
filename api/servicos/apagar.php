<?php
/**
 * JF NÍTIDA — Apagar Item de Serviço
 * DELETE /api/servicos/apagar.php
 * Body: { id }
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('DELETE');
exigirAutenticacao();

$corpo = lerCorpoJson();
$id    = (int) ($corpo['id'] ?? 0);

if ($id <= 0) responderErro('ID inválido.', 400);

try {
    $pdo  = obterPDO();
    $stmt = $pdo->prepare('DELETE FROM servicos WHERE id = ?');
    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) responderErro('Item não encontrado.', 404);

    registarLog('apagou_servico', 'servicos', $id);

    responderSucesso(null, 'Item removido com sucesso.');

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] apagar servico: ' . $e->getMessage());
    responderErro('Erro ao remover item.', 500);
}
