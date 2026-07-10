<?php
/**
 * JF NÍTIDA — Carregador de Configurações para Páginas Públicas
 * Incluído no topo de cada página .php pública.
 * Fornece $cfg (array de configurações) e funções auxiliares.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

/**
 * Carrega as configurações públicas da BD.
 * Em caso de falha devolve valores por defeito.
 */
function carregarConfiguracoes(): array
{
    $defaults = [
        'empresa_nome'          => 'JF NÍTIDA',
        'empresa_telefone'      => '+244 956 430 789',
        'empresa_email'         => 'jfnitida@gmail.com',
        'empresa_whatsapp'      => '244956430789',
        'empresa_localizacao'   => 'Luanda, Golf 2',
        'empresa_facebook'      => '',
        'cfg_clientes'          => '500+',
        'cfg_servicos_realizados' => '1000+',
        'cfg_avaliacao'         => '5★',
        'hero_etiqueta'         => 'SOFÁS IMPECÁVEIS',
        'hero_titulo'           => 'transforma',
        'hero_descricao'        => 'Serviços profissionais de limpeza para estofados, veículos e muito mais.',
        'seo_titulo_homepage'   => 'JF NÍTIDA — Higienização Profissional de Estofados, Veículos e Mais',
        'seo_descricao_homepage'=> 'JF NÍTIDA oferece serviços profissionais de higienização de sofás, colchões, carpetes, veículos e impermeabilização.',
    ];

    try {
        $chaves = array_keys($defaults);
        $marcadores = implode(',', array_fill(0, count($chaves), '?'));
        $stmt = obterPDO()->prepare(
            "SELECT chave, valor FROM configuracoes WHERE chave IN ({$marcadores})"
        );
        $stmt->execute($chaves);
        foreach ($stmt->fetchAll() as $row) {
            $defaults[$row['chave']] = $row['valor'];
        }
    } catch (Throwable) {
        // Falha silenciosa — usa defaults
    }

    return $defaults;
}

/**
 * Carrega os serviços activos agrupados por categoria.
 */
function carregarServicos(): array
{
    try {
        $pdo = obterPDO();

        $cats = $pdo->query(
            'SELECT id, nome, slug, icone, descricao, ordem
             FROM categorias_servico WHERE ativo = 1 ORDER BY ordem ASC'
        )->fetchAll();

        $itens = $pdo->query(
            'SELECT id, categoria_id, nome_item, preco, descricao
             FROM servicos WHERE ativo = 1 ORDER BY categoria_id ASC, ordem ASC'
        )->fetchAll();

        $itensPorCat = [];
        foreach ($itens as $item) {
            $itensPorCat[$item['categoria_id']][] = $item;
        }
        foreach ($cats as &$cat) {
            $cat['itens'] = $itensPorCat[$cat['id']] ?? [];
        }

        return $cats;
    } catch (Throwable) {
        return [];
    }
}

/**
 * Carrega imagens da galeria (activas).
 */
function carregarGaleria(?string $categoriaSlug = null, bool $apenasDestaque = false): array
{
    try {
        $sql = 'SELECT g.id, g.caminho, g.alt_texto, g.legenda,
                       g.em_destaque, c.nome AS categoria_nome, c.slug AS categoria_slug
                FROM galeria g
                INNER JOIN categorias_servico c ON c.id = g.categoria_id
                WHERE g.ativo = 1 AND c.ativo = 1';
        $params = [];
        if ($apenasDestaque) $sql .= ' AND g.em_destaque = 1';
        if ($categoriaSlug)  { $sql .= ' AND c.slug = ?'; $params[] = $categoriaSlug; }
        $sql .= ' ORDER BY g.ordem ASC, g.id DESC';

        $stmt = obterPDO()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (Throwable) {
        return [];
    }
}

/**
 * Carrega depoimentos aprovados.
 */
function carregarDepoimentos(bool $apenasDestaque = false): array
{
    try {
        $sql = 'SELECT nome_cliente, localizacao, texto, avaliacao
                FROM depoimentos WHERE aprovado = 1';
        if ($apenasDestaque) $sql .= ' AND em_destaque = 1';
        $sql .= ' ORDER BY ordem ASC';
        return obterPDO()->query($sql)->fetchAll();
    } catch (Throwable) {
        return [];
    }
}

/**
 * Carrega FAQ activas.
 */
function carregarFaq(): array
{
    try {
        return obterPDO()->query(
            'SELECT id, pergunta, resposta FROM perguntas_frequentes WHERE ativo = 1 ORDER BY ordem ASC'
        )->fetchAll();
    } catch (Throwable) {
        return [];
    }
}

/**
 * Escapa uma string para uso seguro em HTML.
 */
function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Formata preço em KZ.
 */
function formatarPreco(float $preco): string
{
    return $preco == 0
        ? 'Sob consulta'
        : number_format($preco, 0, ',', '.') . ' KZ';
}

/**
 * Gera estrelas HTML para avaliação.
 */
function gerarEstrelas(int $avaliacao): string
{
    $estrelas = str_repeat('<i class="fa-solid fa-star"></i>', min(5, $avaliacao));
    $vazias   = str_repeat('<i class="fa-regular fa-star"></i>', max(0, 5 - $avaliacao));
    return $estrelas . $vazias;
}

// Carregar configurações globais
$cfg = carregarConfiguracoes();
