<?php
/**
 * JF NÍTIDA — Apagar Depoimento
 * DELETE /api/depoimentos/apagar.php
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
    $stmt = obterPDO()->prepare('DELETE FROM depoimentos WHERE id = ?');
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) responderErro('Depoimento não encontrado.', 404);
    registarLog('apagou_depoimento', 'depoimentos', $id);
    responderSucesso(null, 'Depoimento removido.');
} catch (PDOException $e) {
    error_log('[JF NÍTIDA] apagar depoimento: ' . $e->getMessage());
    responderErro('Erro ao remover depoimento.', 500);
}
