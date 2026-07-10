<?php
/**
 * JF NÍTIDA — Editar Item de Serviço
 * PUT /api/servicos/editar.php
 * Body: { id, categoria_id, nome_item, preco, descricao, ativo }
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('PUT');
exigirAutenticacao();

$corpo = lerCorpoJson();

$erros = validarCamposObrigatorios($corpo, ['id', 'categoria_id', 'nome_item', 'preco']);
if (!empty($erros)) responderErro('Dados em falta.', 400, $erros);

$id          = (int)   $corpo['id'];
$categoriaId = (int)   $corpo['categoria_id'];
$nomeItem    = limpar((string) $corpo['nome_item']);
$preco       = (float) $corpo['preco'];
$descricao   = limpar((string) ($corpo['descricao'] ?? ''));
$ativo       = isset($corpo['ativo']) ? (int)(bool) $corpo['ativo'] : 1;

if ($nomeItem === '') responderErro('O nome do item não pode estar vazio.', 400);
if ($preco < 0)       responderErro('O preço não pode ser negativo.', 400);

try {
    $pdo = obterPDO();

    $stmt = $pdo->prepare(
        'UPDATE servicos
         SET categoria_id = ?, nome_item = ?, preco = ?, descricao = ?, ativo = ?
         WHERE id = ?'
    );
    $stmt->execute([$categoriaId, $nomeItem, $preco, $descricao ?: null, $ativo, $id]);

    if ($stmt->rowCount() === 0) responderErro('Item não encontrado.', 404);

    registarLog('editou_servico', 'servicos', $id, [
        'nome_item' => $nomeItem, 'preco' => $preco,
    ]);

    responderSucesso(null, 'Item actualizado com sucesso.');

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] editar servico: ' . $e->getMessage());
    responderErro('Erro ao actualizar item.', 500);
}
