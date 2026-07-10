<?php
/**
 * JF NÍTIDA — API Pública: FAQ
 * GET /api/publico/faq.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('GET');

try {
    $rows = obterPDO()->query(
        'SELECT id, pergunta, resposta, ordem
         FROM perguntas_frequentes
         WHERE ativo = 1
         ORDER BY ordem ASC'
    )->fetchAll();

    responderSucesso($rows);

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] api publica faq: ' . $e->getMessage());
    responderErro('Erro ao carregar FAQ.', 500);
}
