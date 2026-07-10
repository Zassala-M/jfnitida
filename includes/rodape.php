<?php
/**
 * JF NÍTIDA — Rodapé Partilhado
 * Variável esperada: $cfg (array de configurações)
 */
$nome = $cfg['empresa_nome'] ?? 'JF NÍTIDA';
$telefone = $cfg['empresa_telefone'] ?? '+244 956 430 789';
$email = $cfg['empresa_email'] ?? 'jfnitida@gmail.com';
$whatsapp = $cfg['empresa_whatsapp'] ?? '244956430789';
$facebook = $cfg['empresa_facebook'] ?? '';
?>
<footer class="rodape">
  <div class="rodape_topo contentor">

    <div class="rodape_coluna rodape_coluna_marca">
      <a href="index.php" class="rodape_logo" aria-label="<?= h($nome) ?>">
        <img src="assets/logo-BZ5nkCXG.png" alt="<?= h($nome) ?>" class="logo_imagem" />
        <span class="rodape_nome_marca">JF<span>NÍTIDA</span></span>
      </a>
      <p class="rodape_descricao">
        Serviços profissionais de limpeza, lavagem e higienização (carpetes, automóveis, móveis, a seco, aspiração,
        húmida, etc).
      </p>
      <div class="rodape_redes_sociais">
        <a href="https://wa.me/<?= h($whatsapp) ?>" aria-label="WhatsApp" target="_blank" rel="noopener noreferrer"
          class="rede_social_ligacao">
          <i class="fa-brands fa-whatsapp"></i>
        </a>
        <?php if ($facebook): ?>
          <a href="<?= h($facebook) ?>" aria-label="Facebook" target="_blank" rel="noopener noreferrer"
            class="rede_social_ligacao">
            <i class="fa-brands fa-facebook-f"></i>
          </a>
        <?php endif; ?>
        <a href="mailto:<?= h($email) ?>" aria-label="Email" class="rede_social_ligacao">
          <i class="fa-solid fa-envelope"></i>
        </a>
      </div>
    </div>

    <div class="rodape_coluna">
      <h3 class="rodape_titulo_coluna">Navegação</h3>
      <ul class="rodape_lista">
        <li><a href="index.php" class="rodape_ligacao">Início</a></li>
        <li><a href="servicos.php" class="rodape_ligacao">Serviços &amp; Preços</a></li>
        <li><a href="galeria.php" class="rodape_ligacao">Galeria</a></li>
        <li><a href="sobre.php" class="rodape_ligacao">Sobre Nós</a></li>
        <li><a href="contacto.php" class="rodape_ligacao">Contacto</a></li>
      </ul>
    </div>

    <div class="rodape_coluna">
      <h3 class="rodape_titulo_coluna">Serviços</h3>
      <ul class="rodape_lista">
        <li><a href="servicos.php" class="rodape_ligacao">Sofás, cadeiras e poltronas</a></li>
        <li><a href="servicos.php" class="rodape_ligacao">Carpetes &amp; Tapetes</a></li>
        <li><a href="servicos.php" class="rodape_ligacao">Colchões</a></li>
        <li><a href="servicos.php" class="rodape_ligacao">Cortinados</a></li>
        <li><a href="servicos.php" class="rodape_ligacao">Interior de Veículos</a></li>
      </ul>
    </div>

    <div class="rodape_coluna">
      <h3 class="rodape_titulo_coluna">Contactos &amp; Redes</h3>
      <ul class="rodape_lista rodape_lista_contactos">
        <li>
          <a href="tel:<?= h($telefone) ?>" class="rodape_ligacao">
            <i class="fa-solid fa-phone"></i> <?= h($telefone) ?>
          </a>
        </li>
        <li>
          <a href="mailto:<?= h($email) ?>" class="rodape_ligacao">
            <i class="fa-solid fa-envelope"></i> <?= h($email) ?>
          </a>
        </li>
        <li>
          <a href="https://wa.me/<?= h($whatsapp) ?>" class="rodape_ligacao" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp"></i> WhatsApp
          </a>
        </li>
        <?php if ($facebook): ?>
          <li>
            <a href="<?= h($facebook) ?>" class="rodape_ligacao" target="_blank" rel="noopener noreferrer">
              <i class="fa-brands fa-facebook-f"></i> Facebook
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>

  </div>

  <div class="rodape_fundo">
    <div class="contentor">
      <p class="rodape_direitos">
        &copy; <?= date('Y') ?> <?= h($nome) ?>. Todos os direitos reservados.
        <a href="login.php" class="rodape_admin_link" aria-label="Acesso administrativo">
          <i class="fa-solid fa-lock"></i>
        </a>
      </p>
    </div>
  </div>
</footer>