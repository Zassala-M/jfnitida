<?php
/**
 * JF NÍTIDA — Cabeçalho Partilhado
 * Variável esperada: $paginaActiva (ex: 'inicio', 'servicos', 'galeria', 'sobre', 'contacto')
 * Variável esperada: $cfg (array de configurações — carregado pelo includes/config_site.php)
 */
$paginaActiva = $paginaActiva ?? 'inicio';
$nome = $cfg['empresa_nome'] ?? 'JF NÍTIDA';
$whatsapp = $cfg['empresa_whatsapp'] ?? '244956430789';

$navegacao = [
  'inicio' => ['href' => 'index.php', 'label' => 'Início'],
  'servicos' => ['href' => 'servicos.php', 'label' => 'Serviços'],
  'galeria' => ['href' => 'galeria.php', 'label' => 'Galeria'],
  'sobre' => ['href' => 'sobre.php', 'label' => 'Sobre'],
  'contacto' => ['href' => 'contacto.php', 'label' => 'Contacto'],
];
?>
<header class="cabecalho" id="cabecalho">
  <div class="cabecalho_interno contentor">
    <a href="index.php" class="cabecalho_logo" aria-label="<?= h($nome) ?> - Página Inicial">
      <img src="assets/logo-BZ5nkCXG.png" alt="<?= h($nome) ?> Logo" class="logo_imagem" />
      <span class="cabecalho_nome_marca">JF<span>NÍTIDA</span></span>
    </a>


    <nav class="navegacao" id="navegacao" aria-label="Navegação principal">
      <ul class="navegacao_lista">
        <?php foreach ($navegacao as $chave => $item): ?>
          <li>
            <a href="<?= $item['href'] ?>" class="navegacao_ligacao<?= $paginaActiva === $chave ? ' ativo' : '' ?>">
              <?= $item['label'] ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="cabecalho_acoes">
      <a href="https://wa.me/<?= h($whatsapp) ?>" class="botao botao_whatsapp" target="_blank" rel="noopener noreferrer"
        aria-label="Contactar pelo WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
        <span>WhatsApp</span>
      </a>
      <button class="menu_toggle" id="menu_toggle" aria-label="Abrir menu" aria-expanded="false"
        aria-controls="navegacao">
        <span class="menu_toggle_barra"></span>
        <span class="menu_toggle_barra"></span>
        <span class="menu_toggle_barra"></span>
      </button>
    </div>
  </div>
</header>

<div class="menu_overlay" id="menu_overlay" aria-hidden="true"></div>