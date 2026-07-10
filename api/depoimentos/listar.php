<?php
/**
 * JF NÍTIDA — Listar Depoimentos
 * GET /api/depoimentos/listar.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('GET');
exigirAutenticacao();

try {
    $rows = obterPDO()->query(
        'SELECT id, nome_cliente, localizacao, texto, avaliacao,
                aprovado, em_destaque, ordem
         FROM depoimentos
         ORDER BY ordem ASC, id DESC'
    )->fetchAll();

    foreach ($rows as &$r) {
        $r['aprovado']    = (bool) $r['aprovado'];
        $r['em_destaque'] = (bool) $r['em_destaque'];
        $r['avaliacao']   = (int)  $r['avaliacao'];
    }

    responderSucesso($rows);

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] listar depoimentos: ' . $e->getMessage());
    responderErro('Erro ao carregar depoimentos.', 500);
}
