/* =============================================
   JF NÍTIDA — JavaScript do Painel Administrativo
   Etapa 5 — Ligado à API PHP via fetch()
   Zero dados locais. Toda a informação vem da BD.
   ============================================= */

'use strict';

/* =============================================
   CACHE LOCAL (categorias para lookups rápidos)
   ============================================= */
const cache = { categorias: [] };


/* =============================================
   CAMADA DE API
   ============================================= */

const api = async (url, opcoes = {}) => {
  const defaults = { credentials: 'same-origin', headers: { 'Content-Type': 'application/json' } };
  if (opcoes.body instanceof FormData) delete defaults.headers['Content-Type'];
  const res = await fetch(url, { ...defaults, ...opcoes });
  if (res.status === 401) { window.location.href = 'login.php'; throw new Error('Sessão expirada.'); }
  return res.json();
};
const apiGet = (url) => api(url, { method: 'GET' });
const apiPost = (url, corpo) => api(url, { method: 'POST', body: corpo instanceof FormData ? corpo : JSON.stringify(corpo) });
const apiPut = (url, corpo) => api(url, { method: 'PUT', body: JSON.stringify(corpo) });
const apiDelete = (url, corpo) => api(url, { method: 'DELETE', body: JSON.stringify(corpo) });


/* =============================================
   UTILITÁRIOS
   ============================================= */

const formatarPreco = (p) => Number(p) === 0 ? 'Sob consulta' : Number(p).toLocaleString('pt-AO') + ' KZ';

const criarEl = (tag, classe, texto) => {
  const el = document.createElement(tag);
  if (classe) el.className = classe;
  if (texto !== undefined) el.textContent = texto;
  return el;
};

const criarBadge = (t, c) => criarEl('span', 'badge ' + (c || 'badge_neutro'), t);

const criarBtnIcone = (icone, extra, handler, titulo) => {
  const btn = criarEl('button', 'btn_icone ' + (extra || ''));
  btn.title = titulo || ''; btn.type = 'button';
  btn.appendChild(criarEl('i', icone));
  btn.addEventListener('click', handler);
  return btn;
};

const mostrarToast = (msg, tipo = 'sucesso') => {
  const t = document.getElementById('painel_toast');
  t.textContent = '';
  const ic = { sucesso: 'fa-solid fa-circle-check', erro: 'fa-solid fa-circle-xmark', aviso: 'fa-solid fa-triangle-exclamation' };
  t.appendChild(criarEl('i', ic[tipo] || ic.sucesso));
  t.appendChild(document.createTextNode(' ' + msg));
  t.className = 'painel_toast ' + tipo;
  t.classList.add('visivel');
  if (t._timer) clearTimeout(t._timer);
  t._timer = setTimeout(() => t.classList.remove('visivel'), 3500);
};

const mostrarCarregando = (tbodyId, cols = 6) => {
  const el = document.getElementById(tbodyId); if (!el) return;
  el.innerHTML = '';
  const tr = document.createElement('tr');
  const td = criarEl('td', 'td_vazio'); td.colSpan = cols;
  td.appendChild(criarEl('i', 'fa-solid fa-spinner fa-spin'));
  td.appendChild(document.createTextNode(' A carregar...'));
  tr.appendChild(td); el.appendChild(tr);
};

const actualizarBadgeMensagens = (total) => {
  const b = document.getElementById('badge_mensagens'); if (!b) return;
  b.textContent = total; b.classList.toggle('visivel', total > 0);
};

const nomeCategoria = (id) => (cache.categorias.find(c => c.id == id) || {}).nome || '—';
const iconeCategoria = (id) => (cache.categorias.find(c => c.id == id) || {}).icone || 'fa-solid fa-tag';

const addSwitch = (campos, id, rotulo, checked) => {
  const g = criarEl('div', 'form_grupo');
  const l = criarEl('div', 'linha_switch'); l.appendChild(criarEl('label', '', rotulo));
  const lb = criarEl('label', 'switch');
  const i = criarEl('input'); i.id = id; i.type = 'checkbox'; i.checked = !!checked;
  lb.appendChild(i); lb.appendChild(criarEl('span', 'switch_slider'));
  l.appendChild(lb); g.appendChild(l); campos.appendChild(g);
};

const addInput = (campos, id, rotulo, tipo, placeholder, valor) => {
  const g = criarEl('div', 'form_grupo');
  g.appendChild(criarEl('label', 'form_rotulo', rotulo));
  const i = criarEl('input', 'form_campo'); i.id = id; i.type = tipo; i.placeholder = placeholder;
  if (valor !== undefined) i.value = valor;
  g.appendChild(i); campos.appendChild(g);
};

const tdVazio = (texto, cols) => {
  const tr = document.createElement('tr');
  const td = criarEl('td', 'td_vazio', texto); td.colSpan = cols;
  tr.appendChild(td); return tr;
};

const tdErro = (texto, cols) => {
  const tr = tdVazio(texto, cols);
  tr.querySelector('td').style.color = 'var(--cor_erro)';
  return tr;
};


/* =============================================
   NAVEGAÇÃO
   ============================================= */

let paginaActual = 'painel';

const navegarPara = (pagina) => {
  paginaActual = pagina;
  document.querySelectorAll('.pagina').forEach(p => p.classList.remove('ativa'));
  const alvo = document.getElementById('pagina-' + pagina);
  if (alvo) alvo.classList.add('ativa');
  document.querySelectorAll('.sidebar_item').forEach(i => i.classList.toggle('ativo', i.dataset.pagina === pagina));
  if (window.innerWidth <= 768) {
    document.getElementById('painel_sidebar').classList.remove('aberta');
    document.getElementById('painel_overlay').classList.remove('ativo');
  }
  renderizarPagina(pagina);
};

const alternarSidebar = () => {
  const sb = document.getElementById('painel_sidebar');
  const ov = document.getElementById('painel_overlay');
  const pp = document.getElementById('painel_principal');
  if (window.innerWidth <= 768) { sb.classList.toggle('aberta'); ov.classList.toggle('ativo'); }
  else { sb.classList.toggle('recolhida'); pp.classList.toggle('expandida'); }
};

const renderizarPagina = (p) => {
  ({
    painel: renderizarPainel, servicos: renderizarServicos, galeria: renderizarGaleria,
    depoimentos: renderizarDepoimentos, faq: renderizarFaq,
    mensagens: renderizarMensagens, configuracoes: renderizarConfiguracoes,
    administradores: renderizarAdministradores
  })[p]?.();
};

/* =============================================
   PAINEL (DASHBOARD)
   ============================================= */

const renderizarPainel = async () => {
  try {
    const [rS, rG, rD, rM] = await Promise.all([
      apiGet('api/servicos/listar.php'), apiGet('api/galeria/listar.php'),
      apiGet('api/depoimentos/listar.php'), apiGet('api/mensagens/listar.php'),
    ]);
    const nCats = rS.sucesso ? rS.dados.length : 0;
    const nGal = rG.sucesso ? rG.dados.filter(g => g.ativo).length : 0;
    const nDep = rD.sucesso ? rD.dados.filter(d => d.aprovado).length : 0;
    const naoLidas = rM.sucesso ? rM.dados.filter(m => !m.lida).length : 0;

    document.getElementById('estat_servicos').textContent = nCats;
    document.getElementById('estat_galeria').textContent = nGal;
    document.getElementById('estat_depoimentos').textContent = nDep;
    document.getElementById('estat_mensagens').textContent = naoLidas;
    actualizarBadgeMensagens(naoLidas);

    // Actividade resumida
    const la = document.getElementById('actividade_lista');
    if (la) {
      la.innerHTML = '';
      [
        [nCats, 'categorias de serviço activas', 'actividade_ponto_primario'],
        [nGal, 'imagens publicadas na galeria', 'actividade_ponto_sucesso'],
        [nDep, 'depoimentos aprovados', 'actividade_ponto_aviso'],
        [naoLidas, 'mensagem(s) por responder', 'actividade_ponto_destaque'],
      ].forEach(([n, txt, ponto]) => {
        const item = criarEl('div', 'actividade_item');
        item.appendChild(criarEl('div', 'actividade_ponto ' + ponto));
        const w = criarEl('div');
        w.appendChild(criarEl('p', 'actividade_texto', `${n} ${txt}`));
        item.appendChild(w); la.appendChild(item);
      });
    }

    // Últimas mensagens
    const tbody = document.getElementById('tbody_mensagens_painel');
    tbody.innerHTML = '';
    const ultimas = rM.sucesso ? rM.dados.slice(0, 5) : [];
    if (!ultimas.length) {
      tbody.appendChild(tdVazio('Sem mensagens recebidas.', 4));
    } else {
      ultimas.forEach(m => {
        const tr = document.createElement('tr');
        tr.appendChild(criarEl('td', '', m.nome));
        tr.appendChild(criarEl('td', 'texto_truncado td_estreito', m.servico || '—'));
        tr.appendChild(criarEl('td', 'texto_suave texto_sm', m.criado_em));
        const tdE = document.createElement('td');
        tdE.appendChild(criarBadge(m.lida ? 'Lida' : 'Nova', m.lida ? 'badge_neutro' : 'badge_aviso'));
        tr.appendChild(tdE); tbody.appendChild(tr);
      });
    }
  } catch { mostrarToast('Erro ao carregar o painel.', 'erro'); }
};


/* =============================================
   SERVIÇOS & PREÇOS
   ============================================= */

const renderizarServicos = async () => {
  const cont = document.getElementById('servicos_por_categoria');
  cont.innerHTML = '<p class="texto_suave" style="padding:16px"><i class="fa-solid fa-spinner fa-spin"></i> A carregar...</p>';
  try {
    const r = await apiGet('api/servicos/listar.php');
    if (!r.sucesso) throw new Error(r.mensagem);
    cache.categorias = r.dados.map(c => ({ id: c.id, nome: c.nome, slug: c.slug, icone: c.icone }));
    cont.innerHTML = '';
    r.dados.forEach(cat => {
      const bloco = criarEl('div', 'servico_cat_bloco');
      const cab = criarEl('div', 'servico_cat_cabecalho');
      const tit = criarEl('div', 'servico_cat_titulo');
      tit.appendChild(criarEl('i', cat.icone));
      tit.appendChild(document.createTextNode(' ' + cat.nome));
      const btnN = criarEl('button', 'btn btn_primario'); btnN.type = 'button';
      btnN.appendChild(criarEl('i', 'fa-solid fa-plus'));
      btnN.appendChild(document.createTextNode(' Adicionar item'));
      btnN.addEventListener('click', () => abrirModalServico(null, cat.id));
      cab.appendChild(tit); cab.appendChild(btnN); bloco.appendChild(cab);

      const env = criarEl('div', 'tabela_envolvente');
      const tbl = document.createElement('table');
      const th = document.createElement('thead');
      const trH = document.createElement('tr');
      ['Item / Descrição', 'Preço (KZ)', 'Estado', 'Ações'].forEach(t => trH.appendChild(criarEl('th', '', t)));
      th.appendChild(trH); tbl.appendChild(th);
      const tbody = document.createElement('tbody');
      if (!cat.itens?.length) {
        tbody.appendChild(tdVazio('Sem itens nesta categoria.', 4));
      } else {
        cat.itens.forEach(item => {
          const tr = document.createElement('tr');
          tr.appendChild(criarEl('td', '', item.nome_item));
          const tdP = criarEl('td', ''); tdP.style.fontWeight = '600'; tdP.textContent = formatarPreco(item.preco);
          tr.appendChild(tdP);
          const tdE = document.createElement('td');
          tdE.appendChild(criarBadge(item.ativo ? 'Activo' : 'Inactivo', item.ativo ? 'badge_sucesso' : 'badge_neutro'));
          tr.appendChild(tdE);
          const tdA = document.createElement('td');
          const acs = criarEl('div', 'acoes_celula');
          acs.appendChild(criarBtnIcone('fa-solid fa-pencil', '', () => abrirModalServico(item), 'Editar'));
          acs.appendChild(criarBtnIcone('fa-solid fa-trash', 'btn_icone_perigo', () => confirmarRemocao(
            'Remover Item', `Remover "${item.nome_item}"?`,
            async () => {
              const res = await apiDelete('api/servicos/apagar.php', { id: item.id });
              mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
              if (res.sucesso) renderizarServicos();
            }), 'Remover'));
          tdA.appendChild(acs); tr.appendChild(tdA); tbody.appendChild(tr);
        });
      }
      tbl.appendChild(tbody); env.appendChild(tbl); bloco.appendChild(env); cont.appendChild(bloco);
    });
  } catch { cont.innerHTML = '<p class="texto_suave" style="padding:16px;color:var(--cor_erro)">Erro ao carregar serviços.</p>'; }
};

const abrirModalServico = (item = null, catPredef = null) => {
  const edicao = item !== null;
  abrirModal(edicao ? 'Editar Item' : 'Novo Item', () => {
    const campos = document.getElementById('modal_campos'); campos.innerHTML = '';
    const gC = criarEl('div', 'form_grupo');
    gC.appendChild(criarEl('label', 'form_rotulo', 'Categoria'));
    const sel = criarEl('select', 'form_select'); sel.id = 'modal_cat';
    cache.categorias.forEach(c => {
      const o = criarEl('option', '', c.nome); o.value = c.id;
      if (edicao && c.id == item.categoria_id) o.selected = true;
      if (!edicao && catPredef && c.id == catPredef) o.selected = true;
      sel.appendChild(o);
    });
    gC.appendChild(sel); campos.appendChild(gC);
    addInput(campos, 'modal_nome', 'Descrição do item', 'text', 'Ex: 3 Lugares em L', edicao ? item.nome_item : undefined);
    addInput(campos, 'modal_preco', 'Preço (KZ) — 0 = Sob consulta', 'number', '18000', edicao ? item.preco : undefined);
    addSwitch(campos, 'modal_ativo', 'Item activo (visível no site)', edicao ? item.ativo : true);
  }, async () => {
    const catId = parseInt(document.getElementById('modal_cat').value);
    const nome = document.getElementById('modal_nome').value.trim();
    const preco = parseFloat(document.getElementById('modal_preco').value) || 0;
    const ativo = document.getElementById('modal_ativo').checked;
    if (!nome) { mostrarToast('Preencha a descrição.', 'erro'); return; }
    const corpo = { categoria_id: catId, nome_item: nome, preco, ativo };
    const res = edicao
      ? await apiPut('api/servicos/editar.php', { id: item.id, ...corpo })
      : await apiPost('api/servicos/criar.php', corpo);
    mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
    if (res.sucesso) { fecharModal(); renderizarServicos(); }
  });
};


/* =============================================
   GALERIA
   ============================================= */

let filtroGaleriaActual = 'todos';

const renderizarGaleria = async () => {
  const fc = document.getElementById('filtros_galeria_admin'); fc.innerHTML = '';
  [{ slug: 'todos', nome: 'Todos' }, ...cache.categorias].forEach(f => {
    const btn = criarEl('button', 'filtro_btn' + (f.slug === filtroGaleriaActual ? ' ativo' : ''));
    btn.type = 'button'; btn.textContent = f.nome;
    btn.addEventListener('click', () => { filtroGaleriaActual = f.slug; renderizarGaleria(); });
    fc.appendChild(btn);
  });
  mostrarCarregando('tbody_galeria', 6);
  try {
    const url = filtroGaleriaActual === 'todos' ? 'api/galeria/listar.php' : `api/galeria/listar.php?categoria=${filtroGaleriaActual}`;
    const r = await apiGet(url); if (!r.sucesso) throw new Error();
    const tbody = document.getElementById('tbody_galeria'); tbody.innerHTML = '';
    if (!r.dados.length) { tbody.appendChild(tdVazio('Nenhuma imagem encontrada.', 6)); return; }
    r.dados.forEach(img => {
      const tr = document.createElement('tr');
      const tdI = document.createElement('td');
      const mini = document.createElement('img');
      mini.src = img.caminho; mini.alt = img.alt_texto || ''; mini.className = 'td_miniatura';
      mini.onerror = function () { this.replaceWith(criarEl('div', 'td_sem_imagem', '—')); };
      tdI.appendChild(mini); tr.appendChild(tdI);
      tr.appendChild(criarEl('td', 'texto_truncado td_estreito texto_xs', img.nome_ficheiro));
      const tdC = document.createElement('td');
      tdC.appendChild(criarBadge(img.categoria_nome || nomeCategoria(img.categoria_id), 'badge_primario'));
      tr.appendChild(tdC);
      const tdD = document.createElement('td');
      tdD.appendChild(criarBadge(img.em_destaque ? 'Sim' : 'Não', img.em_destaque ? 'badge_sucesso' : 'badge_neutro'));
      tr.appendChild(tdD);
      const tdE = document.createElement('td');
      tdE.appendChild(criarBadge(img.ativo ? 'Activa' : 'Inactiva', img.ativo ? 'badge_sucesso' : 'badge_neutro'));
      tr.appendChild(tdE);
      const tdA = document.createElement('td');
      const acs = criarEl('div', 'acoes_celula');
      acs.appendChild(criarBtnIcone('fa-solid fa-pencil', '', () => abrirModalGaleria(img), 'Editar'));
      acs.appendChild(criarBtnIcone('fa-solid fa-trash', 'btn_icone_perigo', () => confirmarRemocao(
        'Remover Imagem', 'Tem a certeza que deseja remover esta imagem?',
        async () => {
          const res = await apiDelete('api/galeria/apagar.php', { id: img.id });
          mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
          if (res.sucesso) renderizarGaleria();
        }), 'Remover'));
      tdA.appendChild(acs); tr.appendChild(tdA); tbody.appendChild(tr);
    });
  } catch {
    const tbody = document.getElementById('tbody_galeria'); tbody.innerHTML = '';
    tbody.appendChild(tdErro('Erro ao carregar galeria.', 6));
  }
};

const abrirModalGaleria = (img = null) => {
  const edicao = img !== null;
  let _ficheiro = null, _objectURL = null;
  abrirModal(edicao ? 'Editar Imagem' : 'Nova Imagem', () => {
    const campos = document.getElementById('modal_campos'); campos.innerHTML = '';

    // Área de upload / pré-visualização
    const gP = criarEl('div', 'form_grupo');
    const pa = criarEl('div', 'upload_preview_area'); pa.id = 'modal_preview_area';
    if (edicao && img.caminho) {
      const ie = document.createElement('img'); ie.src = img.caminho; ie.alt = img.alt_texto || ''; ie.className = 'upload_preview_img';
      ie.onerror = function () { this.style.display = 'none'; };
      pa.appendChild(ie); pa.appendChild(criarEl('p', 'upload_preview_legenda', img.nome_ficheiro));
    } else {
      const ph = criarEl('div', 'upload_placeholder'); ph.id = 'modal_upload_placeholder';
      ph.appendChild(criarEl('i', 'fa-solid fa-image'));
      ph.appendChild(criarEl('p', '', 'Clique para seleccionar uma imagem'));
      ph.appendChild(criarEl('span', 'upload_placeholder_sub', 'JPG, PNG — máx. 5 MB'));
      pa.appendChild(ph);
    }
    gP.appendChild(pa); campos.appendChild(gP);

    const inpF = document.createElement('input');
    inpF.id = 'modal_ficheiro'; inpF.type = 'file'; inpF.accept = 'image/jpeg,image/png,image/webp'; inpF.style.display = 'none';
    campos.appendChild(inpF);
    pa.style.cursor = 'pointer';
    pa.addEventListener('click', () => inpF.click());
    inpF.addEventListener('change', () => {
      const f = inpF.files[0]; if (!f) return;
      if (f.size > 5 * 1024 * 1024) { mostrarToast('Máximo 5 MB.', 'erro'); inpF.value = ''; return; }
      if (_objectURL) URL.revokeObjectURL(_objectURL);
      _objectURL = URL.createObjectURL(f); _ficheiro = f;
      const area = document.getElementById('modal_preview_area'); area.innerHTML = '';
      const ip = document.createElement('img'); ip.src = _objectURL; ip.alt = f.name; ip.className = 'upload_preview_img';
      area.appendChild(ip);
      area.appendChild(criarEl('p', 'upload_preview_legenda', `${f.name} (${(f.size / 1024).toFixed(0)} KB)`));
      const bt = criarEl('button', 'btn btn_secundario upload_btn_trocar'); bt.type = 'button';
      bt.appendChild(criarEl('i', 'fa-solid fa-arrows-rotate')); bt.appendChild(document.createTextNode(' Trocar'));
      bt.addEventListener('click', e => { e.stopPropagation(); inpF.click(); });
      area.appendChild(bt);
      const ia = document.getElementById('modal_alt');
      if (ia && !ia.value.trim()) ia.value = f.name.replace(/\.[^.]+$/, '').replace(/[-_]/g, ' ');
    });

    addInput(campos, 'modal_alt', 'Texto alternativo (SEO / Acessibilidade)', 'text', 'Ex: Sofá de tecido higienizado', edicao ? img.alt_texto || '' : undefined);

    const gC = criarEl('div', 'form_grupo');
    gC.appendChild(criarEl('label', 'form_rotulo', 'Categoria'));
    const sc = criarEl('select', 'form_select'); sc.id = 'modal_cat_galeria';
    cache.categorias.forEach(c => {
      const o = criarEl('option', '', c.nome); o.value = c.id;
      if (edicao && c.id == img.categoria_id) o.selected = true;
      sc.appendChild(o);
    });
    gC.appendChild(sc); campos.appendChild(gC);
    addSwitch(campos, 'modal_destaque', 'Mostrar na página inicial (destaque)', edicao ? img.em_destaque : false);

  }, async () => {
    const alt = document.getElementById('modal_alt').value.trim();
    const catId = parseInt(document.getElementById('modal_cat_galeria').value);
    const dest = document.getElementById('modal_destaque').checked ? 1 : 0;
    if (!edicao && !_ficheiro) { mostrarToast('Seleccione uma imagem.', 'erro'); return; }
    let res;
    if (_ficheiro) {
      const fd = new FormData();
      fd.append('ficheiro', _ficheiro); fd.append('categoria_id', catId);
      fd.append('alt_texto', alt); fd.append('em_destaque', dest); fd.append('ativo', 1);
      res = await apiPost('api/galeria/upload.php', fd);
    } else {
      res = await apiPut('api/galeria/editar.php', { id: img.id, categoria_id: catId, alt_texto: alt, em_destaque: dest, ativo: img.ativo ? 1 : 0 });
    }
    mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
    if (res.sucesso) { fecharModal(); renderizarGaleria(); renderizarPainel(); }
  });
};


/* =============================================
   DEPOIMENTOS
   ============================================= */

const renderizarDepoimentos = async () => {
  mostrarCarregando('tbody_depoimentos', 6);
  try {
    const r = await apiGet('api/depoimentos/listar.php'); if (!r.sucesso) throw new Error();
    const tbody = document.getElementById('tbody_depoimentos'); tbody.innerHTML = '';
    if (!r.dados.length) { tbody.appendChild(tdVazio('Nenhum depoimento registado.', 6)); return; }
    r.dados.forEach(dep => {
      const tr = document.createElement('tr');
      const tdN = document.createElement('td');
      tdN.appendChild(criarEl('strong', '', dep.nome_cliente));
      tdN.appendChild(criarEl('p', 'texto_suave texto_xs', dep.localizacao));
      tr.appendChild(tdN);
      tr.appendChild(criarEl('td', 'texto_suave texto_sm', dep.localizacao));
      const tdAv = document.createElement('td');
      tdAv.appendChild(criarEl('span', 'estrelas', '★'.repeat(dep.avaliacao) + '☆'.repeat(5 - dep.avaliacao)));
      tr.appendChild(tdAv);
      const tdD = document.createElement('td');
      tdD.appendChild(criarBadge(dep.em_destaque ? 'Sim' : 'Não', dep.em_destaque ? 'badge_sucesso' : 'badge_neutro'));
      tr.appendChild(tdD);
      const tdAp = document.createElement('td');
      tdAp.appendChild(criarBadge(dep.aprovado ? 'Aprovado' : 'Pendente', dep.aprovado ? 'badge_sucesso' : 'badge_aviso'));
      tr.appendChild(tdAp);
      const tdA = document.createElement('td');
      const acs = criarEl('div', 'acoes_celula');
      acs.appendChild(criarBtnIcone(dep.aprovado ? 'fa-solid fa-eye-slash' : 'fa-solid fa-check',
        dep.aprovado ? '' : 'btn_icone_sucesso',
        async () => {
          const res = await apiPut('api/depoimentos/editar.php', { ...dep, aprovado: !dep.aprovado });
          mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
          if (res.sucesso) renderizarDepoimentos();
        }, dep.aprovado ? 'Ocultar' : 'Aprovar'));
      acs.appendChild(criarBtnIcone('fa-solid fa-pencil', '', () => abrirModalDepoimento(dep), 'Editar'));
      acs.appendChild(criarBtnIcone('fa-solid fa-trash', 'btn_icone_perigo', () => confirmarRemocao(
        'Remover Depoimento', `Remover depoimento de "${dep.nome_cliente}"?`,
        async () => {
          const res = await apiDelete('api/depoimentos/apagar.php', { id: dep.id });
          mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
          if (res.sucesso) { renderizarDepoimentos(); renderizarPainel(); }
        }), 'Remover'));
      tdA.appendChild(acs); tr.appendChild(tdA); tbody.appendChild(tr);
    });
  } catch { mostrarToast('Erro ao carregar depoimentos.', 'erro'); }
};

const abrirModalDepoimento = (dep = null) => {
  const edicao = dep !== null;
  abrirModal(edicao ? 'Editar Depoimento' : 'Novo Depoimento', () => {
    const campos = document.getElementById('modal_campos'); campos.innerHTML = '';
    addInput(campos, 'modal_dep_nome', 'Nome do cliente', 'text', 'Ex: João Ferreira', dep?.nome_cliente);
    addInput(campos, 'modal_dep_loc', 'Localização', 'text', 'Luanda', dep?.localizacao ?? 'Luanda');
    const gT = criarEl('div', 'form_grupo');
    gT.appendChild(criarEl('label', 'form_rotulo', 'Texto do depoimento'));
    const ta = criarEl('textarea', 'form_area'); ta.id = 'modal_dep_texto';
    ta.placeholder = 'O que o cliente disse...'; if (dep) ta.value = dep.texto;
    gT.appendChild(ta); campos.appendChild(gT);
    const gAv = criarEl('div', 'form_grupo');
    gAv.appendChild(criarEl('label', 'form_rotulo', 'Avaliação'));
    const sel = criarEl('select', 'form_select'); sel.id = 'modal_dep_aval';
    [5, 4, 3, 2, 1].forEach(n => {
      const o = criarEl('option', '', '★'.repeat(n) + ' — ' + n + (n === 1 ? ' estrela' : ' estrelas'));
      o.value = n; if (dep && dep.avaliacao == n) o.selected = true; sel.appendChild(o);
    });
    gAv.appendChild(sel); campos.appendChild(gAv);
    addSwitch(campos, 'modal_dep_dest', 'Mostrar na página inicial (destaque)', dep?.em_destaque ?? true);
    addSwitch(campos, 'modal_dep_aprov', 'Aprovado (visível no site)', dep?.aprovado ?? false);
  }, async () => {
    const nome = document.getElementById('modal_dep_nome').value.trim();
    const loc = document.getElementById('modal_dep_loc').value.trim();
    const texto = document.getElementById('modal_dep_texto').value.trim();
    const aval = parseInt(document.getElementById('modal_dep_aval').value);
    const dest = document.getElementById('modal_dep_dest').checked;
    const aprov = document.getElementById('modal_dep_aprov').checked;
    if (!nome || !texto) { mostrarToast('Preencha o nome e o texto.', 'erro'); return; }
    const corpo = { nome_cliente: nome, localizacao: loc, texto, avaliacao: aval, em_destaque: dest, aprovado: aprov };
    const res = edicao
      ? await apiPut('api/depoimentos/editar.php', { id: dep.id, ...corpo })
      : await apiPost('api/depoimentos/criar.php', corpo);
    mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
    if (res.sucesso) { fecharModal(); renderizarDepoimentos(); renderizarPainel(); }
  });
};


/* =============================================
   FAQ
   ============================================= */

const renderizarFaq = async () => {
  mostrarCarregando('tbody_faq', 4);
  try {
    const r = await apiGet('api/faq/listar.php'); if (!r.sucesso) throw new Error();
    const tbody = document.getElementById('tbody_faq'); tbody.innerHTML = '';
    if (!r.dados.length) { tbody.appendChild(tdVazio('Nenhuma pergunta registada.', 4)); return; }
    r.dados.forEach((item, idx) => {
      const tr = document.createElement('tr');
      tr.appendChild(criarEl('td', 'texto_suave', String(idx + 1)));
      tr.appendChild(criarEl('td', 'td_truncado', item.pergunta));
      const tdE = document.createElement('td');
      tdE.appendChild(criarBadge(item.ativo ? 'Activo' : 'Inactivo', item.ativo ? 'badge_sucesso' : 'badge_neutro'));
      tr.appendChild(tdE);
      const tdA = document.createElement('td');
      const acs = criarEl('div', 'acoes_celula');
      acs.appendChild(criarBtnIcone('fa-solid fa-pencil', '', () => abrirModalFaq(item), 'Editar'));
      acs.appendChild(criarBtnIcone('fa-solid fa-trash', 'btn_icone_perigo', () => confirmarRemocao(
        'Remover Pergunta', 'Tem a certeza que deseja remover esta pergunta?',
        async () => {
          const res = await apiDelete('api/faq/apagar.php', { id: item.id });
          mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
          if (res.sucesso) renderizarFaq();
        }), 'Remover'));
      tdA.appendChild(acs); tr.appendChild(tdA); tbody.appendChild(tr);
    });
  } catch { mostrarToast('Erro ao carregar FAQ.', 'erro'); }
};

const abrirModalFaq = (item = null) => {
  const edicao = item !== null;
  abrirModal(edicao ? 'Editar Pergunta' : 'Nova Pergunta', () => {
    const campos = document.getElementById('modal_campos'); campos.innerHTML = '';
    addInput(campos, 'modal_faq_perg', 'Pergunta', 'text', 'Ex: Precisam de trazer algum material?', edicao ? item.pergunta : undefined);
    const gR = criarEl('div', 'form_grupo');
    gR.appendChild(criarEl('label', 'form_rotulo', 'Resposta'));
    const ta = criarEl('textarea', 'form_area'); ta.id = 'modal_faq_resp';
    ta.placeholder = 'Escreva a resposta...'; if (edicao) ta.value = item.resposta;
    gR.appendChild(ta); campos.appendChild(gR);
    addSwitch(campos, 'modal_faq_ativo', 'Activa (visível no site)', edicao ? item.ativo : true);
  }, async () => {
    const perg = document.getElementById('modal_faq_perg').value.trim();
    const resp = document.getElementById('modal_faq_resp').value.trim();
    const ativ = document.getElementById('modal_faq_ativo').checked;
    if (!perg || !resp) { mostrarToast('Preencha a pergunta e a resposta.', 'erro'); return; }
    const corpo = { pergunta: perg, resposta: resp, ativo: ativ };
    const res = edicao
      ? await apiPut('api/faq/editar.php', { id: item.id, ...corpo })
      : await apiPost('api/faq/criar.php', corpo);
    mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
    if (res.sucesso) { fecharModal(); renderizarFaq(); }
  });
};


/* =============================================
   MENSAGENS
   ============================================= */

const renderizarMensagens = async () => {
  mostrarCarregando('tbody_mensagens', 7);
  try {
    const r = await apiGet('api/mensagens/listar.php'); if (!r.sucesso) throw new Error();
    const tbody = document.getElementById('tbody_mensagens'); tbody.innerHTML = '';
    actualizarBadgeMensagens(r.dados.filter(m => !m.lida).length);
    if (!r.dados.length) { tbody.appendChild(tdVazio('Nenhuma mensagem recebida.', 7)); return; }
    r.dados.forEach(msg => {
      const tr = document.createElement('tr');
      if (!msg.lida) tr.style.fontWeight = '600';
      tr.appendChild(criarEl('td', '', msg.nome));
      tr.appendChild(criarEl('td', 'texto_xs texto_suave', msg.email));
      tr.appendChild(criarEl('td', 'texto_sm', msg.telefone || '—'));
      tr.appendChild(criarEl('td', 'texto_sm td_truncado td_estreito', msg.servico || '—'));
      tr.appendChild(criarEl('td', 'texto_suave texto_sm', msg.criado_em));
      const tdE = document.createElement('td');
      tdE.appendChild(criarBadge(
        msg.respondida ? 'Respondida' : (msg.lida ? 'Lida' : 'Nova'),
        msg.respondida ? 'badge_sucesso' : (msg.lida ? 'badge_neutro' : 'badge_aviso')));
      tr.appendChild(tdE);
      const tdA = document.createElement('td');
      const acs = criarEl('div', 'acoes_celula');
      acs.appendChild(criarBtnIcone('fa-solid fa-eye', 'btn_icone_sucesso', async () => {
        if (!msg.lida) { await apiPut('api/mensagens/atualizar.php', { id: msg.id, lida: true, respondida: msg.respondida }); msg.lida = true; }
        verMensagem(msg); renderizarMensagens();
      }, 'Ver mensagem'));
      if (!msg.respondida) {
        acs.appendChild(criarBtnIcone('fa-solid fa-check', 'btn_icone_sucesso', async () => {
          const res = await apiPut('api/mensagens/atualizar.php', { id: msg.id, lida: true, respondida: true });
          mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
          if (res.sucesso) renderizarMensagens();
        }, 'Marcar respondida'));
      }
      acs.appendChild(criarBtnIcone('fa-solid fa-trash', 'btn_icone_perigo', () => confirmarRemocao(
        'Remover Mensagem', `Remover mensagem de "${msg.nome}"?`,
        async () => {
          const res = await apiDelete('api/mensagens/apagar.php', { id: msg.id });
          mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
          if (res.sucesso) { renderizarMensagens(); renderizarPainel(); }
        }), 'Remover'));
      tdA.appendChild(acs); tr.appendChild(tdA); tbody.appendChild(tr);
    });
  } catch { mostrarToast('Erro ao carregar mensagens.', 'erro'); }
};

const verMensagem = (msg) => {
  abrirModal('Mensagem de ' + msg.nome, () => {
    const campos = document.getElementById('modal_campos'); campos.innerHTML = '';
    [['Nome', msg.nome], ['Email', msg.email], ['Telefone', msg.telefone || '—'],
    ['Serviço', msg.servico || '—'], ['Data', msg.criado_em]].forEach(([r, v]) => {
      const g = criarEl('div', 'form_grupo');
      g.appendChild(criarEl('label', 'form_rotulo', r));
      const i = criarEl('input', 'form_campo'); i.value = v; i.readOnly = true;
      g.appendChild(i); campos.appendChild(g);
    });
    const gM = criarEl('div', 'form_grupo');
    gM.appendChild(criarEl('label', 'form_rotulo', 'Mensagem'));
    const ta = criarEl('textarea', 'form_area'); ta.value = msg.mensagem; ta.readOnly = true;
    gM.appendChild(ta); campos.appendChild(gM);
    if (msg.telefone) {
      const num = msg.telefone.replace(/\D/g, '');
      const btn = criarEl('a', 'btn btn_primario');
      btn.href = `https://wa.me/${num}?text=Olá%20${encodeURIComponent(msg.nome)}%2C%20em%20resposta%20à%20sua%20mensagem...`;
      btn.target = '_blank'; btn.rel = 'noopener noreferrer';
      btn.appendChild(criarEl('i', 'fa-brands fa-whatsapp'));
      btn.appendChild(document.createTextNode(' Responder pelo WhatsApp'));
      campos.appendChild(btn);
    }
  }, null, true);
};


/* =============================================
   CONFIGURAÇÕES
   ============================================= */

const renderizarConfiguracoes = async () => {
  // Apenas super-admins
  if (_nivelAdmin < 2) {
    mostrarToast('Apenas super-administradores podem aceder às configurações.', 'erro');
    navegarPara('painel');
    return;
  }
  try {
    const r = await apiGet('api/configuracoes/listar.php'); if (!r.sucesso) throw new Error();
    const c = r.dados;
    const s = (id, v) => { const el = document.getElementById(id); if (el && v != null) el.value = v; };
    const sc = (id, v) => { const el = document.getElementById(id); if (el) el.checked = v === '1' || v === true; };
    s('cfg_nome', c.empresa_nome);
    s('cfg_localizacao', c.empresa_localizacao);
    s('cfg_telefone', c.empresa_telefone);
    s('cfg_email', c.empresa_email);
    s('cfg_whatsapp', c.empresa_whatsapp);
    s('cfg_facebook', c.empresa_facebook);
    s('cfg_clientes', c.cfg_clientes);
    s('cfg_servicos_realizados', c.cfg_servicos_realizados);
    s('cfg_avaliacao', c.cfg_avaliacao);
    s('cfg_hero_etiqueta', c.hero_etiqueta);
    s('cfg_hero_titulo', c.hero_titulo);
    s('cfg_hero_descricao', c.hero_descricao);
    s('cfg_seo_titulo', c.seo_titulo_homepage);
    s('cfg_seo_descricao', c.seo_descricao_homepage);
    s('cfg_email_notificacao', c.email_notificacao_contacto);
    sc('cfg_notificacao_ativa', c.notificacao_ativa);
  } catch { mostrarToast('Erro ao carregar configurações.', 'erro'); }
};

const guardarConfig = async () => {
  const g = id => { const el = document.getElementById(id); return el ? el.value : ''; };
  const gc = id => { const el = document.getElementById(id); return el && el.checked ? '1' : '0'; };
  try {
    const res = await apiPost('api/configuracoes/guardar.php', {
      empresa_nome: g('cfg_nome'), empresa_localizacao: g('cfg_localizacao'),
      empresa_telefone: g('cfg_telefone'), empresa_email: g('cfg_email'),
      empresa_whatsapp: g('cfg_whatsapp'), empresa_facebook: g('cfg_facebook'),
      cfg_clientes: g('cfg_clientes'), cfg_servicos_realizados: g('cfg_servicos_realizados'),
      cfg_avaliacao: g('cfg_avaliacao'), hero_etiqueta: g('cfg_hero_etiqueta'),
      hero_titulo: g('cfg_hero_titulo'), hero_descricao: g('cfg_hero_descricao'),
      seo_titulo_homepage: g('cfg_seo_titulo'), seo_descricao_homepage: g('cfg_seo_descricao'),
      email_notificacao_contacto: g('cfg_email_notificacao'),
      notificacao_ativa: gc('cfg_notificacao_ativa'),
    });
    mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
  } catch { mostrarToast('Erro ao guardar configurações.', 'erro'); }
};

const resetarConfig = () => {
  confirmarRemocao('Repor configurações', 'Os campos serão recarregados da base de dados.',
    () => { renderizarConfiguracoes(); mostrarToast('Campos repostos.', 'aviso'); });
};

/* =============================================
   ADMINISTRADORES
   ============================================= */

// Nível do admin actual (preenchido ao verificar sessão)
let _nivelAdmin = 1;

const renderizarAdministradores = async () => {
  const aviso = document.getElementById('aviso_apenas_superadmin');
  const tabela = document.getElementById('tabela_admins_contentor');
  const btnNovo = document.getElementById('btn_novo_admin');

  // Verificar nível — editores vêem aviso, não vêem tabela
  if (_nivelAdmin < 2) {
    if (aviso) aviso.style.display = 'block';
    if (tabela) tabela.style.display = 'none';
    if (btnNovo) btnNovo.style.display = 'none';
    return;
  }

  if (aviso) aviso.style.display = 'none';
  if (tabela) tabela.style.display = 'block';
  if (btnNovo) btnNovo.style.display = 'inline-flex';

  mostrarCarregando('tbody_administradores', 6);

  try {
    const r = await apiGet('api/administradores/listar.php');
    if (!r.sucesso) throw new Error(r.mensagem);

    const tbody = document.getElementById('tbody_administradores');
    tbody.innerHTML = '';

    r.dados.forEach(adm => {
      const tr = document.createElement('tr');

      const tdN = document.createElement('td');
      tdN.appendChild(criarEl('strong', '', adm.nome));
      tr.appendChild(tdN);

      tr.appendChild(criarEl('td', 'texto_sm texto_suave', adm.email));

      const tdNv = document.createElement('td');
      tdNv.appendChild(criarBadge(
        adm.nivel === 2 ? 'Super-Admin' : 'Editor',
        adm.nivel === 2 ? 'badge_destaque' : 'badge_primario'
      ));
      tr.appendChild(tdNv);

      tr.appendChild(criarEl('td', 'texto_sm texto_suave', adm.ultimo_login || 'Nunca'));

      const tdE = document.createElement('td');
      tdE.appendChild(criarBadge(adm.ativo ? 'Activo' : 'Inactivo', adm.ativo ? 'badge_sucesso' : 'badge_neutro'));
      tr.appendChild(tdE);

      const tdA = document.createElement('td');
      const acs = criarEl('div', 'acoes_celula');
      acs.appendChild(criarBtnIcone('fa-solid fa-pencil', '', () => abrirModalAdmin(adm), 'Editar'));

      // Não mostrar botão de apagar na própria conta
      const sessao = document.getElementById('sidebar_admin_email');
      if (!sessao || sessao.textContent !== adm.email) {
        acs.appendChild(criarBtnIcone('fa-solid fa-trash', 'btn_icone_perigo', () => confirmarRemocao(
          'Remover Administrador',
          `Tem a certeza que deseja remover "${adm.nome}"?`,
          async () => {
            const res = await apiDelete('api/administradores/apagar.php', { id: adm.id });
            mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
            if (res.sucesso) renderizarAdministradores();
          }
        ), 'Remover'));
      }

      tdA.appendChild(acs); tr.appendChild(tdA);
      tbody.appendChild(tr);
    });

  } catch (e) {
    mostrarToast('Erro ao carregar administradores.', 'erro');
  }
};

const abrirModalAdmin = (adm = null) => {
  const edicao = adm !== null;
  const ehPropia = edicao && document.getElementById('sidebar_admin_email')?.textContent === adm?.email;

  abrirModal(edicao ? 'Editar Administrador' : 'Novo Administrador', () => {
    const campos = document.getElementById('modal_campos'); campos.innerHTML = '';

    addInput(campos, 'modal_adm_nome', 'Nome completo', 'text', 'Ex: João Silva', adm?.nome);
    addInput(campos, 'modal_adm_email', 'Email', 'email', 'admin@jfnitida.pt', adm?.email);
    addInput(campos, 'modal_adm_pass', edicao ? 'Nova password (deixe vazio para não alterar)' : 'Password', 'password', 'Mín. 8 caracteres, 1 maiúscula, 1 número', undefined);

    // Requisitos da password
    const req = criarEl('p', 'texto_xs texto_suave', 'Requisitos: mínimo 8 caracteres, pelo menos 1 letra maiúscula e 1 número.');
    req.style.marginTop = '4px';
    campos.appendChild(req);

    // Nível — só super-admins podem definir e não podem rebaixar a própria conta
    if (_nivelAdmin >= 2 && !ehPropia) {
      const gNv = criarEl('div', 'form_grupo');
      gNv.appendChild(criarEl('label', 'form_rotulo', 'Nível de acesso'));
      const sel = criarEl('select', 'form_select'); sel.id = 'modal_adm_nivel';
      [['1', 'Editor — acesso limitado'], ['2', 'Super-Admin — acesso total']].forEach(([v, t]) => {
        const o = criarEl('option', '', t); o.value = v;
        if (adm && adm.nivel == v) o.selected = true;
        sel.appendChild(o);
      });
      gNv.appendChild(sel); campos.appendChild(gNv);
    }

    // Activo — só super-admins e não na própria conta
    if (_nivelAdmin >= 2 && !ehPropia) {
      addSwitch(campos, 'modal_adm_ativo', 'Conta activa', adm?.ativo ?? true);
    }

    // Descrição dos níveis
    const desc = criarEl('div', 'form_grupo');
    desc.innerHTML = `
      <div style="background:var(--cor_fundo_secundario);border-radius:var(--raio_md);padding:12px 14px;font-size:0.8125rem">
        <p style="font-weight:700;margin-bottom:6px;color:var(--cor_texto)">Níveis de acesso:</p>
        <p style="color:var(--cor_texto_suave);margin-bottom:4px">
          <strong>Editor:</strong> pode gerir serviços, galeria, depoimentos, FAQ e mensagens. Não pode gerir administradores nem configurações.
        </p>
        <p style="color:var(--cor_texto_suave)">
          <strong>Super-Admin:</strong> acesso total ao painel, incluindo criação de novos administradores e configurações do site.
        </p>
      </div>`;
    campos.appendChild(desc);

  }, async () => {
    const nome = document.getElementById('modal_adm_nome')?.value.trim() || '';
    const email = document.getElementById('modal_adm_email')?.value.trim() || '';
    const pass = document.getElementById('modal_adm_pass')?.value || '';
    const nivel = document.getElementById('modal_adm_nivel')?.value || (adm?.nivel ?? 1);
    const ativo = document.getElementById('modal_adm_ativo')?.checked ?? true;

    if (!nome || !email) { mostrarToast('Preencha o nome e o email.', 'erro'); return; }
    if (!edicao && !pass) { mostrarToast('A password é obrigatória para novos administradores.', 'erro'); return; }

    const corpo = { nome, email, nivel: parseInt(nivel), ativo, ...(pass ? { password: pass } : {}) };
    const res = edicao
      ? await apiPut('api/administradores/editar.php', { id: adm.id, ...corpo })
      : await apiPost('api/administradores/criar.php', corpo);

    mostrarToast(res.mensagem, res.sucesso ? 'sucesso' : 'erro');
    if (res.sucesso) { fecharModal(); renderizarAdministradores(); }
  });
};


/* =============================================
   MODAIS
   ============================================= */

const abrirModal = (titulo, construirCampos, aoGuardar, somenteVer = false) => {
  document.getElementById('modal_titulo').textContent = titulo;
  if (construirCampos) construirCampos();
  const btn = document.querySelector('#modal_overlay .btn_primario');
  if (btn) btn.style.display = (aoGuardar === null || somenteVer) ? 'none' : '';
  window._modalGuardar = aoGuardar || (() => fecharModal());
  document.getElementById('modal_overlay').classList.add('ativo');
};
const fecharModal = () => document.getElementById('modal_overlay').classList.remove('ativo');

const confirmarRemocao = (titulo, descricao, aoConfirmar) => {
  document.getElementById('confirmar_titulo').textContent = titulo;
  document.getElementById('confirmar_desc').textContent = descricao;
  window._confirmarAcao = () => { aoConfirmar(); fecharConfirmar(); };
  document.getElementById('confirmar_overlay').classList.add('ativo');
};
const fecharConfirmar = () => document.getElementById('confirmar_overlay').classList.remove('ativo');

document.addEventListener('keydown', e => {
  if (e.key !== 'Escape') return;
  fecharModal(); fecharConfirmar();
});


/* =============================================
   AUTENTICAÇÃO
   ============================================= */

const verificarSessao = async () => {
  try {
    const resp = await fetch('api/auth/verificar.php', { credentials: 'same-origin' });
    const json = await resp.json();
    if (!json.sucesso) { window.location.href = 'login.php'; return; }
    const admin = json.dados;

    _nivelAdmin = parseInt(admin.nivel, 10) || 1;

    const elN = document.getElementById('sidebar_admin_nome');
    const elE = document.getElementById('sidebar_admin_email');
    const elL = document.getElementById('sidebar_avatar_letra');
    if (elN) elN.textContent = admin.nome;
    if (elE) elE.textContent = admin.email;
    if (elL) elL.textContent = admin.nome.charAt(0).toUpperCase();
    document.getElementById('painel_carregando').style.display = 'none';
    document.getElementById('painel_app').classList.remove('oculto');
    // Pré-carregar categorias no cache
    try {
      const r = await apiGet('api/servicos/listar.php');
      if (r.sucesso) cache.categorias = r.dados.map(c => ({ id: c.id, nome: c.nome, slug: c.slug, icone: c.icone }));
    } catch { /* não é crítico */ }
    navegarPara('painel');
  } catch { window.location.href = 'login.php'; }
};

const configurarLogout = () => {
  const btn = document.getElementById('btn_logout'); if (!btn) return;
  btn.addEventListener('click', () => {
    confirmarRemocao('Terminar sessão', 'Tem a certeza que deseja sair?', async () => {
      try { await fetch('api/auth/logout.php', { method: 'POST', credentials: 'same-origin' }); }
      finally { window.location.href = 'login.php'; }
    });
  });
};


/* =============================================
   INICIALIZAÇÃO
   ============================================= */

document.addEventListener('DOMContentLoaded', () => {
  configurarLogout();
  verificarSessao();
});
