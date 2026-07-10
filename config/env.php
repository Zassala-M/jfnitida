<?php
/**
 * JF NÍTIDA — Carregador de Variáveis de Ambiente
 * Lê o ficheiro .env da raiz do projecto e carrega
 * as variáveis para $_ENV e getenv().
 */

declare(strict_types=1);

function carregarEnv(string $caminho): void
{
    if (!file_exists($caminho)) {
        throw new RuntimeException(
            'Ficheiro .env não encontrado em: ' . $caminho
        );
    }

    $linhas = file($caminho, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($linhas as $linha) {
        // Ignorar comentários
        $linha = trim($linha);
        if ($linha === '' || str_starts_with($linha, '#')) {
            continue;
        }

        // Separar chave e valor
        if (!str_contains($linha, '=')) {
            continue;
        }

        [$chave, $valor] = explode('=', $linha, 2);

        $chave = trim($chave);
        $valor = trim($valor);

        // Remover aspas do valor se existirem
        if (
            (str_starts_with($valor, '"') && str_ends_with($valor, '"')) ||
            (str_starts_with($valor, "'") && str_ends_with($valor, "'"))
        ) {
            $valor = substr($valor, 1, -1);
        }

        // Carregar para o ambiente se ainda não definido
        if (!array_key_exists($chave, $_ENV)) {
            $_ENV[$chave]    = $valor;
            $_SERVER[$chave] = $valor;
            putenv("{$chave}={$valor}");
        }
    }
}

// Carregar automaticamente ao incluir este ficheiro
carregarEnv(dirname(__DIR__) . '/.env');

/**
 * Obtém uma variável de ambiente com valor por defeito opcional.
 */
function env(string $chave, mixed $padrao = null): mixed
{
    $valor = $_ENV[$chave] ?? getenv($chave);

    if ($valor === false || $valor === null) {
        return $padrao;
    }

    // Converter strings booleanas
    return match (strtolower((string) $valor)) {
        'true',  '1', 'yes' => true,
        'false', '0', 'no'  => false,
        default             => $valor,
    };
}
