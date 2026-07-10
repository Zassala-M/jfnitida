<?php
/**
 * JF NÍTIDA — Listar Serviços e Categorias
 * GET /api/servicos/listar.php
 * Devolve categorias com os respectivos itens de preço.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('GET');
exigirAutenticacao();

try {
    $pdo = obterPDO();

    // Categorias activas
    $cats = $pdo->query(
        'SELECT id, nome, slug, icone, descricao, ordem, ativo
         FROM categorias_servico
         ORDER BY ordem ASC, id ASC'
    )->fetchAll();

    // Itens de preço
    $itens = $pdo->query(
        'SELECT id, categoria_id, nome_item, preco, descricao, ordem, ativo
         FROM servicos
         ORDER BY categoria_id ASC, ordem ASC'
    )->fetchAll();

    // Agrupar itens por categoria
    $itensPorCat = [];
    foreach ($itens as $item) {
        $itensPorCat[$item['categoria_id']][] = $item;
    }

    foreach ($cats as &$cat) {
        $cat['itens'] = $itensPorCat[$cat['id']] ?? [];
    }

    responderSucesso($cats);

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] listar servicos: ' . $e->getMessage());
    responderErro('Erro ao carregar serviços.', 500);
}
