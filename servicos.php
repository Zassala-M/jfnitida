<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config_site.php';

$paginaActiva = 'servicos';
$servicos     = carregarServicos();
$whatsapp     = h($cfg['empresa_whatsapp'] ?? '244956430789');

$passos = [
  ['num' => '1', 'titulo' => 'Contacto',     'desc' => 'Fale connosco pelo WhatsApp ou telefone.'],
  ['num' => '2', 'titulo' => 'Agendamento',  'desc' => 'Escolhemos a data e hora mais conveniente.'],
  ['num' => '3', 'titulo' => 'Confirmação',  'desc' => 'Confirmamos todos os detalhes do serviço.'],
  ['num' => '4', 'titulo' => 'Execução',     'desc' => 'Realizamos o serviço na sua casa ou local.'],
];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Serviços e Preços — <?= h($cfg['empresa_nome'] ?? 'JF NÍTIDA') ?></title>
  <meta name="description" content="Conheça os nossos serviços de higienização profissional com preços fixos em Kwanzas." />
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
    <h1 class="heroi_pagina_titulo">Os Nossos Serviços</h1>
    <p class="heroi_pagina_descricao">Higienização profissional com preços transparentes. Fornecemos todos os materiais.</p>
  </div>
</section>

<!-- DIFERENCIAIS -->
<section class="diferenciais">
  <div class="contentor">
    <div class="diferenciais_grelha">
      <div class="diferencial_item">
        <div class="diferencial_icone"><i class="fa-solid fa-shield-halved"></i></div>
        <div class="diferencial_texto">
          <strong>Qualidade Garantida</strong>
          <span>Equipamento profissional e produtos certificados.</span>
        </div>
      </div>
      <div class="diferencial_item">
        <div class="diferencial_icone"><i class="fa-solid fa-users"></i></div>
        <div class="diferencial_texto">
          <strong>Equipa Dedicada</strong>
          <span>2 a 3 profissionais por serviço para garantir eficiência.</span>
        </div>
      </div>
      <div class="diferencial_item">
        <div class="diferencial_icone"><i class="fa-solid fa-toolbox"></i></div>
        <div class="diferencial_texto">
          <strong>Materiais Incluídos</strong>
          <span>Não precisa de fornecer nada. Tratamos de tudo.</span>
        </div>
      </div>
      <div class="diferencial_item">
        <div class="diferencial_icone"><i class="fa-solid fa-leaf"></i></div>
        <div class="diferencial_texto">
          <strong>Eco-Friendly</strong>
          <span>Produtos biodegradáveis, seguros para a família.</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SERVIÇOS E PREÇOS -->
<section class="servicos_secao">
  <div class="contentor">

    <?php if (empty($servicos)): ?>
      <p class="texto_suave" style="text-align:center;padding:48px 0">
        De momento não há serviços disponíveis. Contacte-nos para mais informações.
      </p>
    <?php else: ?>

    <?php foreach ($servicos as $cat):
      $imagensCat = carregarGaleria($cat['slug']);
      $imgSrc = !empty($imagensCat) ? h($imagensCat[0]['caminho']) : '';
      $imgAlt = !empty($imagensCat) ? h($imagensCat[0]['alt_texto'] ?? $cat['nome']) : h($cat['nome']);
    ?>
    <div class="servico_bloco" id="<?= h($cat['slug']) ?>">
      <div class="servico_bloco_cabecalho">
        <div class="servico_bloco_icone"><i class="<?= h($cat['icone']) ?>"></i></div>
        <div>
          <h2 class="servico_bloco_titulo"><?= h($cat['nome']) ?></h2>
          <?php if ($cat['descricao']): ?>
          <p class="servico_bloco_descricao"><?= h($cat['descricao']) ?></p>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($imgSrc): ?>
      <div class="servico_bloco_imagem">
        <img src="<?= $imgSrc ?>" alt="<?= $imgAlt ?>" loading="lazy" />
      </div>
      <?php endif; ?>

      <?php if (!empty($cat['itens'])): ?>

        <?php
        // Verificar se é serviço sob consulta (único item com preço 0)
        $apenasConsulta = count($cat['itens']) === 1 && (float)$cat['itens'][0]['preco'] === 0.0;
        ?>

        <?php if ($apenasConsulta): ?>
        <div class="servico_bloco_consulta_conteudo">
          <div class="consulta_icone"><i class="fa-solid fa-message"></i></div>
          <div class="consulta_texto">
            <strong>Preço sob consulta</strong>
            <p><?= h($cat['itens'][0]['descricao'] ?? 'Contacte-nos para obter um orçamento personalizado.') ?></p>
          </div>
          <a href="https://wa.me/<?= $whatsapp ?>" class="botao botao_primario"
             target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp"></i> Pedir orçamento
          </a>
        </div>
        <?php else: ?>
        <table class="preco_tabela" aria-label="Preços — <?= h($cat['nome']) ?>">
          <tbody>
            <?php foreach ($cat['itens'] as $item): ?>
            <tr>
              <td><?= h($item['nome_item']) ?></td>
              <td><?= formatarPreco((float)$item['preco']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <div class="servico_bloco_rodape">
          <a href="https://wa.me/<?= $whatsapp ?>" class="botao botao_primario"
             target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp"></i> Agendar este serviço
          </a>
        </div>
        <?php endif; ?>

      <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

  </div>
</section>

<!-- COMO FUNCIONA -->
<section class="como_funciona">
  <div class="contentor">
    <div class="secao_cabecalho">
      <h2 class="secao_titulo">Como Funciona</h2>
      <p class="secao_subtitulo">Processo simples, do primeiro contacto até ao resultado final.</p>
    </div>
    <div class="passos_grelha">
      <?php foreach ($passos as $p): ?>
      <div class="passo_item">
        <div class="passo_numero"><?= h($p['num']) ?></div>
        <h3 class="passo_titulo"><?= h($p['titulo']) ?></h3>
        <p class="passo_descricao"><?= h($p['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA FINAL -->
<section class="cta_final">
  <div class="contentor">
    <div class="cta_final_conteudo">
      <h2 class="cta_final_titulo">Pronto para agendar?</h2>
      <p class="cta_final_descricao">Agende agora a sua higienização e veja a diferença!</p>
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
