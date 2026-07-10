<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config_site.php';

$paginaActiva = 'sobre';
$depoimentos  = carregarDepoimentos(apenasDestaque: true);
$galeriaSobre = array_slice(carregarGaleria(), 0, 6);
$whatsapp     = h($cfg['empresa_whatsapp'] ?? '244956430789');

$clientes  = h($cfg['cfg_clientes']            ?? '500+');
$realizados = h($cfg['cfg_servicos_realizados'] ?? '1000+');
$avaliacao  = h($cfg['cfg_avaliacao']           ?? '5★');

$valores = [
  ['icone' => 'fa-solid fa-shield-halved', 'titulo' => 'Profissionalismo',     'desc' => 'Serviço de qualidade com equipamento profissional e produtos certificados.'],
  ['icone' => 'fa-solid fa-users',         'titulo' => 'Equipa Dedicada',       'desc' => '2 a 3 profissionais por serviço para garantir eficiência e rapidez.'],
  ['icone' => 'fa-solid fa-toolbox',       'titulo' => 'Materiais Incluídos',   'desc' => 'Fornecemos todos os materiais e equipamentos. Não precisa de ter nada.'],
  ['icone' => 'fa-solid fa-heart',         'titulo' => 'Cuidado',               'desc' => 'Tratamos o seu espaço como se fosse nosso. Atenção a cada detalhe.'],
];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sobre Nós — <?= h($cfg['empresa_nome'] ?? 'JF NÍTIDA') ?></title>
  <meta name="description" content="Conheça a história da JF NÍTIDA, fundada por João Figueira. Equipa dedicada e higienização profissional de confiança." />
  <meta name="robots" content="index, follow" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="estilo.css" />
</head>
<body>

<?php require __DIR__ . '/includes/cabecalho.php'; ?>

<!-- HERÓI DA PÁGINA -->
<section class="heroi_pagina">
  <div class="contentor">
    <h1 class="heroi_pagina_titulo">Sobre Nós</h1>
    <p class="heroi_pagina_descricao">Conheça a história por detrás da <?= h($cfg['empresa_nome'] ?? 'JF NÍTIDA') ?>.</p>
  </div>
</section>

<!-- A NOSSA HISTÓRIA -->
<section class="sobre_historia">
  <div class="contentor">
    <div class="sobre_historia_grelha">

      <div class="sobre_historia_texto">
        <h2 class="sobre_titulo_secao">A Nossa História</h2>
        <p>
          A <strong><?= h($cfg['empresa_nome'] ?? 'JF NÍTIDA') ?></strong> nasceu da paixão de
          <strong>João Figueira</strong> por transformar espaços. O nome "JF" vem das iniciais
          do fundador, e "NÍTIDA" representa exatamente o resultado que procuramos em cada serviço
          — um acabamento nítido, limpo e impecável.
        </p>
        <p>
          Com uma equipa dedicada de profissionais formados, oferecemos serviços de higienização
          para residências e veículos, sempre com a garantia de que fornecemos todos os materiais
          e equipamentos necessários.
        </p>
        <p>
          Acreditamos que um ambiente limpo e cuidado faz toda a diferença na qualidade de vida.
          Por isso, trabalhamos com atenção a cada detalhe, usando produtos biodegradáveis e
          técnicas modernas de limpeza profissional.
        </p>
        <div class="sobre_fundador_destaque">
          <div class="sobre_fundador_avatar"><i class="fa-solid fa-user-tie"></i></div>
          <div class="sobre_fundador_info">
            <strong>João Figueira</strong>
            <span>Fundador &amp; Director</span>
            <p>Equipa dedicada, produtos eco-friendly e higienização profissional de confiança.</p>
          </div>
        </div>
      </div>

      <?php if (!empty($galeriaSobre)): ?>
      <div class="sobre_historia_imagens">
        <div class="sobre_imagem_principal">
          <img src="<?= h($galeriaSobre[0]['caminho']) ?>"
               alt="<?= h($galeriaSobre[0]['alt_texto'] ?? 'Trabalho realizado') ?>"
               loading="lazy" />
        </div>
        <?php if (count($galeriaSobre) >= 3): ?>
        <div class="sobre_imagens_secundarias">
          <div class="sobre_imagem_secundaria">
            <img src="<?= h($galeriaSobre[1]['caminho']) ?>"
                 alt="<?= h($galeriaSobre[1]['alt_texto'] ?? 'Trabalho realizado') ?>"
                 loading="lazy" />
          </div>
          <div class="sobre_imagem_secundaria">
            <img src="<?= h($galeriaSobre[2]['caminho']) ?>"
                 alt="<?= h($galeriaSobre[2]['alt_texto'] ?? 'Trabalho realizado') ?>"
                 loading="lazy" />
          </div>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>

    </div>
  </div>
</section>

<!-- ESTATÍSTICAS -->
<section class="estatisticas">
  <div class="contentor">
    <div class="estatisticas_grelha">
      <div class="estatistica_item">
        <p class="estatistica_item_numero"><?= $clientes ?></p>
        <p class="estatistica_item_label">Clientes satisfeitos</p>
      </div>
      <div class="estatistica_item">
        <p class="estatistica_item_numero"><?= $realizados ?></p>
        <p class="estatistica_item_label">Serviços realizados</p>
      </div>
      <div class="estatistica_item">
        <p class="estatistica_item_numero"><?= $avaliacao ?></p>
        <p class="estatistica_item_label">Avaliação média</p>
      </div>
    </div>
  </div>
</section>

<!-- OS NOSSOS VALORES -->
<section class="sobre_valores">
  <div class="contentor">
    <div class="secao_cabecalho">
      <h2 class="secao_titulo">Os Nossos Valores</h2>
      <p class="secao_subtitulo">Os princípios que guiam cada serviço que realizamos.</p>
    </div>
    <div class="valores_grelha">
      <?php foreach ($valores as $v): ?>
      <div class="valor_cartao">
        <div class="valor_icone"><i class="<?= h($v['icone']) ?>"></i></div>
        <h3 class="valor_titulo"><?= h($v['titulo']) ?></h3>
        <p class="valor_descricao"><?= h($v['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- DEPOIMENTOS -->
<?php if (!empty($depoimentos)): ?>
<section class="depoimentos">
  <div class="contentor">
    <div class="secao_cabecalho">
      <h2 class="secao_titulo">O Que Dizem os Nossos Clientes</h2>
    </div>
    <div class="depoimentos_grelha">
      <?php foreach ($depoimentos as $dep): ?>
      <div class="depoimento_cartao">
        <div class="depoimento_estrelas" aria-label="<?= (int)$dep['avaliacao'] ?> estrelas">
          <?= gerarEstrelas((int)$dep['avaliacao']) ?>
        </div>
        <blockquote class="depoimento_texto">"<?= h($dep['texto']) ?>"</blockquote>
        <div class="depoimento_autor">
          <div class="depoimento_avatar"><i class="fa-solid fa-user"></i></div>
          <div class="depoimento_autor_info">
            <strong><?= h($dep['nome_cliente']) ?></strong>
            <span><?= h($dep['localizacao'] ?? 'Luanda') ?></span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- GALERIA DE MOMENTOS -->
<?php if (!empty($galeriaSobre)): ?>
<section class="sobre_galeria_momentos">
  <div class="contentor">
    <div class="secao_cabecalho">
      <h2 class="secao_titulo">Resultados Nítidos</h2>
      <p class="secao_subtitulo">Resultados impecáveis em todos os serviços realizados.</p>
    </div>
    <div class="sobre_galeria_grelha">
      <?php foreach ($galeriaSobre as $img): ?>
      <div class="sobre_galeria_item">
        <img src="<?= h($img['caminho']) ?>"
             alt="<?= h($img['alt_texto'] ?? 'Trabalho realizado') ?>"
             loading="lazy" />
      </div>
      <?php endforeach; ?>
    </div>
    <div class="secao_rodape_acao">
      <a href="galeria.php" class="botao botao_primario">
        Ver galeria completa <i class="fa-solid fa-images"></i>
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA FINAL -->
<section class="cta_final">
  <div class="contentor">
    <div class="cta_final_conteudo">
      <h2 class="cta_final_titulo">Vamos trabalhar juntos?</h2>
      <p class="cta_final_descricao">Agende agora o seu serviço e experimente a diferença.</p>
      <div class="cta_final_acoes">
        <a href="https://wa.me/<?= $whatsapp ?>" class="botao botao_branco"
           target="_blank" rel="noopener noreferrer">
          <i class="fa-brands fa-whatsapp"></i> Agendar pelo WhatsApp
        </a>
        <a href="contacto.php" class="botao botao_contorno_branco">Outras formas de contacto</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/rodape.php'; ?>
<?php require __DIR__ . '/includes/notificacao.php'; ?>
<script src="app.js"></script>
</body>
</html>
