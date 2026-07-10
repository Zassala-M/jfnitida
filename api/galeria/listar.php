<?php
/**
 * JF NÍTIDA — Listar Imagens da Galeria
 * GET /api/galeria/listar.php
 * Parâmetro opcional: ?categoria=slug
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('GET');
exigirAutenticacao();

$categoriSlug = trim($_GET['categoria'] ?? '');

try {
    $pdo = obterPDO();

    $sql = 'SELECT g.id, g.categoria_id, g.nome_ficheiro, g.caminho,
                   g.alt_texto, g.legenda, g.em_destaque, g.ordem, g.ativo,
                   c.nome AS categoria_nome, c.slug AS categoria_slug
            FROM galeria g
            INNER JOIN categorias_servico c ON c.id = g.categoria_id';

    $params = [];
    if ($categoriSlug !== '') {
        $sql    .= ' WHERE c.slug = ?';
        $params[] = $categoriSlug;
    }

    $sql .= ' ORDER BY g.ordem ASC, g.id DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $imagens = $stmt->fetchAll();

    // Converter 0/1 para booleanos legíveis
    foreach ($imagens as &$img) {
        $img['em_destaque'] = (bool) $img['em_destaque'];
        $img['ativo']       = (bool) $img['ativo'];
    }

    responderSucesso($imagens);

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] listar galeria: ' . $e->getMessage());
    responderErro('Erro ao carregar galeria.', 500);
}
