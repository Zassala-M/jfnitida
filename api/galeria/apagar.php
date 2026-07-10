<?php
/**
 * JF NÍTIDA — Apagar Imagem da Galeria
 * DELETE /api/galeria/apagar.php
 * Body: { id }
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('DELETE');
exigirAutenticacao();

$corpo = lerCorpoJson();
$id    = (int) ($corpo['id'] ?? 0);

if ($id <= 0) responderErro('ID inválido.', 400);

try {
    $pdo = obterPDO();

    // Buscar caminho antes de apagar para remover o ficheiro do disco
    $stmt = $pdo->prepare('SELECT caminho FROM galeria WHERE id = ?');
    $stmt->execute([$id]);
    $imagem = $stmt->fetch();

    if (!$imagem) responderErro('Imagem não encontrada.', 404);

    // Apagar da BD
    $pdo->prepare('DELETE FROM galeria WHERE id = ?')->execute([$id]);

    // Apagar ficheiro do disco (apenas ficheiros em uploads/)
    $caminhoCompleto = dirname(__DIR__, 2) . '/' . $imagem['caminho'];
    if (
        str_starts_with($imagem['caminho'], 'uploads/') &&
        file_exists($caminhoCompleto)
    ) {
        unlink($caminhoCompleto);
    }

    registarLog('apagou_imagem', 'galeria', $id, ['caminho' => $imagem['caminho']]);

    responderSucesso(null, 'Imagem removida com sucesso.');

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] apagar galeria: ' . $e->getMessage());
    responderErro('Erro ao remover imagem.', 500);
}
