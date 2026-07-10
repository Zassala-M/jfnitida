<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('POST');
exigirAutenticacao();

$admin = adminActual();
if ($admin['nivel'] < 2) {
    responderErro('Acesso negado. Apenas super-administradores.', 403);
}

$corpo = lerCorpoJson();
$erros = validarCamposObrigatorios($corpo, ['nome', 'email', 'password', 'nivel']);
if (!empty($erros))
    responderErro('Dados em falta.', 400, $erros);

$nome = limpar((string) $corpo['nome']);
$email = limpar((string) $corpo['email']);
$password = (string) $corpo['password'];
$nivel = (int) $corpo['nivel'];
$ativo = (int) (bool) ($corpo['ativo'] ?? true);

if (!emailValido($email))
    responderErro('Email inválido.', 400);
if (mb_strlen($password) < 8)
    responderErro('A password deve ter pelo menos 8 caracteres.', 400);
if (!preg_match('/[A-Z]/', $password))
    responderErro('A password deve ter pelo menos uma letra maiúscula.', 400);
if (!preg_match('/[0-9]/', $password))
    responderErro('A password deve ter pelo menos um número.', 400);
if (!in_array($nivel, [1, 2], true))
    responderErro('Nível inválido.', 400);

try {
    $pdo = obterPDO();

    // Verificar se email já existe
    $existe = $pdo->prepare('SELECT id FROM administradores WHERE email = ?');
    $existe->execute([$email]);
    if ($existe->fetch())
        responderErro('Já existe um administrador com este email.', 409);

    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

    $stmt = $pdo->prepare(
        'INSERT INTO administradores (nome, email, password_hash, nivel, ativo)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$nome, $email, $hash, $nivel, $ativo]);
    $novoId = (int) $pdo->lastInsertId();

    registarLog('criou_admin', 'administradores', $novoId, ['email' => $email, 'nivel' => $nivel]);
    responderSucesso(['id' => $novoId], 'Administrador criado com sucesso.', 201);

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] criar admin: ' . $e->getMessage());
    responderErro('Erro ao criar administrador.', 500);
}