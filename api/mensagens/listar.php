<?php
/**
 * JF NÍTIDA — Listar Mensagens de Contacto
 * GET /api/mensagens/listar.php
 */
declare(strict_types=1);
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
exigirMetodo('GET');
exigirAutenticacao();

try {
    $rows = obterPDO()->query(
        'SELECT id, nome, email, telefone, servico, mensagem,
                lida, respondida, notas_internas,
                DATE_FORMAT(criado_em, "%d/%m/%Y") AS criado_em
         FROM mensagens_contacto
         ORDER BY criado_em DESC'
    )->fetchAll();

    foreach ($rows as &$r) {
        $r['lida']       = (bool) $r['lida'];
        $r['respondida'] = (bool) $r['respondida'];
    }

    responderSucesso($rows);
} catch (PDOException $e) {
    error_log('[JF NÍTIDA] listar mensagens: ' . $e->getMessage());
    responderErro('Erro ao carregar mensagens.', 500);
}
