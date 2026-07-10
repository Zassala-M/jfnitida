<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config_site.php';

$paginaActiva = 'galeria';
$categorias   = array_map(fn($c) => ['id' => $c['id'], 'nome' => $c['nome'], 'slug' => $c['slug']], carregarServicos());
$galeria      = carregarGaleria();
$whatsapp     = h($cfg['empresa_whatsapp'] ?? '244956430789');
$total        = count($galeria);
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Galeria de Trabalhos — <?= h($cfg['empresa_nome'] ?? 'JF NÍTIDA') ?></title>
  <meta name="description" content="Veja a excelência dos nossos serviços através das fotografias dos nossos trabalhos realizados." />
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
    <h1 class="heroi_pagina_titulo">Galeria de Trabalhos</h1>
    <p class="heroi_pagina_descricao">
      Veja a excelência dos nossos serviços em sofás, carpetes e mais através das fotografias dos nossos trabalhos realizados.
    </p>
  </div>
</section>

<!-- GALERIA -->
<section class="galeria_secao">
  <div class="contentor">

    <!-- Contador e filtros -->
    <div class="galeria_controles">
      <p class="galeria_contador">
        A mostrar <span id="contador_visivel"><?= $total ?></span>
        de <span id="contador_total"><?= $total ?></span> fotografias
      </p>
      <div class="galeria_filtros" role="group" aria-label="Filtrar por categoria">
        <button class="filtro_botao ativo" data-filtro="todos">
          <i class="fa-solid fa-images"></i> Todos
        </button>
        <?php foreach ($categorias as $cat): ?>
        <button class="filtro_botao" data-filtro="<?= h($cat['slug']) ?>">
          <?= h($cat['nome']) ?>
        </button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Grelha de imagens -->
    <?php if (empty($galeria)): ?>
    <p class="texto_suave" style="text-align:center;padding:48px 0">
      Ainda não existem imagens publicadas. Volte em breve!
    </p>
    <?php else: ?>
    <div class="galeria_grelha" id="galeria_grelha">
      <?php foreach ($galeria as $img): ?>
      <div class="galeria_item"
           data-categoria="<?= h($img['categoria_slug']) ?>"
           tabindex="0" role="button"
           aria-label="Ver imagem — <?= h($img['alt_texto'] ?? 'Trabalho realizado') ?>">
        <img src="<?= h($img['caminho']) ?>"
             alt="<?= h($img['alt_texto'] ?? 'Trabalho realizado') ?>"
             loading="lazy" />
        <div class="galeria_item_sobreposicao">
          <i class="fa-solid fa-magnifying-glass-plus"></i>
        </div>
        <span class="galeria_item_etiqueta"><?= h($img['categoria_nome'] ?? '') ?></span>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

  </div>
</section>

<!-- CTA FINAL -->
<section class="cta_final">
  <div class="contentor">
    <div class="cta_final_conteudo">
      <h2 class="cta_final_titulo">Quer resultados assim?</h2>
      <p class="cta_final_descricao">Agende agora a sua higienização e veja a diferença!</p>
      <div class="cta_final_acoes">
        <a href="https://wa.me/<?= $whatsapp ?>" class="botao botao_branco"
           target="_blank" rel="noopener noreferrer">
          <i class="fa-brands fa-whatsapp"></i> Agendar pelo WhatsApp
        </a>
        <a href="servicos.php" class="botao botao_contorno_branco">
          <i class="fa-solid fa-list"></i> Ver preços
        </a>
      </div>
    </div>
  </div>
</section>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true"
     aria-label="Visualizador de imagem" tabindex="-1">
  <button class="lightbox_fechar" id="lightbox_fechar" aria-label="Fechar visualizador">
    <i class="fa-solid fa-xmark"></i>
  </button>
  <button class="lightbox_nav lightbox_nav_anterior" id="lightbox_anterior" aria-label="Imagem anterior">
    <i class="fa-solid fa-chevron-left"></i>
  </button>
  <img class="lightbox_imagem" id="lightbox_imagem" src="" alt="" />
  <button class="lightbox_nav lightbox_nav_proximo" id="lightbox_proximo" aria-label="Próxima imagem">
    <i class="fa-solid fa-chevron-right"></i>
  </button>
</div>

<?php require __DIR__ . '/includes/rodape.php'; ?>
<?php require __DIR__ . '/includes/notificacao.php'; ?>

<script src="app.js"></script>
<script>
// Contador dinâmico ao filtrar
document.addEventListener('DOMContentLoaded', () => {
  const contadorV = document.getElementById('contador_visivel');
  const botoesF   = document.querySelectorAll('.filtro_botao');
  const itens     = document.querySelectorAll('.galeria_item');

  botoesF.forEach(btn => {
    btn.addEventListener('click', () => {
      const filtro = btn.dataset.filtro;
      let visiveis = 0;
      itens.forEach(item => {
        const v = filtro === 'todos' || item.dataset.categoria === filtro;
        visiveis += v ? 1 : 0;
      });
      if (contadorV) contadorV.textContent = visiveis;
    });
  });

  // Acessibilidade teclado
  itens.forEach(item => {
    item.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); item.click(); }
    });
  });
});
</script>
</body>
</html>
