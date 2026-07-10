<?php
/**
 * JF NÍTIDA — API Pública: Configurações do Site
 * GET /api/publico/configuracoes.php
 * Devolve apenas as configurações seguras para o frontend público.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('GET');

// Chaves que podem ser expostas publicamente
$chavesPublicas = [
    'empresa_nome',
    'empresa_telefone',
    'empresa_email',
    'empresa_whatsapp',
    'empresa_localizacao',
    'empresa_facebook',
    'cfg_clientes',
    'cfg_servicos_realizados',
    'cfg_avaliacao',
    'hero_etiqueta',
    'hero_titulo',
    'hero_descricao',
    'seo_titulo_homepage',
    'seo_descricao_homepage',
];

try {
    $marcadores = implode(',', array_fill(0, count($chavesPublicas), '?'));
    $stmt = obterPDO()->prepare(
        "SELECT chave, valor FROM configuracoes WHERE chave IN ({$marcadores})"
    );
    $stmt->execute($chavesPublicas);
    $rows = $stmt->fetchAll();

    $config = [];
    foreach ($rows as $row) {
        $config[$row['chave']] = $row['valor'];
    }

    responderSucesso($config);

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] api publica config: ' . $e->getMessage());
    responderErro('Erro ao carregar configurações.', 500);
}
