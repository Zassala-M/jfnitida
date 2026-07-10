<?php
/**
 * JF NÍTIDA — API Pública: Galeria
 * GET /api/publico/galeria.php
 * Parâmetros opcionais:
 *   ?categoria=slug   — filtra por categoria
 *   ?destaque=1       — apenas imagens em destaque (homepage)
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('GET');

$categoriSlug = trim($_GET['categoria'] ?? '');
$apenasDestaque = ($_GET['destaque'] ?? '') === '1';

try {
    $pdo = obterPDO();

    $sql = 'SELECT g.id, g.caminho, g.alt_texto, g.legenda,
                   g.em_destaque, g.ordem,
                   c.nome AS categoria_nome,
                   c.slug AS categoria_slug
            FROM galeria g
            INNER JOIN categorias_servico c ON c.id = g.categoria_id
            WHERE g.ativo = 1 AND c.ativo = 1';

    $params = [];

    if ($apenasDestaque) {
        $sql .= ' AND g.em_destaque = 1';
    }

    if ($categoriSlug !== '') {
        $sql    .= ' AND c.slug = ?';
        $params[] = $categoriSlug;
    }

    $sql .= ' ORDER BY g.ordem ASC, g.id DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $imagens = $stmt->fetchAll();

    foreach ($imagens as &$img) {
        $img['em_destaque'] = (bool) $img['em_destaque'];
    }

    responderSucesso($imagens);

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] api publica galeria: ' . $e->getMessage());
    responderErro('Erro ao carregar galeria.', 500);
}
