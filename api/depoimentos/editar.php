<?php
/**
 * JF NÍTIDA — Editar Depoimento
 * PUT /api/depoimentos/editar.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('PUT');
exigirAutenticacao();

$corpo = lerCorpoJson();
$erros = validarCamposObrigatorios($corpo, ['id', 'nome_cliente', 'texto']);
if (!empty($erros)) responderErro('Dados em falta.', 400, $erros);

$id         = (int)    $corpo['id'];
$nome       = limpar((string)  $corpo['nome_cliente']);
$loc        = limpar((string) ($corpo['localizacao'] ?? 'Luanda'));
$texto      = limpar((string)  $corpo['texto']);
$avaliacao  = min(5, max(1, (int) ($corpo['avaliacao']  ?? 5)));
$aprovado   = (int) (bool) ($corpo['aprovado']   ?? false);
$emDestaque = (int) (bool) ($corpo['em_destaque'] ?? false);

try {
    $pdo  = obterPDO();
    $stmt = $pdo->prepare(
        'UPDATE depoimentos
         SET nome_cliente=?, localizacao=?, texto=?, avaliacao=?, aprovado=?, em_destaque=?
         WHERE id=?'
    );
    $stmt->execute([$nome, $loc, $texto, $avaliacao, $aprovado, $emDestaque, $id]);

    if ($stmt->rowCount() === 0) responderErro('Depoimento não encontrado.', 404);

    registarLog('editou_depoimento', 'depoimentos', $id);
    responderSucesso(null, 'Depoimento actualizado.');

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] editar depoimento: ' . $e->getMessage());
    responderErro('Erro ao actualizar depoimento.', 500);
}
