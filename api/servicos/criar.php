<?php
/**
 * JF NÍTIDA — Criar Item de Serviço
 * POST /api/servicos/criar.php
 * Body: { categoria_id, nome_item, preco, descricao, ativo }
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('POST');
exigirAutenticacao();

$corpo = lerCorpoJson();

$erros = validarCamposObrigatorios($corpo, ['categoria_id', 'nome_item', 'preco']);
if (!empty($erros)) responderErro('Dados em falta.', 400, $erros);

$categoriaId = (int)   $corpo['categoria_id'];
$nomeItem    = limpar((string) $corpo['nome_item']);
$preco       = (float) $corpo['preco'];
$descricao   = limpar((string) ($corpo['descricao'] ?? ''));
$ativo       = isset($corpo['ativo']) ? (int)(bool) $corpo['ativo'] : 1;

if ($nomeItem === '') responderErro('O nome do item não pode estar vazio.', 400);
if ($preco < 0)       responderErro('O preço não pode ser negativo.', 400);

try {
    $pdo = obterPDO();

    // Verificar se a categoria existe
    $cat = $pdo->prepare('SELECT id FROM categorias_servico WHERE id = ?');
    $cat->execute([$categoriaId]);
    if (!$cat->fetch()) responderErro('Categoria não encontrada.', 404);

    // Calcular próxima ordem
    $ordem = (int) $pdo->prepare(
        'SELECT COALESCE(MAX(ordem), 0) + 1 FROM servicos WHERE categoria_id = ?'
    )->execute([$categoriaId]) ? $pdo->query(
        "SELECT COALESCE(MAX(ordem), 0) + 1 FROM servicos WHERE categoria_id = {$categoriaId}"
    )->fetchColumn() : 1;

    $stmt = $pdo->prepare(
        'INSERT INTO servicos (categoria_id, nome_item, preco, descricao, ordem, ativo)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$categoriaId, $nomeItem, $preco, $descricao ?: null, $ordem, $ativo]);

    $novoId = (int) $pdo->lastInsertId();

    registarLog('criou_servico', 'servicos', $novoId, [
        'nome_item' => $nomeItem, 'preco' => $preco,
    ]);

    responderSucesso(['id' => $novoId], 'Item criado com sucesso.', 201);

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] criar servico: ' . $e->getMessage());
    responderErro('Erro ao criar item.', 500);
}
