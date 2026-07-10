<?php
/**
 * JF NÍTIDA — API Pública: Depoimentos
 * GET /api/publico/depoimentos.php
 * Devolve apenas depoimentos aprovados.
 * Parâmetro opcional: ?destaque=1 (apenas destaques para a homepage)
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('GET');

$apenasDestaque = ($_GET['destaque'] ?? '') === '1';

try {
    $sql = 'SELECT id, nome_cliente, localizacao, texto, avaliacao, em_destaque
            FROM depoimentos
            WHERE aprovado = 1';

    if ($apenasDestaque) {
        $sql .= ' AND em_destaque = 1';
    }

    $sql .= ' ORDER BY ordem ASC, id DESC';

    $rows = obterPDO()->query($sql)->fetchAll();

    foreach ($rows as &$r) {
        $r['avaliacao']   = (int)  $r['avaliacao'];
        $r['em_destaque'] = (bool) $r['em_destaque'];
    }

    responderSucesso($rows);

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] api publica depoimentos: ' . $e->getMessage());
    responderErro('Erro ao carregar depoimentos.', 500);
}
