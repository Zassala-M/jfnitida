<?php
/**
 * JF NÍTIDA — Apagar Mensagem
 * DELETE /api/mensagens/apagar.php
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
    $stmt = obterPDO()->prepare('DELETE FROM mensagens_contacto WHERE id = ?');
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) responderErro('Mensagem não encontrada.', 404);
    registarLog('apagou_mensagem', 'mensagens_contacto', $id);
    responderSucesso(null, 'Mensagem removida.');
} catch (PDOException $e) {
    error_log('[JF NÍTIDA] apagar mensagem: ' . $e->getMessage());
    responderErro('Erro ao remover mensagem.', 500);
}
