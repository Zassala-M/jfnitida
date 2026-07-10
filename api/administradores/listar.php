<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('GET');
exigirAutenticacao();

// Apenas super-admins (nível 2) podem ver a lista
$admin = adminActual();
if ($admin['nivel'] < 2) {
    responderErro('Acesso negado. Apenas super-administradores.', 403);
}

try {
    $rows = obterPDO()->query(
        'SELECT id, nome, email, nivel, ativo,
                DATE_FORMAT(ultimo_login, "%d/%m/%Y %H:%i") AS ultimo_login,
                DATE_FORMAT(criado_em,   "%d/%m/%Y") AS criado_em
         FROM administradores
         ORDER BY nivel DESC, nome ASC'
    )->fetchAll();

    foreach ($rows as &$r) {
        $r['nivel'] = (int) $r['nivel'];
        $r['ativo'] = (bool) $r['ativo'];
        unset($r['password_hash']); // nunca expor o hash
    }

    responderSucesso($rows);
} catch (PDOException $e) {
    error_log('[JF NÍTIDA] listar admins: ' . $e->getMessage());
    responderErro('Erro ao carregar administradores.', 500);
}