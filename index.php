<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config_site.php';

$paginaActiva = 'inicio';
$servicos = carregarServicos();
$depoimentos = carregarDepoimentos(apenasDestaque: true);
$faq = carregarFaq();
$galeriaHome = carregarGaleria(apenasDestaque: true);

// Fallback: se não houver imagens em destaque, pega as 5 primeiras
if (empty($galeriaHome)) {
  $galeriaHome = carregarGaleria();
  $galeriaHome = array_slice($galeriaHome, 0, 5);
}

$titulo = h($cfg['seo_titulo_homepage'] ?? 'JF NÍTIDA — Higienização Profissional');
$descricao = h($cfg['seo_descricao_homepage'] ?? '');
$whatsapp = h($cfg['empresa_whatsapp'] ?? '244956430789');
?>
<!DOCTYPE html>
<html lang="pt-PT">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $titulo ?></title>
  <meta name="description" content="<?= $descricao ?>" />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="https://jfnitida.pt/" />
  <meta property="og:title" content="<?= $titulo ?>" />
  <meta property="og:description" content="<?= $descricao ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="https://jfnitida.com/" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="estilo.css" />
</head>

<body>

  <?php require __DIR__ . '/includes/cabecalho.php'; ?>

  <!-- HERÓI -->
  <section class="heroi" id="inicio">
    
    <div class="heroi_fundo">
      <img src="assets/hero-bg-DHRt_POo.jpg" alt="Higienização profissional de sofá"
        class="heroi_imagem_fundo heroi_slide ativa" />
      <img src="assets/dd98558d-9bd1-41db-8bed-6284d4b92992-CcbsyE30.jpg" alt="Sofá higienizado"
        class="heroi_imagem_fundo heroi_slide" />
      <img src="assets/af99e346-f4f0-48e6-89ea-e85b309d55da-CHwYdstr.jpg" alt="Carpete limpa"
        class="heroi_imagem_fundo heroi_slide" />
      <div class="heroi_sobreposicao"></div>
    </div>

    <div class="heroi_conteudo contentor">
      <div class="heroi_texto">
        <span class="heroi_etiqueta"><?= h($cfg['hero_etiqueta'] ?? 'LIMPEZA IMPECÁVEL') ?></span>
        <h1 class="heroi_titulo">
          <?= h($cfg['hero_titulo_linha1'] ?? 'Higienização que') ?><br />
          <em><?= h($cfg['hero_titulo'] ?? 'transforma') ?></em>
        </h1>
        <p class="heroi_descricao"><?= h($cfg['hero_descricao'] ?? '') ?></p>
        <div class="heroi_acoes">
          <a href="servicos.php" class="botao botao_primario">
            <i class="fa-solid fa-list"></i> Ver Serviços
          </a>
          <a href="https://wa.me/<?= $whatsapp ?>" class="botao botao_contorno" target="_blank"
            rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp"></i> Agendar agora
          </a>
        </div>
      </div>
    </div>
    <div class="heroi_indicador_scroll" aria-hidden="true">
      <i class="fa-solid fa-chevron-down"></i>
    </div>
  </section>

  <!-- SERVIÇOS EM DESTAQUE -->
  <section class="servicos_destaque" id="servicos">
    <div class="contentor">
      <div class="secao_cabecalho">
        <h2 class="secao_titulo">Os Nossos Serviços</h2>
        <p class="secao_subtitulo">Oferecemos uma gama completa de serviços de higienização profissional.</p>
      </div>
      <div class="servicos_grelha">
        <?php
        $iconesPorSlug = [
          'sofas-tecido' => 'fa-solid fa-couch',
          'sofas-napa' => 'fa-solid fa-couch',
          'colchoes' => 'fa-solid fa-bed',
          'tapetes-carpetes' => 'fa-solid fa-layer-group',
          'cortinas' => 'fa-solid fa-wind',
          'viaturas' => 'fa-solid fa-car',
          'cadeiras-poltronas' => 'fa-solid fa-chair',
          'impermeabilizacao' => 'fa-solid fa-droplet-slash',
        ];
        foreach (array_slice($servicos, 0, 6) as $cat):
          $icone = $cat['icone'] ?: ($iconesPorSlug[$cat['slug']] ?? 'fa-solid fa-star');
          $primeiraImg = carregarGaleria($cat['slug']);
          $imgSrc = !empty($primeiraImg) ? h($primeiraImg[0]['caminho']) : 'assets/fc9a9d18-e8d1-4e08-898a-a440a7efe7eb-CgxG2kzV.jpg';
          $imgAlt = !empty($primeiraImg) ? h($primeiraImg[0]['alt_texto'] ?? $cat['nome']) : h($cat['nome']);
          $precoMin = !empty($cat['itens']) ? min(array_column($cat['itens'], 'preco')) : 0;
          ?>
          <div class="servico_cartao">
            <div class="servico_cartao_imagem">
              <img src="<?= $imgSrc ?>" alt="<?= $imgAlt ?>" loading="lazy" />
            </div>
            <div class="servico_cartao_corpo">
              <div class="servico_icone"><i class="<?= h($icone) ?>"></i></div>
              <h3 class="servico_titulo"><?= h($cat['nome']) ?></h3>
              <p class="servico_descricao"><?= h($cat['descricao'] ?? '') ?></p>
              <a href="servicos.php#<?= h($cat['slug']) ?>" class="servico_ligacao">
                Ver preços <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="secao_rodape_acao">
        <a href="servicos.php" class="botao botao_primario">
          Ver todos os serviços <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- GALERIA PRÉVIA -->
  <?php if (!empty($galeriaHome)): ?>
    <section class="galeria_previa">
      <div class="contentor">
        <div class="secao_cabecalho">
          <h2 class="secao_titulo">Os Nossos Trabalhos</h2>
          <p class="secao_subtitulo">
            Veja a excelência dos nossos serviços através das fotografias dos nossos trabalhos realizados.
          </p>
        </div>
        <div class="galeria_previa_grelha">
          <?php foreach (array_slice($galeriaHome, 0, 5) as $i => $img): ?>
            <div class="galeria_previa_item<?= $i === 0 ? ' galeria_previa_item_grande' : '' ?>">
              <img src="<?= h($img['caminho']) ?>" alt="<?= h($img['alt_texto'] ?? 'Trabalho realizado') ?>"
                loading="lazy" />
              <div class="galeria_previa_sobreposicao">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="secao_rodape_acao">
          <p class="galeria_subtexto">Resultados nítidos e impecáveis em todos os serviços realizados.</p>
          <a href="galeria.php" class="botao botao_secundario">
            Ver galeria completa <i class="fa-solid fa-images"></i>
          </a>
        </div>
      </div>
    </section>
  <?php endif; ?>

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
              <div class="depoimento_estrelas" aria-label="<?= (int) $dep['avaliacao'] ?> estrelas">
                <?= gerarEstrelas((int) $dep['avaliacao']) ?>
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

  <!-- FAQ -->
  <?php if (!empty($faq)): ?>
    <section class="faq" id="faq">
      <div class="contentor">
        <div class="secao_cabecalho">
          <h2 class="secao_titulo">Perguntas Frequentes</h2>
        </div>
        <div class="faq_lista" id="faq_lista">
          <?php foreach ($faq as $i => $item):
            $n = $i + 1; ?>
            <div class="faq_item" id="faq_item_<?= $n ?>">
              <button class="faq_pergunta" aria-expanded="false" aria-controls="faq_resposta_<?= $n ?>">
                <span><?= h($item['pergunta']) ?></span>
                <i class="fa-solid fa-chevron-down faq_icone" aria-hidden="true"></i>
              </button>
              <div class="faq_resposta" id="faq_resposta_<?= $n ?>" role="region" hidden>
                <p><?= h($item['resposta']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <!-- CTA FINAL -->
  <section class="cta_final">
    <div class="contentor">
      <div class="cta_final_conteudo">
        <h2 class="cta_final_titulo">Pronto para ter um espaço nítido?</h2>
        <p class="cta_final_descricao">Agende agora a sua higienização e veja a diferença!</p>
        <div class="cta_final_acoes">
          <a href="https://wa.me/<?= $whatsapp ?>" class="botao botao_branco" target="_blank" rel="noopener noreferrer">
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