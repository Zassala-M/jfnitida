<?php
/**
 * JF NÍTIDA — Editar Imagem da Galeria
 * PUT /api/galeria/editar.php
 * Body: { id, categoria_id, alt_texto, em_destaque, ativo }
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('PUT');
exigirAutenticacao();

$corpo = lerCorpoJson();

$erros = validarCamposObrigatorios($corpo, ['id', 'categoria_id']);
if (!empty($erros)) responderErro('Dados em falta.', 400, $erros);

$id          = (int)   $corpo['id'];
$categoriaId = (int)   $corpo['categoria_id'];
$altTexto    = limpar((string) ($corpo['alt_texto']   ?? ''));
$legenda     = limpar((string) ($corpo['legenda']     ?? ''));
$emDestaque  = (int)   (bool) ($corpo['em_destaque'] ?? false);
$ativo       = isset($corpo['ativo']) ? (int)(bool) $corpo['ativo'] : 1;

if ($id <= 0) responderErro('ID inválido.', 400);

try {
    $pdo  = obterPDO();
    $stmt = $pdo->prepare(
        'UPDATE galeria
         SET categoria_id = ?, alt_texto = ?, legenda = ?, em_destaque = ?, ativo = ?
         WHERE id = ?'
    );
    $stmt->execute([
        $categoriaId,
        $altTexto  ?: null,
        $legenda   ?: null,
        $emDestaque,
        $ativo,
        $id,
    ]);

    if ($stmt->rowCount() === 0) responderErro('Imagem não encontrada.', 404);

    registarLog('editou_imagem', 'galeria', $id);

    responderSucesso(null, 'Imagem actualizada com sucesso.');

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] editar galeria: ' . $e->getMessage());
    responderErro('Erro ao actualizar imagem.', 500);
}
