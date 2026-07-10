<?php
/**
 * JF NÍTIDA — Actualizar estado de Mensagem
 * PUT /api/mensagens/atualizar.php
 * Body: { id, lida, respondida, notas_internas }
 */
declare(strict_types=1);
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
exigirMetodo('PUT');
exigirAutenticacao();

$corpo = lerCorpoJson();
$id    = (int) ($corpo['id'] ?? 0);
if ($id <= 0) responderErro('ID inválido.', 400);

$lida       = (int) (bool) ($corpo['lida']            ?? false);
$respondida = (int) (bool) ($corpo['respondida']       ?? false);
$notas      = limpar((string) ($corpo['notas_internas'] ?? ''));

try {
    $stmt = obterPDO()->prepare(
        'UPDATE mensagens_contacto SET lida=?, respondida=?, notas_internas=? WHERE id=?'
    );
    $stmt->execute([$lida, $respondida, $notas ?: null, $id]);
    if ($stmt->rowCount() === 0) responderErro('Mensagem não encontrada.', 404);
    registarLog('atualizou_mensagem', 'mensagens_contacto', $id);
    responderSucesso(null, 'Mensagem actualizada.');
} catch (PDOException $e) {
    error_log('[JF NÍTIDA] atualizar mensagem: ' . $e->getMessage());
    responderErro('Erro ao actualizar mensagem.', 500);
}
