<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config_site.php';

$paginaActiva = 'contacto';
$servicos     = carregarServicos();
$telefone     = h($cfg['empresa_telefone']  ?? '+244 956 430 789');
$email        = h($cfg['empresa_email']     ?? 'jfnitida@gmail.com');
$whatsapp     = h($cfg['empresa_whatsapp']  ?? '244956430789');
$localizacao  = h($cfg['empresa_localizacao'] ?? 'Luanda, Golf 2');
$facebook     = h($cfg['empresa_facebook']  ?? '');
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contacto — <?= h($cfg['empresa_nome'] ?? 'JF NÍTIDA') ?></title>
  <meta name="description" content="Fale connosco e agende a sua higienização por WhatsApp, telefone, email ou formulário." />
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
    <h1 class="heroi_pagina_titulo">Contacto</h1>
    <p class="heroi_pagina_descricao">Fale connosco e agende a sua higienização.</p>
  </div>
</section>

<!-- CONTACTO PRINCIPAL -->
<section class="contacto_secao">
  <div class="contentor">
    <div class="contacto_grelha">

      <!-- FORMULÁRIO -->
      <div class="contacto_formulario_coluna">
        <h2 class="contacto_titulo_coluna">Envie-nos uma mensagem</h2>
        <p class="contacto_descricao_coluna">
          Preencha o formulário e entraremos em contacto o mais brevemente possível.
        </p>

        <form class="formulario_grupo" id="formulario_contacto" novalidate>

          <div class="formulario_linha">
            <div class="formulario_campo">
              <label for="campo_nome">
                Nome <span class="campo_obrigatorio" aria-hidden="true">*</span>
              </label>
              <input type="text" id="campo_nome" name="nome"
                     placeholder="O seu nome completo"
                     required autocomplete="name" />
              <span class="erro_campo" id="erro_nome" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i> Por favor introduza o seu nome.
              </span>
            </div>
            <div class="formulario_campo">
              <label for="campo_telefone">Telefone</label>
              <input type="tel" id="campo_telefone" name="telefone"
                     placeholder="+244 956 430 789"
                     autocomplete="tel" />
            </div>
          </div>

          <div class="formulario_campo">
            <label for="campo_email">
              Email <span class="campo_obrigatorio" aria-hidden="true">*</span>
            </label>
            <input type="email" id="campo_email" name="email"
                   placeholder="o.seu@email.com"
                   required autocomplete="email" />
            <span class="erro_campo" id="erro_email" role="alert">
              <i class="fa-solid fa-circle-exclamation"></i> Por favor introduza um email válido.
            </span>
          </div>

          <div class="formulario_campo">
            <label for="campo_servico">Serviço pretendido</label>
            <select id="campo_servico" name="servico">
              <option value="">Selecione um serviço (opcional)</option>
              <?php foreach ($servicos as $cat): ?>
              <option value="<?= h($cat['nome']) ?>"><?= h($cat['nome']) ?></option>
              <?php endforeach; ?>
              <option value="Outro">Outro</option>
            </select>
          </div>

          <div class="formulario_campo">
            <label for="campo_mensagem">
              Mensagem <span class="campo_obrigatorio" aria-hidden="true">*</span>
            </label>
            <textarea id="campo_mensagem" name="mensagem"
                      placeholder="Descreva o serviço que pretende, a localização e qualquer detalhe relevante..."
                      required rows="5"></textarea>
            <span class="erro_campo" id="erro_mensagem" role="alert">
              <i class="fa-solid fa-circle-exclamation"></i> Por favor escreva a sua mensagem.
            </span>
          </div>

          <p class="formulario_nota">
            <i class="fa-solid fa-lock"></i>
            Os seus dados são tratados com confidencialidade e não são partilhados com terceiros.
          </p>

          <button type="submit" class="botao botao_primario botao_submit_formulario" id="botao_submit">
            <i class="fa-solid fa-paper-plane"></i>
            <span id="botao_submit_texto">Enviar mensagem</span>
          </button>

        </form>
      </div>

      <!-- INFORMAÇÕES DE CONTACTO -->
      <div class="contacto_info_coluna">
        <h2 class="contacto_titulo_coluna">Informações de Contacto</h2>
        <p class="contacto_descricao_coluna">
          Pode contactar-nos pelos seguintes meios ou visitar-nos na nossa localização.
        </p>

        <div class="contacto_info_lista">
          <div class="info_contacto_item">
            <div class="info_contacto_icone info_contacto_icone_whatsapp">
              <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div class="info_contacto_texto">
              <strong>WhatsApp</strong>
              <a href="https://wa.me/<?= $whatsapp ?>" target="_blank" rel="noopener noreferrer">
                <?= $telefone ?>
              </a>
            </div>
          </div>

          <div class="info_contacto_item">
            <div class="info_contacto_icone"><i class="fa-solid fa-phone"></i></div>
            <div class="info_contacto_texto">
              <strong>Telefone</strong>
              <a href="tel:<?= $telefone ?>"><?= $telefone ?></a>
            </div>
          </div>

          <div class="info_contacto_item">
            <div class="info_contacto_icone"><i class="fa-solid fa-envelope"></i></div>
            <div class="info_contacto_texto">
              <strong>Email</strong>
              <a href="mailto:<?= $email ?>"><?= $email ?></a>
            </div>
          </div>

          <div class="info_contacto_item">
            <div class="info_contacto_icone"><i class="fa-solid fa-location-dot"></i></div>
            <div class="info_contacto_texto">
              <strong>Localização</strong>
              <span><?= $localizacao ?> — Deslocamo-nos até si</span>
            </div>
          </div>
        </div>

        <!-- Redes sociais -->
        <div class="contacto_redes">
          <h3 class="contacto_redes_titulo">Siga-nos</h3>
          <div class="contacto_redes_lista">
            <a href="https://wa.me/<?= $whatsapp ?>"
               class="contacto_rede_item contacto_rede_whatsapp"
               target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
              <i class="fa-brands fa-whatsapp"></i>
              <span>WhatsApp</span>
            </a>
            <?php if ($facebook): ?>
            <a href="<?= $facebook ?>"
               class="contacto_rede_item contacto_rede_facebook"
               target="_blank" rel="noopener noreferrer" aria-label="Facebook">
              <i class="fa-brands fa-facebook-f"></i>
              <span>Facebook</span>
            </a>
            <?php endif; ?>
            <a href="mailto:<?= $email ?>"
               class="contacto_rede_item contacto_rede_email"
               aria-label="Email">
              <i class="fa-solid fa-envelope"></i>
              <span>Email</span>
            </a>
          </div>
        </div>

        <!-- Disponibilidade -->
        <div class="contacto_disponibilidade">
          <div class="contacto_disponibilidade_icone"><i class="fa-solid fa-clock"></i></div>
          <div>
            <strong>Disponibilidade</strong>
            <p>Respondemos o mais brevemente possível. Para maior rapidez, contacte-nos pelo WhatsApp.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- CTA WHATSAPP -->
<section class="contacto_cta_whatsapp">
  <div class="contentor">
    <div class="contacto_cta_whatsapp_conteudo">
      <div class="contacto_cta_whatsapp_icone"><i class="fa-brands fa-whatsapp"></i></div>
      <div class="contacto_cta_whatsapp_texto">
        <h2>Prefere falar diretamente?</h2>
        <p>Para uma resposta mais rápida, contacte-nos diretamente pelo WhatsApp.</p>
      </div>
      <a href="https://wa.me/<?= $whatsapp ?>" class="botao botao_primario"
         target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp"></i> Abrir WhatsApp
      </a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/rodape.php'; ?>
<?php require __DIR__ . '/includes/notificacao.php'; ?>
<script src="app.js"></script>
</body>
</html>
