<?php
/**
 * JF NÍTIDA — Upload de Imagem para a Galeria
 * POST /api/galeria/upload.php  (multipart/form-data)
 * Campos: ficheiro (file), categoria_id, alt_texto, em_destaque, ativo
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('POST');
exigirAutenticacao();

// Validar presença do ficheiro
if (empty($_FILES['ficheiro']) || $_FILES['ficheiro']['error'] !== UPLOAD_ERR_OK) {
    $codigos = [
        UPLOAD_ERR_INI_SIZE   => 'O ficheiro excede o limite do servidor.',
        UPLOAD_ERR_FORM_SIZE  => 'O ficheiro excede o limite do formulário.',
        UPLOAD_ERR_PARTIAL    => 'O ficheiro foi enviado parcialmente.',
        UPLOAD_ERR_NO_FILE    => 'Nenhum ficheiro enviado.',
        UPLOAD_ERR_NO_TMP_DIR => 'Pasta temporária em falta.',
        UPLOAD_ERR_CANT_WRITE => 'Erro ao escrever no disco.',
    ];
    $codigo  = $_FILES['ficheiro']['error'] ?? UPLOAD_ERR_NO_FILE;
    responderErro($codigos[$codigo] ?? 'Erro desconhecido no upload.', 400);
}

$ficheiro    = $_FILES['ficheiro'];
$categoriaId = (int)   ($_POST['categoria_id']  ?? 0);
$altTexto    = limpar( (string) ($_POST['alt_texto']   ?? ''));
$emDestaque  = (int)   (bool) ($_POST['em_destaque'] ?? 0);
$ativo       = (int)   (bool) ($_POST['ativo']       ?? 1);

if ($categoriaId <= 0) responderErro('Categoria inválida.', 400);

// Validar tipo MIME real (não confiar no campo do browser)
$tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];
$tipoReal = mime_content_type($ficheiro['tmp_name']);

if (!in_array($tipoReal, $tiposPermitidos, true)) {
    responderErro('Tipo de ficheiro não permitido. Use JPG, PNG ou WebP.', 400);
}

// Validar tamanho (5 MB)
if ($ficheiro['size'] > 5 * 1024 * 1024) {
    responderErro('O ficheiro excede o tamanho máximo de 5 MB.', 400);
}

// Gerar nome único para o ficheiro
$extensoes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$extensao  = $extensoes[$tipoReal];
$nomeFich  = uniqid('jfn_', true) . '.' . $extensao;

// Pasta de destino
$pastaUploads = dirname(__DIR__, 2) . '/uploads/galeria/';

if (!is_dir($pastaUploads)) {
    mkdir($pastaUploads, 0755, true);
}

$caminhoCompleto = $pastaUploads . $nomeFich;
$caminhoRelativo = 'uploads/galeria/' . $nomeFich;

// Mover ficheiro da pasta temporária para o destino
if (!move_uploaded_file($ficheiro['tmp_name'], $caminhoCompleto)) {
    error_log('[JF NÍTIDA] Falha ao mover ficheiro para: ' . $caminhoCompleto);
    responderErro('Erro ao guardar o ficheiro. Verifique as permissões da pasta uploads/galeria/.', 500);
}

// Guardar registo na base de dados
try {
    $pdo = obterPDO();

    // Verificar se a categoria existe
    $cat = $pdo->prepare('SELECT id FROM categorias_servico WHERE id = ?');
    $cat->execute([$categoriaId]);
    if (!$cat->fetch()) {
        unlink($caminhoCompleto); // apagar ficheiro já guardado
        responderErro('Categoria não encontrada.', 404);
    }

    // Calcular próxima ordem
    $ordem = (int) $pdo->query(
        "SELECT COALESCE(MAX(ordem), 0) + 1 FROM galeria WHERE categoria_id = {$categoriaId}"
    )->fetchColumn();

    $stmt = $pdo->prepare(
        'INSERT INTO galeria
            (categoria_id, nome_ficheiro, caminho, alt_texto, em_destaque, ordem, ativo)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $categoriaId,
        $nomeFich,
        $caminhoRelativo,
        $altTexto ?: null,
        $emDestaque,
        $ordem,
        $ativo,
    ]);

    $novoId = (int) $pdo->lastInsertId();

    registarLog('upload_imagem', 'galeria', $novoId, [
        'ficheiro' => $nomeFich,
        'categoria_id' => $categoriaId,
    ]);

    responderSucesso([
        'id'      => $novoId,
        'caminho' => $caminhoRelativo,
        'nome'    => $nomeFich,
    ], 'Imagem enviada com sucesso.', 201);

} catch (PDOException $e) {
    // Se a BD falhar, apagar o ficheiro já guardado
    if (file_exists($caminhoCompleto)) unlink($caminhoCompleto);
    error_log('[JF NÍTIDA] upload galeria BD: ' . $e->getMessage());
    responderErro('Erro ao registar imagem na base de dados.', 500);
}
