<?php
/**
 * JF NÍTIDA — Guardar Configurações
 * POST /api/configuracoes/guardar.php
 * Body: objecto com pares chave => valor
 */
declare(strict_types=1);
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
exigirMetodo('POST');
exigirAutenticacao();

$corpo = lerCorpoJson();
if (empty($corpo)) responderErro('Nenhuma configuração enviada.', 400);

// Chaves permitidas — segurança: só actualizar chaves conhecidas
$chavesPermitidas = [
    'empresa_nome', 'empresa_telefone', 'empresa_email',
    'empresa_whatsapp', 'empresa_localizacao', 'empresa_facebook',
    'cfg_clientes', 'cfg_servicos_realizados', 'cfg_avaliacao',
    'hero_etiqueta', 'hero_titulo', 'hero_descricao',
    'seo_titulo_homepage', 'seo_descricao_homepage',
    'email_notificacao_contacto', 'notificacao_ativa',
];

try {
    $pdo  = obterPDO();
    $stmt = $pdo->prepare(
        'INSERT INTO configuracoes (chave, valor)
         VALUES (?, ?)
         ON DUPLICATE KEY UPDATE valor = VALUES(valor)'
    );

    $guardadas = 0;
    foreach ($corpo as $chave => $valor) {
        if (!in_array($chave, $chavesPermitidas, true)) continue;
        $stmt->execute([$chave, (string) $valor]);
        $guardadas++;
    }

    registarLog('guardou_configuracoes', 'configuracoes', null, ['total' => $guardadas]);
    responderSucesso(['guardadas' => $guardadas], 'Configurações guardadas com sucesso.');

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] guardar config: ' . $e->getMessage());
    responderErro('Erro ao guardar configurações.', 500);
}
