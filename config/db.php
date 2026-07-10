<?php
/**
 * JF NÍTIDA — Ligação à Base de Dados via PDO
 *
 * Utilização nos outros ficheiros PHP:
 *
 *   require_once __DIR__ . '/../config/db.php';
 *   $pdo = obterPDO();
 *
 * A ligação é criada uma única vez (singleton) e reutilizada
 * em todos os pedidos da mesma execução.
 */

declare(strict_types=1);

require_once __DIR__ . '/env.php';

/**
 * Devolve a instância PDO (singleton).
 * Lança PDOException se a ligação falhar.
 */
function obterPDO(): PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $host   = env('DB_HOST', 'localhost');
    $porta  = env('DB_PORT', '3306');
    $nome   = env('DB_NAME', 'jf_nitida');
    $user   = env('DB_USER', 'root');
    $pass   = env('DB_PASS', '');

    $dsn = "mysql:host={$host};port={$porta};dbname={$nome};charset=utf8mb4";

    $opcoes = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // lança excepções em erros
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,          // arrays associativos por defeito
        PDO::ATTR_EMULATE_PREPARES   => false,                     // prepared statements nativos
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $opcoes);
    } catch (PDOException $e) {
        // Em produção nunca expor detalhes da ligação
        if (env('APP_ENV', 'production') === 'development') {
            throw $e;
        }
        // Em produção: log silencioso e mensagem genérica
        error_log('[JF NÍTIDA] Erro de ligação à BD: ' . $e->getMessage());
        http_response_code(503);
        die(json_encode([
            'sucesso' => false,
            'erro'    => 'Serviço temporariamente indisponível.',
        ]));
    }

    return $pdo;
}
