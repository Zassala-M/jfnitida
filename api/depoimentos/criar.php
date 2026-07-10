<?php
/**
 * JF NÍTIDA — Criar Depoimento
 * POST /api/depoimentos/criar.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('POST');
exigirAutenticacao();

$corpo = lerCorpoJson();
$erros = validarCamposObrigatorios($corpo, ['nome_cliente', 'texto']);
if (!empty($erros)) responderErro('Dados em falta.', 400, $erros);

$nome       = limpar((string)  $corpo['nome_cliente']);
$loc        = limpar((string) ($corpo['localizacao'] ?? 'Luanda'));
$texto      = limpar((string)  $corpo['texto']);
$avaliacao  = min(5, max(1, (int) ($corpo['avaliacao']  ?? 5)));
$aprovado   = (int) (bool) ($corpo['aprovado']   ?? false);
$emDestaque = (int) (bool) ($corpo['em_destaque'] ?? false);

try {
    $pdo   = obterPDO();
    $ordem = (int) $pdo->query('SELECT COALESCE(MAX(ordem),0)+1 FROM depoimentos')->fetchColumn();

    $stmt = $pdo->prepare(
        'INSERT INTO depoimentos
            (nome_cliente, localizacao, texto, avaliacao, aprovado, em_destaque, ordem)
         VALUES (?,?,?,?,?,?,?)'
    );
    $stmt->execute([$nome, $loc, $texto, $avaliacao, $aprovado, $emDestaque, $ordem]);
    $novoId = (int) $pdo->lastInsertId();

    registarLog('criou_depoimento', 'depoimentos', $novoId, ['nome' => $nome]);
    responderSucesso(['id' => $novoId], 'Depoimento criado.', 201);

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] criar depoimento: ' . $e->getMessage());
    responderErro('Erro ao criar depoimento.', 500);
}
