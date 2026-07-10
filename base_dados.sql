-- =============================================
--  JF NÍTIDA — Estrutura da Base de Dados
--  Versão: 1.0
--  Motor: MySQL 8.0+ / MariaDB 10.5+
--  Codificação: UTF-8 (utf8mb4)
-- =============================================

-- Criar e selecionar a base de dados
CREATE DATABASE IF NOT EXISTS jf_nitida
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE jf_nitida;

-- =============================================
--  TABELA: administradores
--  Utilizadores com acesso ao painel admin
-- =============================================
CREATE TABLE administradores (
  id            INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  nome          VARCHAR(100)    NOT NULL,
  email         VARCHAR(150)    NOT NULL UNIQUE,
  password_hash VARCHAR(255)    NOT NULL,               -- bcrypt / password_hash() do PHP
  nivel         TINYINT(1)      NOT NULL DEFAULT 1,     -- 1 = editor, 2 = super-admin
  ativo         TINYINT(1)      NOT NULL DEFAULT 1,
  ultimo_login  DATETIME            NULL DEFAULT NULL,
  criado_em     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_email (email),
  INDEX idx_ativo (ativo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Utilizadores do painel administrativo';


-- =============================================
--  TABELA: categorias_servico
--  Categorias dos serviços (sofás, tapetes, etc.)
-- =============================================
CREATE TABLE categorias_servico (
  id            INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  nome          VARCHAR(100)    NOT NULL,
  slug          VARCHAR(100)    NOT NULL UNIQUE,        -- ex: sofas-tecido, tapetes, viaturas
  icone         VARCHAR(100)    NOT NULL DEFAULT 'fa-solid fa-couch',  -- classe Font Awesome
  descricao     TEXT                NULL,
  ordem         TINYINT UNSIGNED NOT NULL DEFAULT 0,   -- ordem de exibição na página
  ativo         TINYINT(1)      NOT NULL DEFAULT 1,
  criado_em     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_slug  (slug),
  INDEX idx_ativo (ativo),
  INDEX idx_ordem (ordem)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Categorias dos serviços oferecidos';


-- =============================================
--  TABELA: servicos
--  Serviços com os seus itens de preço
-- =============================================
CREATE TABLE servicos (
  id              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  categoria_id    INT UNSIGNED    NOT NULL,
  nome_item       VARCHAR(150)    NOT NULL,             -- ex: "3 Lugares Tradicional"
  preco           DECIMAL(10,2)   NOT NULL,             -- em Kwanzas (KZ)
  descricao       TEXT                NULL,             -- descrição opcional do item
  ordem           TINYINT UNSIGNED NOT NULL DEFAULT 0,
  ativo           TINYINT(1)      NOT NULL DEFAULT 1,
  criado_em       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_servico_categoria
    FOREIGN KEY (categoria_id) REFERENCES categorias_servico (id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX idx_categoria (categoria_id),
  INDEX idx_ativo     (ativo),
  INDEX idx_ordem     (ordem)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Itens de preço de cada serviço';


-- =============================================
--  TABELA: galeria
--  Imagens dos trabalhos realizados
-- =============================================
CREATE TABLE galeria (
  id              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  categoria_id    INT UNSIGNED    NOT NULL,
  nome_ficheiro   VARCHAR(255)    NOT NULL,             -- nome do ficheiro no servidor
  caminho         VARCHAR(500)    NOT NULL,             -- caminho relativo: uploads/galeria/nome.jpg
  alt_texto       VARCHAR(255)    NOT NULL DEFAULT '',  -- texto alternativo para acessibilidade/SEO
  legenda         VARCHAR(255)        NULL,             -- legenda visível (opcional)
  em_destaque     TINYINT(1)      NOT NULL DEFAULT 0,  -- 1 = aparece na homepage
  ordem           SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  ativo           TINYINT(1)      NOT NULL DEFAULT 1,
  criado_em       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_galeria_categoria
    FOREIGN KEY (categoria_id) REFERENCES categorias_servico (id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX idx_categoria  (categoria_id),
  INDEX idx_destaque   (em_destaque),
  INDEX idx_ativo      (ativo),
  INDEX idx_ordem      (ordem)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Fotografias dos trabalhos realizados';


-- =============================================
--  TABELA: depoimentos
--  Testemunhos / avaliações de clientes
-- =============================================
CREATE TABLE depoimentos (
  id              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  nome_cliente    VARCHAR(100)    NOT NULL,
  localizacao     VARCHAR(100)        NULL DEFAULT 'Luanda',
  texto           TEXT            NOT NULL,
  avaliacao       TINYINT(1)      NOT NULL DEFAULT 5    -- escala 1 a 5 estrelas
                  CHECK (avaliacao BETWEEN 1 AND 5),
  aprovado        TINYINT(1)      NOT NULL DEFAULT 0,  -- 1 = visível no site
  em_destaque     TINYINT(1)      NOT NULL DEFAULT 0,  -- aparece na homepage
  ordem           TINYINT UNSIGNED NOT NULL DEFAULT 0,
  criado_em       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_aprovado  (aprovado),
  INDEX idx_destaque  (em_destaque),
  INDEX idx_ordem     (ordem)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Depoimentos e avaliações de clientes';


-- =============================================
--  TABELA: perguntas_frequentes (FAQ)
--  Perguntas e respostas exibidas na homepage
-- =============================================
CREATE TABLE perguntas_frequentes (
  id            INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  pergunta      VARCHAR(300)    NOT NULL,
  resposta      TEXT            NOT NULL,
  ordem         TINYINT UNSIGNED NOT NULL DEFAULT 0,
  ativo         TINYINT(1)      NOT NULL DEFAULT 1,
  criado_em     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_ativo (ativo),
  INDEX idx_ordem (ordem)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Perguntas Frequentes exibidas na homepage';


-- =============================================
--  TABELA: mensagens_contacto
--  Mensagens recebidas pelo formulário de contacto
-- =============================================
CREATE TABLE mensagens_contacto (
  id              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  nome            VARCHAR(100)    NOT NULL,
  email           VARCHAR(150)    NOT NULL,
  telefone        VARCHAR(30)         NULL,
  servico         VARCHAR(100)        NULL,             -- serviço selecionado no dropdown
  mensagem        TEXT            NOT NULL,
  lida            TINYINT(1)      NOT NULL DEFAULT 0,  -- 0 = nova, 1 = lida
  respondida      TINYINT(1)      NOT NULL DEFAULT 0,
  notas_internas  TEXT                NULL,             -- notas do admin sobre a mensagem
  ip_origem       VARCHAR(45)         NULL,             -- IPv4 ou IPv6 do remetente
  criado_em       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_lida       (lida),
  INDEX idx_respondida (respondida),
  INDEX idx_criado_em  (criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Mensagens recebidas pelo formulário de contacto';


-- =============================================
--  TABELA: configuracoes
--  Configurações gerais do site (chave → valor)
-- =============================================
CREATE TABLE configuracoes (
  chave         VARCHAR(100)    NOT NULL,
  valor         TEXT                NULL,
  descricao     VARCHAR(255)        NULL,               -- descrição legível para o admin
  grupo         VARCHAR(50)     NOT NULL DEFAULT 'geral',
  atualizado_em DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (chave),
  INDEX idx_grupo (grupo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Configurações globais do site geridas pelo painel admin';


-- =============================================
--  TABELA: logs_admin
--  Registo de ações feitas no painel admin
-- =============================================
CREATE TABLE logs_admin (
  id              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  admin_id        INT UNSIGNED        NULL,             -- NULL se o admin foi entretanto apagado
  admin_nome      VARCHAR(100)    NOT NULL,             -- cópia do nome no momento da ação
  acao            VARCHAR(100)    NOT NULL,             -- ex: 'criou_servico', 'apagou_imagem'
  tabela_afetada  VARCHAR(100)        NULL,
  registo_id      INT UNSIGNED        NULL,             -- ID do registo afetado
  detalhe         TEXT                NULL,             -- JSON com detalhes adicionais
  ip              VARCHAR(45)         NULL,
  criado_em       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_admin_id (admin_id),
  INDEX idx_acao     (acao),
  INDEX idx_criado   (criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Registo auditável de todas as ações no painel admin';


-- =============================================
--  DADOS INICIAIS — ADMINISTRADOR
--  Password: Admin@123 (alterar após o primeiro login)
--  Hash gerado com PHP: password_hash('Admin@123', PASSWORD_BCRYPT)
-- =============================================
INSERT INTO administradores (nome, email, password_hash, nivel) VALUES
('Administrador', 'admin@jfnitida.pt', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2);


-- =============================================
--  DADOS INICIAIS — CATEGORIAS DE SERVIÇO
-- =============================================
INSERT INTO categorias_servico (nome, slug, icone, descricao, ordem) VALUES
('Sofás em Tecido',       'sofas-tecido',       'fa-solid fa-couch',       'Limpeza profunda e higienização de sofás de tecido.',                       1),
('Sofás em Napa',         'sofas-napa',         'fa-solid fa-couch',       'Limpeza especializada e tratamento para sofás em napa.',                    2),
('Colchões',              'colchoes',           'fa-solid fa-bed',         'Tratamento antiácaro e eliminação de manchas.',                             3),
('Tapetes & Carpetes',    'tapetes-carpetes',   'fa-solid fa-layer-group', 'Limpeza profunda de fibras com equipamento profissional.',                  4),
('Cortinas & Cortinados', 'cortinas',           'fa-solid fa-wind',        'Higienização de cortinados com cuidado e eficácia.',                        5),
('Viaturas',              'viaturas',           'fa-solid fa-car',         'Higienização completa do interior automóvel.',                              6),
('Cadeiras & Poltronas',  'cadeiras-poltronas', 'fa-solid fa-chair',       'Revitalização de assentos individuais.',                                    7),
('Impermeabilização',     'impermeabilizacao',  'fa-solid fa-droplet-slash','Proteção duradoura dos tecidos contra manchas e humidade.',                8);


-- =============================================
--  DADOS INICIAIS — PREÇOS DOS SERVIÇOS
-- =============================================

-- Sofás em Tecido
INSERT INTO servicos (categoria_id, nome_item, preco, ordem) VALUES
(1, 'Mono-Sofá',             10000.00, 1),
(1, '2 Lugares Tradicional', 14000.00, 2),
(1, '3 Lugares Tradicional', 18000.00, 3),
(1, '4 Lugares',             20000.00, 4),
(1, '3 Lugares em L',        21000.00, 5),
(1, '4 Lugares em L',        24000.00, 6),
(1, 'Até 5 Lugares',         30000.00, 7),
(1, '+5 Lugares',            35000.00, 8);

-- Sofás em Napa
INSERT INTO servicos (categoria_id, nome_item, preco, ordem) VALUES
(2, 'Mono-Sofá',             8000.00,  1),
(2, '2 Lugares Tradicional', 12000.00, 2),
(2, '3 Lugares Tradicional', 15000.00, 3),
(2, '4 Lugares',             18000.00, 4),
(2, '3 Lugares em L',        18000.00, 5),
(2, '4 Lugares em L',        21000.00, 6),
(2, 'Até 5 Lugares',         27000.00, 7),
(2, '+5 Lugares',            32000.00, 8);

-- Colchões
INSERT INTO servicos (categoria_id, nome_item, preco, ordem) VALUES
(3, 'Berço',          5000.00,  1),
(3, 'Solteiro',       10000.00, 2),
(3, 'Solteiro Maior', 12000.00, 3),
(3, 'Casal Normal',   14000.00, 4),
(3, 'Casal King',     16000.00, 5);

-- Tapetes & Carpetes
INSERT INTO servicos (categoria_id, nome_item, preco, ordem) VALUES
(4, 'Pequeno (até 2 m²)',       12000.00, 1),
(4, 'Médio (até 4 m²)',         15000.00, 2),
(4, 'Grande (até 6 m²)',        20000.00, 3),
(4, 'Extra-Grande (até 10 m²)', 30000.00, 4);

-- Cortinas & Cortinados
INSERT INTO servicos (categoria_id, nome_item, preco, ordem) VALUES
(5, 'Pequeno',      14000.00, 1),
(5, 'Médio',        18000.00, 2),
(5, 'Grande',       22000.00, 3),
(5, 'Extra Grande', 26000.00, 4);

-- Viaturas
INSERT INTO servicos (categoria_id, nome_item, preco, ordem) VALUES
(6, 'Turismo Pequeno',  16000.00, 1),
(6, 'Turismo Médio',    18000.00, 2),
(6, 'SUV de 5 Lugares', 25000.00, 3),
(6, 'SUV de 7 Lugares', 30000.00, 4);

-- Cadeiras & Poltronas
INSERT INTO servicos (categoria_id, nome_item, preco, ordem) VALUES
(7, 'Cadeira de Tecido', 3000.00, 1),
(7, 'Cadeira de Napa',   2500.00, 2),
(7, 'Pufs de Tecido',    2000.00, 3),
(7, 'Pufs de Napa',      1500.00, 4),
(7, 'Assentos',          1500.00, 5);

-- Impermeabilização (sem preço fixo — preço = 0 indica "sob consulta")
INSERT INTO servicos (categoria_id, nome_item, preco, descricao, ordem) VALUES
(8, 'Sob Consulta', 0.00, 'O preço varia conforme o tipo e dimensão do tecido. Contacte-nos para orçamento.', 1);


-- =============================================
--  DADOS INICIAIS — DEPOIMENTOS
-- =============================================
INSERT INTO depoimentos (nome_cliente, localizacao, texto, avaliacao, aprovado, em_destaque, ordem) VALUES
('Cliente Satisfeito',  'Luanda', 'Fiz a higienização do carro e fiquei impressionado. Parecia um carro acabado de comprar.',                   5, 1, 1, 1),
('Cliente Fiel',        'Luanda', 'Equipa pontual, simpática e o resultado superou todas as expectativas. Já agendei novamente!',               5, 1, 1, 2),
('Cliente Recorrente',  'Luanda', 'O sofá estava irreconhecível de limpo. Serviço de primeira qualidade, recomendo a todos!',                  5, 1, 1, 3);


-- =============================================
--  DADOS INICIAIS — FAQ
-- =============================================
INSERT INTO perguntas_frequentes (pergunta, resposta, ordem) VALUES
('Precisam de trazer algum material?',    'Não! A JF NÍTIDA fornece todos os materiais e equipamentos necessários para o serviço.',                                                                                   1),
('Quanto tempo demora o serviço?',        'Depende do tipo e tamanho do serviço. Um sofá de 3 lugares demora cerca de 1 a 2 horas. Informamos sempre o tempo estimado no agendamento.',                              2),
('O serviço é feito na minha casa?',      'Sim! Deslocamo-nos até à sua casa ou local de serviço. Não precisa de sair nem de transportar nada.',                                                                     3),
('Como funciona o agendamento?',          'É muito simples: contacte-nos pelo WhatsApp, escolhemos a data e hora, confirmamos e realizamos o serviço.',                                                               4);


-- =============================================
--  DADOS INICIAIS — CONFIGURAÇÕES DO SITE
-- =============================================
INSERT INTO configuracoes (chave, valor, descricao, grupo) VALUES
-- Informações da empresa
('empresa_nome',            'JF NÍTIDA',                        'Nome da empresa',                          'empresa'),
('empresa_telefone',        '+244 956 430 789',                  'Telefone principal',                       'empresa'),
('empresa_email',           'jfnitida@gmail.com',               'Email de contacto',                        'empresa'),
('empresa_whatsapp',        '244956430789',                     'Número WhatsApp (sem + e sem espaços)',    'empresa'),
('empresa_localizacao',     'Luanda, Golf 2',                   'Localização / morada',                     'empresa'),
('empresa_facebook',        'https://facebook.com/search/top?q=JF%20N%C3%ADtida', 'Link do Facebook',      'empresa'),
-- SEO / meta tags
('seo_titulo_homepage',     'JF NÍTIDA — Higienização Profissional de Estofados, Veículos e Mais', 'Título da página inicial', 'seo'),
('seo_descricao_homepage',  'JF NÍTIDA oferece serviços profissionais de higienização de sofás, colchões, carpetes, veículos e impermeabilização.', 'Meta descrição da homepage', 'seo'),
-- Textos da homepage
('hero_etiqueta',           'SOFÁS IMPECÁVEIS',                 'Etiqueta pequena acima do título do herói',    'homepage'),
('hero_titulo_linha1',      'Higienização que',                 'Primeira linha do título do herói',            'homepage'),
('hero_titulo_linha2',      'transforma',                       'Palavra em destaque no título do herói',       'homepage'),
('hero_descricao',          'Serviços profissionais de limpeza para estofados, veículos e muito mais.', 'Parágrafo do herói', 'homepage'),
-- Emails de notificação
('email_notificacao_contacto', 'jfnitida@gmail.com',            'Email que recebe notificações de novas mensagens', 'notificacoes'),
('notificacao_ativa',          '1',                             '1 = enviar email ao receber nova mensagem no formulário', 'notificacoes');


-- =============================================
--  VIEW: mensagens_nao_lidas
--  Útil para o painel admin mostrar o contador
-- =============================================
CREATE OR REPLACE VIEW mensagens_nao_lidas AS
SELECT
  COUNT(*) AS total
FROM mensagens_contacto
WHERE lida = 0;


-- =============================================
--  VIEW: galeria_publica
--  Imagens ativas com nome da categoria
-- =============================================
CREATE OR REPLACE VIEW galeria_publica AS
SELECT
  g.id,
  g.nome_ficheiro,
  g.caminho,
  g.alt_texto,
  g.legenda,
  g.em_destaque,
  g.ordem,
  c.nome      AS categoria_nome,
  c.slug      AS categoria_slug
FROM galeria g
INNER JOIN categorias_servico c ON c.id = g.categoria_id
WHERE g.ativo = 1
  AND c.ativo = 1
ORDER BY g.ordem ASC, g.id ASC;


-- =============================================
--  VIEW: servicos_publicos
--  Preços ativos organizados por categoria
-- =============================================
CREATE OR REPLACE VIEW servicos_publicos AS
SELECT
  s.id,
  s.nome_item,
  s.preco,
  s.descricao,
  s.ordem           AS item_ordem,
  c.id              AS categoria_id,
  c.nome            AS categoria_nome,
  c.slug            AS categoria_slug,
  c.icone           AS categoria_icone,
  c.descricao       AS categoria_descricao,
  c.ordem           AS categoria_ordem
FROM servicos s
INNER JOIN categorias_servico c ON c.id = s.categoria_id
WHERE s.ativo = 1
  AND c.ativo = 1
ORDER BY c.ordem ASC, s.ordem ASC;


-- =============================================
--  VIEW: depoimentos_publicos
--  Depoimentos aprovados para o site
-- =============================================
CREATE OR REPLACE VIEW depoimentos_publicos AS
SELECT
  id,
  nome_cliente,
  localizacao,
  texto,
  avaliacao,
  em_destaque,
  ordem
FROM depoimentos
WHERE aprovado = 1
ORDER BY em_destaque DESC, ordem ASC;


-- =============================================
--  PROCEDURE: registar_log
--  Chamada pelo PHP para registar ações admin
-- =============================================
DELIMITER $$
CREATE PROCEDURE registar_log(
  IN p_admin_id     INT UNSIGNED,
  IN p_admin_nome   VARCHAR(100),
  IN p_acao         VARCHAR(100),
  IN p_tabela       VARCHAR(100),
  IN p_registo_id   INT UNSIGNED,
  IN p_detalhe      TEXT,
  IN p_ip           VARCHAR(45)
)
BEGIN
  INSERT INTO logs_admin
    (admin_id, admin_nome, acao, tabela_afetada, registo_id, detalhe, ip)
  VALUES
    (p_admin_id, p_admin_nome, p_acao, p_tabela, p_registo_id, p_detalhe, p_ip);
END$$
DELIMITER ;
