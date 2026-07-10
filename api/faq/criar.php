<?php
/**
 * JF NÍTIDA — Criar Pergunta FAQ
 * POST /api/faq/criar.php
 */
declare(strict_types=1);
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
exigirMetodo('POST');
exigirAutenticacao();

$corpo = lerCorpoJson();
$erros = validarCamposObrigatorios($corpo, ['pergunta', 'resposta']);
if (!empty($erros)) responderErro('Dados em falta.', 400, $erros);

$pergunta = limpar((string) $corpo['pergunta']);
$resposta = limpar((string) $corpo['resposta']);
$ativo    = (int) (bool) ($corpo['ativo'] ?? true);

try {
    $pdo   = obterPDO();
    $ordem = (int) $pdo->query('SELECT COALESCE(MAX(ordem),0)+1 FROM perguntas_frequentes')->fetchColumn();
    $stmt  = $pdo->prepare(
        'INSERT INTO perguntas_frequentes (pergunta, resposta, ordem, ativo) VALUES (?,?,?,?)'
    );
    $stmt->execute([$pergunta, $resposta, $ordem, $ativo]);
    $novoId = (int) $pdo->lastInsertId();
    registarLog('criou_faq', 'perguntas_frequentes', $novoId);
    responderSucesso(['id' => $novoId], 'Pergunta criada.', 201);
} catch (PDOException $e) {
    error_log('[JF NÍTIDA] criar faq: ' . $e->getMessage());
    responderErro('Erro ao criar pergunta.', 500);
}
