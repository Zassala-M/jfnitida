<?php
/**
 * JF NÍTIDA — Listar Configurações
 * GET /api/configuracoes/listar.php
 */
declare(strict_types=1);
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
exigirMetodo('GET');
exigirAutenticacao();

try {
    $rows = obterPDO()->query(
        'SELECT chave, valor, grupo FROM configuracoes ORDER BY grupo ASC, chave ASC'
    )->fetchAll();

    // Converter para objecto chave => valor (mais fácil de usar no JS)
    $config = [];
    foreach ($rows as $row) {
        $config[$row['chave']] = $row['valor'];
    }

    responderSucesso($config);
} catch (PDOException $e) {
    error_log('[JF NÍTIDA] listar config: ' . $e->getMessage());
    responderErro('Erro ao carregar configurações.', 500);
}
