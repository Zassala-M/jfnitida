<?php
/**
 * JF NÍTIDA — Endpoint de Login
 * POST /api/auth/login.php
 *
 * Body JSON: { "email": "...", "password": "..." }
 * Resposta:  { "sucesso": true/false, "mensagem": "..." }
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

exigirMetodo('POST');
iniciarSessao();

// Se já está autenticado, não precisa de fazer login outra vez
if (!empty($_SESSION['admin_id'])) {
    responderSucesso(null, 'Já autenticado.');
}

// Ler corpo do pedido
$corpo = lerCorpoJson();

$email    = trim((string) ($corpo['email']    ?? ''));
$password = (string) ($corpo['password'] ?? '');

// Validação básica
$erros = [];
if ($email === '')    $erros[] = 'O email é obrigatório.';
if ($password === '') $erros[] = 'A password é obrigatória.';
if (!empty($erros))   responderErro('Dados em falta.', 400, $erros);

if (!emailValido($email)) {
    responderErro('Formato de email inválido.', 400);
}

// Protecção contra força bruta: máximo 5 tentativas por IP em 15 minutos
$ip         = $_SERVER['REMOTE_ADDR'] ?? 'desconhecido';
$chaveRato  = 'login_tentativas_' . md5($ip);

if (!isset($_SESSION[$chaveRato])) {
    $_SESSION[$chaveRato] = ['total' => 0, 'desde' => time()];
}

$rasto = &$_SESSION[$chaveRato];

// Repor contador se já passaram 15 minutos
if ((time() - $rasto['desde']) > 900) {
    $rasto = ['total' => 0, 'desde' => time()];
}

if ($rasto['total'] >= 5) {
    $restam = 900 - (time() - $rasto['desde']);
    responderErro(
        'Demasiadas tentativas. Aguarde ' . ceil($restam / 60) . ' minuto(s).',
        429
    );
}

// Procurar administrador pelo email
try {
    $pdo  = obterPDO();
    $stmt = $pdo->prepare(
        'SELECT id, nome, email, password_hash, nivel, ativo
         FROM administradores
         WHERE email = ?
         LIMIT 1'
    );
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] Erro na query de login: ' . $e->getMessage());
    responderErro('Erro interno. Tente novamente.', 500);
}

// Verificar se o utilizador existe e a password está correcta
if (!$admin || !password_verify($password, $admin['password_hash'])) {
    $rasto['total']++;
    responderErro('Email ou password incorrectos.', 401);
}

// Verificar se a conta está activa
if (!(bool) $admin['ativo']) {
    responderErro('Esta conta está desactivada. Contacte o administrador.', 403);
}

// Login bem-sucedido — limpar tentativas e criar sessão
unset($_SESSION[$chaveRato]);

// Regenerar ID da sessão para prevenir session fixation
session_regenerate_id(true);

$_SESSION['admin_id']    = (int) $admin['id'];
$_SESSION['admin_nome']  = $admin['nome'];
$_SESSION['admin_email'] = $admin['email'];
$_SESSION['admin_nivel'] = (int) $admin['nivel'];
$_SESSION['login_em']    = time();

// Actualizar último login na base de dados
try {
    $pdo->prepare('UPDATE administradores SET ultimo_login = NOW() WHERE id = ?')
        ->execute([$admin['id']]);
} catch (PDOException) {
    // Não interromper o login se esta actualização falhar
}

// Registar acção no log
registarLog('login', 'administradores', (int) $admin['id']);

responderSucesso(
    ['nome' => $admin['nome'], 'nivel' => $admin['nivel']],
    'Login efectuado com sucesso.'
);
