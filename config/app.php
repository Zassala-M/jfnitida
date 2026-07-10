<?php
/**
 * JF NÍTIDA — Funções Auxiliares Globais
 * Incluído em todos os ficheiros PHP da aplicação.
 * Fornece helpers de resposta JSON, segurança e sanitização.
 */

declare(strict_types=1);

require_once __DIR__ . '/env.php';

/* ------------------------------------------------
   CABEÇALHOS GLOBAIS
   ------------------------------------------------ */

// Forçar UTF-8 em todas as respostas
header('Content-Type: application/json; charset=UTF-8');

// Segurança básica
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');

// Permitir pedidos fetch() do mesmo domínio
$origem = env('APP_URL', 'http://localhost');
header("Access-Control-Allow-Origin: {$origem}");
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

// Responder imediatamente a pedidos OPTIONS (preflight CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}


/* ------------------------------------------------
   RESPOSTAS JSON PADRONIZADAS
   ------------------------------------------------ */

/**
 * Envia resposta de sucesso e termina.
 *
 * @param mixed  $dados   Dados a incluir na resposta
 * @param string $mensagem Mensagem legível (opcional)
 * @param int    $codigo  Código HTTP (padrão: 200)
 */
function responderSucesso(mixed $dados = null, string $mensagem = '', int $codigo = 200): never
{
    http_response_code($codigo);
    echo json_encode([
        'sucesso'  => true,
        'mensagem' => $mensagem,
        'dados'    => $dados,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Envia resposta de erro e termina.
 *
 * @param string $mensagem Mensagem de erro legível
 * @param int    $codigo   Código HTTP (padrão: 400)
 * @param array  $erros    Lista de erros de validação (opcional)
 */
function responderErro(string $mensagem, int $codigo = 400, array $erros = []): never
{
    http_response_code($codigo);
    echo json_encode([
        'sucesso'  => false,
        'mensagem' => $mensagem,
        'erros'    => $erros,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}


/* ------------------------------------------------
   MÉTODO HTTP
   ------------------------------------------------ */

/**
 * Verifica se o método HTTP do pedido é o esperado.
 * Termina com 405 se não corresponder.
 */
function exigirMetodo(string ...$metodos): void
{
    $metodoActual = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    $permitidos   = array_map('strtoupper', $metodos);

    if (!in_array($metodoActual, $permitidos, true)) {
        header('Allow: ' . implode(', ', $permitidos));
        responderErro('Método não permitido.', 405);
    }
}

/**
 * Lê e devolve o corpo do pedido como array associativo (JSON).
 * Termina com 400 se o JSON for inválido.
 */
function lerCorpoJson(): array
{
    $corpo = file_get_contents('php://input');
    if ($corpo === false || $corpo === '') {
        return [];
    }

    $dados = json_decode($corpo, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        responderErro('Corpo do pedido com JSON inválido.');
    }

    return $dados ?? [];
}


/* ------------------------------------------------
   SANITIZAÇÃO E VALIDAÇÃO
   ------------------------------------------------ */

/**
 * Limpa uma string de espaços e caracteres especiais HTML.
 */
function limpar(string $valor): string
{
    return htmlspecialchars(trim($valor), ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Verifica se uma string é um email válido.
 */
function emailValido(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Verifica se um campo obrigatório está preenchido.
 * Devolve array de erros (vazio se tudo ok).
 *
 * @param array $dados   Array de dados recebidos
 * @param array $campos  Lista de nomes de campos obrigatórios
 */
function validarCamposObrigatorios(array $dados, array $campos): array
{
    $erros = [];
    foreach ($campos as $campo) {
        if (!isset($dados[$campo]) || trim((string) $dados[$campo]) === '') {
            $erros[] = "O campo '{$campo}' é obrigatório.";
        }
    }
    return $erros;
}


/* ------------------------------------------------
   SESSÃO
   ------------------------------------------------ */

/**
 * Inicia a sessão PHP de forma segura (se ainda não estiver iniciada).
 */
function iniciarSessao(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => env('APP_ENV') !== 'development', // HTTPS em produção
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }
}

/**
 * Verifica se existe um administrador autenticado na sessão.
 * Se não existir, termina com 401.
 * Usado no início de cada endpoint protegido.
 */
function exigirAutenticacao(): void
{
    iniciarSessao();

    if (empty($_SESSION['admin_id'])) {
        responderErro('Não autenticado. Faça login primeiro.', 401);
    }
}

/**
 * Devolve os dados do administrador da sessão actual.
 */
function adminActual(): array
{
    iniciarSessao();
    return [
        'id'    => $_SESSION['admin_id']    ?? null,
        'nome'  => $_SESSION['admin_nome']  ?? '',
        'email' => $_SESSION['admin_email'] ?? '',
        'nivel' => $_SESSION['admin_nivel'] ?? 1,
    ];
}


/* ------------------------------------------------
   REGISTO DE LOG (chama o stored procedure da BD)
   ------------------------------------------------ */

/**
 * Regista uma acção administrativa na tabela logs_admin.
 *
 * @param string     $acao      Ex: 'criou_servico', 'apagou_imagem'
 * @param string     $tabela    Nome da tabela afectada
 * @param int|null   $registoId ID do registo afectado
 * @param array      $detalhe   Dados extra (serão codificados em JSON)
 */
function registarLog(string $acao, string $tabela = '', ?int $registoId = null, array $detalhe = []): void
{
    try {
        $pdo   = obterPDO();
        $admin = adminActual();
        $ip    = $_SERVER['REMOTE_ADDR'] ?? null;
        $det   = empty($detalhe) ? null : json_encode($detalhe, JSON_UNESCAPED_UNICODE);

        $stmt = $pdo->prepare('CALL registar_log(?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $admin['id'],
            $admin['nome'],
            $acao,
            $tabela ?: null,
            $registoId,
            $det,
            $ip,
        ]);
    } catch (Throwable) {
        // Falha no log não deve interromper a operação principal
    }
}
