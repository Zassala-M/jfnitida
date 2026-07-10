/**
 * JF NÍTIDA — JavaScript Principal
 * Responsável apenas pela interatividade: menu, FAQ, notificações, etc.
 * Nenhum HTML é gerado via JS. Nenhum dado de imagens é carregado via JS.
 */

/* =============================================
   UTILITÁRIOS GERAIS
   ============================================= */

/**
 * Seleciona um elemento do DOM
 * @param {string} seletor
 * @param {Element} [contexto=document]
 */
const selecionar = (seletor, contexto = document) => contexto.querySelector(seletor);

/**
 * Seleciona múltiplos elementos do DOM
 * @param {string} seletor
 * @param {Element} [contexto=document]
 */
const selecionarTodos = (seletor, contexto = document) => [...contexto.querySelectorAll(seletor)];

/**
 * Atualiza o ano atual no rodapé
 */
const atualizarAno = () => {
  const elementoAno = selecionar('#ano_atual');
  if (elementoAno) {
    elementoAno.textContent = new Date().getFullYear();
  }
};


/* =============================================
   MENU MÓVEL
   ============================================= */

const iniciarMenuMovel = () => {
  const botaoToggle = selecionar('#menu_toggle');
  const navegacao = selecionar('#navegacao');
  const overlay = selecionar('#menu_overlay');

  if (!botaoToggle || !navegacao || !overlay) return;

  const abrirMenu = () => {
    navegacao.classList.add('aberto');
    botaoToggle.classList.add('aberto');
    overlay.classList.add('visivel');
    botaoToggle.setAttribute('aria-expanded', 'true');
    overlay.removeAttribute('aria-hidden');
    document.body.style.overflow = 'hidden';
    // Garantir que o overlay aceita toques quando aberto
    overlay.style.pointerEvents = 'auto';
  };

  const fecharMenu = () => {
    navegacao.classList.remove('aberto');
    botaoToggle.classList.remove('aberto');
    overlay.classList.remove('visivel');
    botaoToggle.setAttribute('aria-expanded', 'false');
    overlay.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    // Garantir que o overlay NÃO aceita toques quando fechado
    overlay.style.pointerEvents = 'none';
  };

  const alternarMenu = () => {
    const estaAberto = navegacao.classList.contains('aberto');
    estaAberto ? fecharMenu() : abrirMenu();
  };

  // Inicializar com pointer-events desactivados
  overlay.style.pointerEvents = 'none';

  botaoToggle.addEventListener('click', alternarMenu);

  // Usar touchend em vez de só click para mobile
  overlay.addEventListener('click', fecharMenu);
  overlay.addEventListener('touchend', (e) => { e.preventDefault(); fecharMenu(); });

  selecionarTodos('.navegacao_ligacao').forEach(ligacao => {
    ligacao.addEventListener('click', () => {
      if (window.innerWidth <= 768) fecharMenu();
    });
  });

  document.addEventListener('keydown', (evento) => {
    if (evento.key === 'Escape' && navegacao.classList.contains('aberto')) {
      fecharMenu();
      botaoToggle.focus();
    }
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 768) fecharMenu();
  });
};


/* =============================================
   CABEÇALHO — SOMBRA AO FAZER SCROLL
   ============================================= */

const iniciarCabecalhoScroll = () => {
  const cabecalho = selecionar('#cabecalho');
  if (!cabecalho) return;

  const verificarScroll = () => {
    if (window.scrollY > 10) {
      cabecalho.classList.add('com_sombra');
    } else {
      cabecalho.classList.remove('com_sombra');
    }
  };

  window.addEventListener('scroll', verificarScroll, { passive: true });
  verificarScroll(); // verificar estado inicial
};


/* =============================================
   MARCA LIGAÇÃO ATIVA NA NAVEGAÇÃO
   ============================================= */

const marcarLigacaoAtiva = () => {
  const paginaAtual = window.location.pathname.split('/').pop() || 'index.html';
  selecionarTodos('.navegacao_ligacao').forEach(ligacao => {
    const href = ligacao.getAttribute('href');
    if (href === paginaAtual) {
      ligacao.classList.add('ativo');
    } else {
      ligacao.classList.remove('ativo');
    }
  });
};


/* =============================================
   FAQ — ACORDEÃO
   ============================================= */

const iniciarFAQ = () => {
  const perguntasFAQ = selecionarTodos('.faq_pergunta');

  perguntasFAQ.forEach(pergunta => {
    pergunta.addEventListener('click', () => {
      const item = pergunta.closest('.faq_item');
      const respostaId = pergunta.getAttribute('aria-controls');
      const resposta = selecionar(`#${respostaId}`);
      const estaAberto = !resposta.hasAttribute('hidden');

      // Fechar todos os itens abertos (comportamento de acordeão)
      selecionarTodos('.faq_item').forEach(outroItem => {
        const outraPergunta = selecionar('.faq_pergunta', outroItem);
        const outraRespostaId = outraPergunta.getAttribute('aria-controls');
        const outraResposta = selecionar(`#${outraRespostaId}`);

        outraPergunta.setAttribute('aria-expanded', 'false');
        outraResposta.setAttribute('hidden', '');
        outroItem.classList.remove('aberto');
      });

      // Abrir o item clicado (se estava fechado)
      if (!estaAberto) {
        pergunta.setAttribute('aria-expanded', 'true');
        resposta.removeAttribute('hidden');
        item.classList.add('aberto');
      }
    });
  });
};


/* =============================================
   NOTIFICAÇÃO TOAST
   ============================================= */

/**
 * Mostra uma notificação toast
 * @param {string} mensagem - Texto da mensagem
 * @param {'sucesso'|'erro'|'info'} tipo - Tipo da notificação
 * @param {number} [duracao=4000] - Duração em milissegundos
 */
const mostrarNotificacao = (mensagem, tipo = 'info', duracao = 4000) => {
  const notificacao = selecionar('#notificacao');
  const icone = selecionar('#notificacao_icone');
  const mensagemEl = selecionar('#notificacao_mensagem');
  const fecharBtn = selecionar('#notificacao_fechar');

  if (!notificacao) return;

  const icones = {
    sucesso: '<i class="fa-solid fa-circle-check"></i>',
    erro: '<i class="fa-solid fa-circle-xmark"></i>',
    info: '<i class="fa-solid fa-circle-info"></i>',
  };

  // Remover tipos anteriores
  notificacao.classList.remove('sucesso', 'erro', 'info');
  notificacao.classList.add(tipo);

  icone.innerHTML = icones[tipo] || icones.info;
  mensagemEl.textContent = mensagem;

  notificacao.classList.add('visivel');
  notificacao.removeAttribute('aria-hidden');

  // Limpar timer anterior
  if (notificacao._timerFecha) {
    clearTimeout(notificacao._timerFecha);
  }

  notificacao._timerFecha = setTimeout(() => {
    fecharNotificacao();
  }, duracao);
};

const fecharNotificacao = () => {
  const notificacao = selecionar('#notificacao');
  if (!notificacao) return;

  notificacao.classList.remove('visivel');
  notificacao.setAttribute('aria-hidden', 'true');

  if (notificacao._timerFecha) {
    clearTimeout(notificacao._timerFecha);
  }
};

const iniciarNotificacao = () => {
  const fecharBtn = selecionar('#notificacao_fechar');
  if (fecharBtn) {
    fecharBtn.addEventListener('click', fecharNotificacao);
  }
};


/* =============================================
   GALERIA — FILTROS
   ============================================= */

const iniciarFiltrosGaleria = () => {
  const botoesFilto = selecionarTodos('.filtro_botao');
  const itensGaleria = selecionarTodos('.galeria_item');

  if (!botoesFilto.length || !itensGaleria.length) return;

  botoesFilto.forEach(botao => {
    botao.addEventListener('click', () => {
      const filtro = botao.dataset.filtro;

      // Atualizar estado dos botões
      botoesFilto.forEach(b => b.classList.remove('ativo'));
      botao.classList.add('ativo');

      // Filtrar itens
      itensGaleria.forEach(item => {
        const categoria = item.dataset.categoria;
        if (filtro === 'todos' || categoria === filtro) {
          item.style.display = '';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });
};


/* =============================================
   GALERIA — LIGHTBOX
   ============================================= */

const iniciarLightbox = () => {
  const lightbox = selecionar('#lightbox');
  const lightboxImagem = selecionar('#lightbox_imagem');
  const btnFechar = selecionar('#lightbox_fechar');
  const btnAnterior = selecionar('#lightbox_anterior');
  const btnProximo = selecionar('#lightbox_proximo');
  const itensGaleria = selecionarTodos('.galeria_item');

  if (!lightbox || !lightboxImagem) return;

  let indiceAtual = 0;

  const obterItensVisiveis = () =>
    selecionarTodos('.galeria_item:not([style*="display: none"])');

  const abrirLightbox = (indice) => {
    const itensVisiveis = obterItensVisiveis();
    indiceAtual = indice;
    const item = itensVisiveis[indice];
    const imagem = selecionar('img', item);

    if (!imagem) return;

    lightboxImagem.src = imagem.src;
    lightboxImagem.alt = imagem.alt;
    lightbox.classList.add('visivel');
    document.body.style.overflow = 'hidden';
    lightbox.focus();
  };

  const fecharLightbox = () => {
    lightbox.classList.remove('visivel');
    document.body.style.overflow = '';
  };

  const navegarLightbox = (direcao) => {
    const itensVisiveis = obterItensVisiveis();
    indiceAtual = (indiceAtual + direcao + itensVisiveis.length) % itensVisiveis.length;
    const item = itensVisiveis[indiceAtual];
    const imagem = selecionar('img', item);
    if (imagem) {
      lightboxImagem.src = imagem.src;
      lightboxImagem.alt = imagem.alt;
    }
  };

  // Abrir ao clicar num item da galeria
  itensGaleria.forEach((item, indice) => {
    item.addEventListener('click', () => {
      const itensVisiveis = obterItensVisiveis();
      const indiceVisivel = itensVisiveis.indexOf(item);
      abrirLightbox(indiceVisivel >= 0 ? indiceVisivel : 0);
    });
  });

  // Fechar
  if (btnFechar) btnFechar.addEventListener('click', fecharLightbox);
  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) fecharLightbox();
  });

  // Navegação
  if (btnAnterior) btnAnterior.addEventListener('click', () => navegarLightbox(-1));
  if (btnProximo) btnProximo.addEventListener('click', () => navegarLightbox(1));

  // Teclado
  document.addEventListener('keydown', (e) => {
    if (!lightbox.classList.contains('visivel')) return;
    if (e.key === 'Escape') fecharLightbox();
    if (e.key === 'ArrowLeft') navegarLightbox(-1);
    if (e.key === 'ArrowRight') navegarLightbox(1);
  });
};


/* =============================================
   FORMULÁRIO DE CONTACTO
   ============================================= */

const validarFormulario = (formulario) => {
  let valido = true;
  const campos = selecionarTodos('[required]', formulario);

  campos.forEach(campo => {
    const grupoCampo = campo.closest('.formulario_campo');
    const erroCampo = grupoCampo ? selecionar('.erro_campo', grupoCampo) : null;

    campo.classList.remove('invalido');
    if (erroCampo) erroCampo.classList.remove('visivel');

    if (!campo.value.trim()) {
      valido = false;
      campo.classList.add('invalido');
      if (erroCampo) erroCampo.classList.add('visivel');
      return;
    }

    if (campo.type === 'email') {
      const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!regexEmail.test(campo.value.trim())) {
        valido = false;
        campo.classList.add('invalido');
        if (erroCampo) {
          erroCampo.textContent = 'Por favor introduza um email válido.';
          erroCampo.classList.add('visivel');
        }
      }
    }
  });

  return valido;
};

const iniciarFormularioContacto = () => {
  const formulario = selecionar('#formulario_contacto');
  if (!formulario) return;

  // Remover estado de erro ao escrever
  selecionarTodos('input, textarea, select', formulario).forEach(campo => {
    campo.addEventListener('input', () => {
      campo.classList.remove('invalido');
      const grupoCampo = campo.closest('.formulario_campo');
      const erroCampo = grupoCampo ? selecionar('.erro_campo', grupoCampo) : null;
      if (erroCampo) erroCampo.classList.remove('visivel');
    });
  });

  formulario.addEventListener('submit', async (evento) => {
    evento.preventDefault();

    if (!validarFormulario(formulario)) {
      mostrarNotificacao('Por favor preencha todos os campos obrigatórios.', 'erro');
      return;
    }

    const botaoSubmit = selecionar('[type="submit"]', formulario);
    const textoOriginal = botaoSubmit ? botaoSubmit.querySelector('#botao_submit_texto') : null;

    // Estado de carregamento
    if (botaoSubmit) botaoSubmit.disabled = true;
    if (textoOriginal) textoOriginal.textContent = 'A enviar...';

    // Recolher dados do formulário
    const dados = {
      nome: (selecionar('#campo_nome', formulario)?.value || '').trim(),
      email: (selecionar('#campo_email', formulario)?.value || '').trim(),
      telefone: (selecionar('#campo_telefone', formulario)?.value || '').trim(),
      servico: (selecionar('#campo_servico', formulario)?.value || '').trim(),
      mensagem: (selecionar('#campo_mensagem', formulario)?.value || '').trim(),
    };

    try {
      const resposta = await fetch('api/contacto.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(dados),
      });

      const json = await resposta.json();

      if (json.sucesso) {
        mostrarNotificacao(json.mensagem || 'Mensagem enviada com sucesso! Entraremos em contacto brevemente.', 'sucesso', 6000);
        formulario.reset();
      } else {
        mostrarNotificacao(json.mensagem || 'Ocorreu um erro. Tente novamente.', 'erro');
      }

    } catch {
      mostrarNotificacao('Erro de ligação. Por favor tente novamente.', 'erro');
    } finally {
      if (botaoSubmit) botaoSubmit.disabled = false;
      if (textoOriginal) textoOriginal.textContent = 'Enviar mensagem';
    }
  });
};


/* =============================================
   ANIMAÇÕES DE ENTRADA (INTERSECTION OBSERVER)
   ============================================= */

const iniciarAnimacoesEntrada = () => {
  // Verificar suporte
  if (!('IntersectionObserver' in window)) return;

  const elementosAnimados = selecionarTodos(
    '.servico_cartao, .depoimento_cartao, .galeria_item, .valor_cartao, .passo_item, .faq_item, .info_contacto_item, .servico_bloco'
  );

  elementosAnimados.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
  });

  const observador = new IntersectionObserver((entradas) => {
    entradas.forEach((entrada, i) => {
      if (entrada.isIntersecting) {
        const delay = parseInt(entrada.target.dataset.delay || '0');
        setTimeout(() => {
          entrada.target.style.opacity = '1';
          entrada.target.style.transform = 'translateY(0)';
        }, delay);
        observador.unobserve(entrada.target);
      }
    });
  }, {
    threshold: 0.12,
    rootMargin: '0px 0px -40px 0px'
  });

  elementosAnimados.forEach((el, indice) => {
    el.dataset.delay = String((indice % 4) * 80);
    observador.observe(el);
  });
};


/* =============================================
   BOTÃO VOLTAR AO TOPO
   ============================================= */

const iniciarBotaoTopo = () => {
  const botao = selecionar('#botao_topo');
  if (!botao) return;

  window.addEventListener('scroll', () => {
    if (window.scrollY > 400) {
      botao.classList.add('visivel');
    } else {
      botao.classList.remove('visivel');
    }
  }, { passive: true });

  botao.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
};

/* =============================================
   HERO — SLIDESHOW DE IMAGENS
   ============================================= */
const iniciarHeroSlideshow = () => {
  const slides = selecionarTodos('.heroi_slide');
  if (slides.length < 2) return;

  let indiceActual = 0;

  setInterval(() => {
    slides[indiceActual].classList.remove('ativa');
    indiceActual = (indiceActual + 1) % slides.length;
    slides[indiceActual].classList.add('ativa');
  }, 5000); // 5 segundos
};


/* =============================================
   INICIALIZAÇÃO
   ============================================= */

document.addEventListener('DOMContentLoaded', () => {
  atualizarAno();
  iniciarMenuMovel();
  iniciarCabecalhoScroll();
  marcarLigacaoAtiva();
  iniciarFAQ();
  iniciarNotificacao();
  iniciarFiltrosGaleria();
  iniciarLightbox();
  iniciarFormularioContacto();
  iniciarAnimacoesEntrada();
  iniciarBotaoTopo();
  iniciarHeroSlideshow();
});


// Expor funções úteis globalmente (para uso futuro pelo PHP/backend)
window.JFNitida = {
  mostrarNotificacao,
  fecharNotificacao,
};
