<?php
/**
 * JF NÍTIDA — API Pública: Serviços & Preços
 * GET /api/publico/servicos.php
 * Não requer autenticação — dados para a página servicos.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('GET');

try {
    $pdo = obterPDO();

    $cats = $pdo->query(
        'SELECT id, nome, slug, icone, descricao, ordem
         FROM categorias_servico
         WHERE ativo = 1
         ORDER BY ordem ASC'
    )->fetchAll();

    $itens = $pdo->query(
        'SELECT id, categoria_id, nome_item, preco, descricao, ordem
         FROM servicos
         WHERE ativo = 1
         ORDER BY categoria_id ASC, ordem ASC'
    )->fetchAll();

    // Agrupar itens por categoria
    $itensPorCat = [];
    foreach ($itens as $item) {
        $item['preco'] = (float) $item['preco'];
        $itensPorCat[$item['categoria_id']][] = $item;
    }

    foreach ($cats as &$cat) {
        $cat['itens'] = $itensPorCat[$cat['id']] ?? [];
    }

    responderSucesso($cats);

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] api publica servicos: ' . $e->getMessage());
    responderErro('Erro ao carregar serviços.', 500);
}
