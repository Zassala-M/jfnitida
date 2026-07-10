<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('PUT');
exigirAutenticacao();

$adminActual = adminActual();
$corpo = lerCorpoJson();
$id = (int) ($corpo['id'] ?? 0);

if ($id <= 0)
    responderErro('ID inválido.', 400);

// Super-admin pode editar qualquer conta.
// Editor só pode editar a sua própria conta (e não pode mudar o nível).
if ($adminActual['nivel'] < 2 && $adminActual['id'] !== $id) {
    responderErro('Acesso negado. Só pode editar a sua própria conta.', 403);
}

$nome = limpar((string) ($corpo['nome'] ?? ''));
$email = limpar((string) ($corpo['email'] ?? ''));
$nivel = (int) ($corpo['nivel'] ?? 1);
$ativo = (int) (bool) ($corpo['ativo'] ?? true);
$password = (string) ($corpo['password'] ?? '');

if ($nome === '')
    responderErro('O nome é obrigatório.', 400);
if (!emailValido($email))
    responderErro('Email inválido.', 400);

// Editor não pode alterar o seu próprio nível
if ($adminActual['nivel'] < 2) {
    $nivel = $adminActual['nivel'];
    $ativo = 1; // editor não pode desactivar a sua própria conta
}

try {
    $pdo = obterPDO();

    // Verificar se email já existe noutro registo
    $existe = $pdo->prepare('SELECT id FROM administradores WHERE email = ? AND id != ?');
    $existe->execute([$email, $id]);
    if ($existe->fetch())
        responderErro('Este email já está em uso por outro administrador.', 409);

    // Actualizar dados base
    $stmt = $pdo->prepare(
        'UPDATE administradores SET nome = ?, email = ?, nivel = ?, ativo = ? WHERE id = ?'
    );
    $stmt->execute([$nome, $email, $nivel, $ativo, $id]);

    // Actualizar password apenas se foi fornecida
    if ($password !== '') {
        if (mb_strlen($password) < 8)
            responderErro('A password deve ter pelo menos 8 caracteres.', 400);
        if (!preg_match('/[A-Z]/', $password))
            responderErro('A password deve ter pelo menos uma letra maiúscula.', 400);
        if (!preg_match('/[0-9]/', $password))
            responderErro('A password deve ter pelo menos um número.', 400);

        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
        $pdo->prepare('UPDATE administradores SET password_hash = ? WHERE id = ?')
            ->execute([$hash, $id]);
    }

    registarLog('editou_admin', 'administradores', $id, ['nome' => $nome]);
    responderSucesso(null, 'Administrador actualizado com sucesso.');

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] editar admin: ' . $e->getMessage());
    responderErro('Erro ao actualizar administrador.', 500);
}