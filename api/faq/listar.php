<?php
/**
 * JF NÍTIDA — Listar FAQ
 * GET /api/faq/listar.php
 */
declare(strict_types=1);
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
exigirMetodo('GET');
exigirAutenticacao();
try {
    $rows = obterPDO()->query(
        'SELECT id, pergunta, resposta, ordem, ativo FROM perguntas_frequentes ORDER BY ordem ASC'
    )->fetchAll();
    foreach ($rows as &$r) $r['ativo'] = (bool) $r['ativo'];
    responderSucesso($rows);
} catch (PDOException $e) {
    error_log('[JF NÍTIDA] listar faq: ' . $e->getMessage());
    responderErro('Erro ao carregar FAQ.', 500);
}
