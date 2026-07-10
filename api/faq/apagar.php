<?php
/**
 * JF NÍTIDA — Apagar Pergunta FAQ
 * DELETE /api/faq/apagar.php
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
    $stmt = obterPDO()->prepare('DELETE FROM perguntas_frequentes WHERE id = ?');
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) responderErro('Pergunta não encontrada.', 404);
    registarLog('apagou_faq', 'perguntas_frequentes', $id);
    responderSucesso(null, 'Pergunta removida.');
} catch (PDOException $e) {
    error_log('[JF NÍTIDA] apagar faq: ' . $e->getMessage());
    responderErro('Erro ao remover pergunta.', 500);
}
