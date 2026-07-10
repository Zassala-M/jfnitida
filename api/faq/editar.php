<?php
/**
 * JF NÍTIDA — Editar Pergunta FAQ
 * PUT /api/faq/editar.php
 */
declare(strict_types=1);
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
exigirMetodo('PUT');
exigirAutenticacao();

$corpo = lerCorpoJson();
$erros = validarCamposObrigatorios($corpo, ['id', 'pergunta', 'resposta']);
if (!empty($erros)) responderErro('Dados em falta.', 400, $erros);

$id       = (int)    $corpo['id'];
$pergunta = limpar((string) $corpo['pergunta']);
$resposta = limpar((string) $corpo['resposta']);
$ativo    = (int) (bool) ($corpo['ativo'] ?? true);

try {
    $stmt = obterPDO()->prepare(
        'UPDATE perguntas_frequentes SET pergunta=?, resposta=?, ativo=? WHERE id=?'
    );
    $stmt->execute([$pergunta, $resposta, $ativo, $id]);
    if ($stmt->rowCount() === 0) responderErro('Pergunta não encontrada.', 404);
    registarLog('editou_faq', 'perguntas_frequentes', $id);
    responderSucesso(null, 'Pergunta actualizada.');
} catch (PDOException $e) {
    error_log('[JF NÍTIDA] editar faq: ' . $e->getMessage());
    responderErro('Erro ao actualizar pergunta.', 500);
}
