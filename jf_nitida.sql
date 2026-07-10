-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 14-Maio-2026 às 08:29
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `jf_nitida`
--

DELIMITER $$
--
-- Procedimentos
--
DROP PROCEDURE IF EXISTS `registar_log`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `registar_log` (IN `p_admin_id` INT UNSIGNED, IN `p_admin_nome` VARCHAR(100), IN `p_acao` VARCHAR(100), IN `p_tabela` VARCHAR(100), IN `p_registo_id` INT UNSIGNED, IN `p_detalhe` TEXT, IN `p_ip` VARCHAR(45))   BEGIN
  INSERT INTO logs_admin
    (admin_id, admin_nome, acao, tabela_afetada, registo_id, detalhe, ip)
  VALUES
    (p_admin_id, p_admin_nome, p_acao, p_tabela, p_registo_id, p_detalhe, p_ip);
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estrutura da tabela `administradores`
--

DROP TABLE IF EXISTS `administradores`;
CREATE TABLE `administradores` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nivel` tinyint(1) NOT NULL DEFAULT 1,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `ultimo_login` datetime DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Utilizadores do painel administrativo';

--
-- Extraindo dados da tabela `administradores`
--

INSERT INTO `administradores` (`id`, `nome`, `email`, `password_hash`, `nivel`, `ativo`, `ultimo_login`, `criado_em`, `atualizado_em`) VALUES(1, 'Administrador', 'jfnitida@gmail.com', '$2y$12$skDTtvsPs/u8SUEeW.v1cO33QRipREVjJw9IsjNB0FYBkOiW6xtAi', 2, 1, '2026-05-14 07:15:08', '2026-05-09 05:45:11', '2026-05-14 07:15:08');
INSERT INTO `administradores` (`id`, `nome`, `email`, `password_hash`, `nivel`, `ativo`, `ultimo_login`, `criado_em`, `atualizado_em`) VALUES(2, 'Editor', 'zassalamario@gmail.com', '$2y$10$/br0bj7JBn/G8Jc2NyAeP.hyfUU5kH1bzLBa9vt6UOk3CKETlkD9C', 1, 1, '2026-05-14 07:14:50', '2026-05-14 07:13:45', '2026-05-14 07:17:29');

-- --------------------------------------------------------

--
-- Estrutura da tabela `categorias_servico`
--

DROP TABLE IF EXISTS `categorias_servico`;
CREATE TABLE `categorias_servico` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `icone` varchar(100) NOT NULL DEFAULT 'fa-solid fa-couch',
  `descricao` text DEFAULT NULL,
  `ordem` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Categorias dos serviços oferecidos';

--
-- Extraindo dados da tabela `categorias_servico`
--

INSERT INTO `categorias_servico` (`id`, `nome`, `slug`, `icone`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(1, 'Sofás em Tecido', 'sofas-tecido', 'fa-solid fa-couch', 'Limpeza profunda e higienização de sofás de tecido.', 1, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `categorias_servico` (`id`, `nome`, `slug`, `icone`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(2, 'Sofás em Napa', 'sofas-napa', 'fa-solid fa-couch', 'Limpeza especializada e tratamento para sofás em napa.', 2, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `categorias_servico` (`id`, `nome`, `slug`, `icone`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(3, 'Cochões', 'colchoes', 'fa-solid fa-bed', 'Tratamento antiácaro e eliminação de manchas.', 3, 1, '2026-05-09 05:45:11', '2026-05-11 08:59:55');
INSERT INTO `categorias_servico` (`id`, `nome`, `slug`, `icone`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(4, 'Tapetes & Carpetes', 'tapetes-carpetes', 'fa-solid fa-layer-group', 'Limpeza profunda de fibras com equipamento profissional.', 4, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `categorias_servico` (`id`, `nome`, `slug`, `icone`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(5, 'Cortinas & Cortinados', 'cortinas', 'fa-solid fa-wind', 'Higienização de cortinados com cuidado e eficácia.', 5, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `categorias_servico` (`id`, `nome`, `slug`, `icone`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(6, 'Viaturas', 'viaturas', 'fa-solid fa-car', 'Higienização completa do interior automóvel.', 6, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `categorias_servico` (`id`, `nome`, `slug`, `icone`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(7, 'Cadeiras & Poltronas', 'cadeiras-poltronas', 'fa-solid fa-chair', 'Revitalização de assentos individuais.', 7, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `categorias_servico` (`id`, `nome`, `slug`, `icone`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(8, 'Impermeabilização', 'impermeabilizacao', 'fa-solid fa-droplet-slash', 'Proteção duradoura dos tecidos contra manchas e humidade.', 8, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');

-- --------------------------------------------------------

--
-- Estrutura da tabela `configuracoes`
--

DROP TABLE IF EXISTS `configuracoes`;
CREATE TABLE `configuracoes` (
  `chave` varchar(100) NOT NULL,
  `valor` text DEFAULT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `grupo` varchar(50) NOT NULL DEFAULT 'geral',
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Configurações globais do site geridas pelo painel admin';

--
-- Extraindo dados da tabela `configuracoes`
--

INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('email_notificacao_contacto', 'jfnitida@gmail.com', 'Email que recebe notificações de novas mensagens', 'notificacoes', '2026-05-09 05:45:11');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('empresa_email', 'jfnitida@gmail.com', 'Email de contacto', 'empresa', '2026-05-09 05:45:11');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('empresa_facebook', 'https://facebook.com/search/top?q=JF%20N%C3%ADtida', 'Link do Facebook', 'empresa', '2026-05-09 05:45:11');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('empresa_localizacao', 'Luanda, Golf 2', 'Localização / morada', 'empresa', '2026-05-09 05:45:11');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('empresa_nome', 'JF NÍTIDA', 'Nome da empresa', 'empresa', '2026-05-09 05:45:11');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('empresa_telefone', '+244 956 430 789', 'Telefone principal', 'empresa', '2026-05-09 05:45:11');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('empresa_whatsapp', '244956430789', 'Número WhatsApp (sem + e sem espaços)', 'empresa', '2026-05-09 05:45:11');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('hero_descricao', 'Serviços profissionais de limpeza para estofados, veículos e muito mais.', 'Parágrafo do herói', 'homepage', '2026-05-09 05:45:11');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('hero_etiqueta', 'LIMPEZA IMPECÁVEL', 'Etiqueta pequena acima do título do herói', 'homepage', '2026-05-12 07:02:13');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('hero_titulo_linha1', 'Higienização que', 'Primeira linha do título do herói', 'homepage', '2026-05-09 05:45:11');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('hero_titulo_linha2', 'transforma', 'Palavra em destaque no título do herói', 'homepage', '2026-05-09 05:45:11');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('notificacao_ativa', '1', '1 = enviar email ao receber nova mensagem no formulário', 'notificacoes', '2026-05-09 05:45:11');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('seo_descricao_homepage', 'JF NÍTIDA oferece serviços profissionais de higienização de sofás, colchões, carpetes, veículos e impermeabilização.', 'Meta descrição da homepage', 'seo', '2026-05-09 05:45:11');
INSERT INTO `configuracoes` (`chave`, `valor`, `descricao`, `grupo`, `atualizado_em`) VALUES('seo_titulo_homepage', 'JF NÍTIDA — Higienização Profissional de Estofados, Veículos e Mais', 'Título da página inicial', 'seo', '2026-05-09 05:45:11');

-- --------------------------------------------------------

--
-- Estrutura da tabela `depoimentos`
--

DROP TABLE IF EXISTS `depoimentos`;
CREATE TABLE `depoimentos` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome_cliente` varchar(100) NOT NULL,
  `localizacao` varchar(100) DEFAULT 'Luanda',
  `texto` text NOT NULL,
  `avaliacao` tinyint(1) NOT NULL DEFAULT 5 CHECK (`avaliacao` between 1 and 5),
  `aprovado` tinyint(1) NOT NULL DEFAULT 0,
  `em_destaque` tinyint(1) NOT NULL DEFAULT 0,
  `ordem` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Depoimentos e avaliações de clientes';

--
-- Extraindo dados da tabela `depoimentos`
--

INSERT INTO `depoimentos` (`id`, `nome_cliente`, `localizacao`, `texto`, `avaliacao`, `aprovado`, `em_destaque`, `ordem`, `criado_em`, `atualizado_em`) VALUES(1, 'Cliente Satisfeito', 'Luanda', 'Fiz a higienização do carro e fiquei impressionado. Parecia um carro acabado de comprar.', 5, 1, 1, 1, '2026-05-09 05:45:11', '2026-05-14 07:01:54');
INSERT INTO `depoimentos` (`id`, `nome_cliente`, `localizacao`, `texto`, `avaliacao`, `aprovado`, `em_destaque`, `ordem`, `criado_em`, `atualizado_em`) VALUES(2, 'Cliente Fiel', 'Luanda', 'Equipa pontual, simpática e o resultado superou todas as expectativas. Já agendei novamente!', 5, 1, 1, 2, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `depoimentos` (`id`, `nome_cliente`, `localizacao`, `texto`, `avaliacao`, `aprovado`, `em_destaque`, `ordem`, `criado_em`, `atualizado_em`) VALUES(3, 'Cliente Recorrente', 'Luanda', 'O sofá estava irreconhecível de limpo. Serviço de primeira qualidade, recomendo a todos!', 5, 1, 1, 3, '2026-05-09 05:45:11', '2026-05-09 05:45:11');

-- --------------------------------------------------------

--
-- Estrutura stand-in para vista `depoimentos_publicos`
-- (Veja abaixo para a view atual)
--
DROP VIEW IF EXISTS `depoimentos_publicos`;
CREATE TABLE `depoimentos_publicos` (
`id` int(10) unsigned
,`nome_cliente` varchar(100)
,`localizacao` varchar(100)
,`texto` text
,`avaliacao` tinyint(1)
,`em_destaque` tinyint(1)
,`ordem` tinyint(3) unsigned
);

-- --------------------------------------------------------

--
-- Estrutura da tabela `galeria`
--

DROP TABLE IF EXISTS `galeria`;
CREATE TABLE `galeria` (
  `id` int(10) UNSIGNED NOT NULL,
  `categoria_id` int(10) UNSIGNED NOT NULL,
  `nome_ficheiro` varchar(255) NOT NULL,
  `caminho` varchar(500) NOT NULL,
  `alt_texto` varchar(255) NOT NULL DEFAULT '',
  `legenda` varchar(255) DEFAULT NULL,
  `em_destaque` tinyint(1) NOT NULL DEFAULT 0,
  `ordem` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Fotografias dos trabalhos realizados';

--
-- Extraindo dados da tabela `galeria`
--

INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(3, 1, 'fc9a9d18-e8d1-4e08-898a-a440a7efe7eb-CgxG2kzV.jpg', 'assets/fc9a9d18-e8d1-4e08-898a-a440a7efe7eb-CgxG2kzV.jpg', 'Sofá de tecido higienizado', NULL, 1, 1, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(4, 1, 'dd98558d-9bd1-41db-8bed-6284d4b92992-CcbsyE30.jpg', 'assets/dd98558d-9bd1-41db-8bed-6284d4b92992-CcbsyE30.jpg', 'Sofá higienizado', NULL, 1, 2, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(5, 1, '73af4c31-2fa5-4712-acbd-428119320456-DPxeGze1.jpg', 'assets/73af4c31-2fa5-4712-acbd-428119320456-DPxeGze1.jpg', 'Resultado de higienização de sofá', NULL, 1, 3, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(6, 1, '48ad7273-151b-4e66-be32-ea8df88e309b-kuFaXiqe.jpg', 'assets/48ad7273-151b-4e66-be32-ea8df88e309b-kuFaXiqe.jpg', 'Sofá higienizado', NULL, 1, 4, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(7, 1, 'ce4243de-1917-4efc-9910-9fb89d89b45b-CXFQecCR.jpg', 'assets/ce4243de-1917-4efc-9910-9fb89d89b45b-CXFQecCR.jpg', 'Resultado de higienização', NULL, 1, 5, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(8, 1, '36c83522-163e-47a7-a4dd-b2844a69e2f1-BHnTDl6N.jpg', 'assets/36c83522-163e-47a7-a4dd-b2844a69e2f1-BHnTDl6N.jpg', 'Sofá higienizado', NULL, 0, 6, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(9, 1, '3b23d843-c2a4-4b99-9964-d988b927e8ac-DTlXTykF.jpg', 'assets/3b23d843-c2a4-4b99-9964-d988b927e8ac-DTlXTykF.jpg', 'Sofá higienizado', NULL, 0, 7, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(10, 1, '426da7ef-70e7-42e3-927e-131319d259a6-CVHE6nz1.jpg', 'assets/426da7ef-70e7-42e3-927e-131319d259a6-CVHE6nz1.jpg', 'Limpeza de sofá', NULL, 0, 8, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(11, 1, '476f32a2-145c-45c6-b287-d3d0da8311cc-CtmLY2jn.jpg', 'assets/476f32a2-145c-45c6-b287-d3d0da8311cc-CtmLY2jn.jpg', 'Sofá limpo', NULL, 0, 9, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(12, 1, '649fcb6c-9299-4da7-9ead-73ff655b9a51-CZJI5B_J.jpg', 'assets/649fcb6c-9299-4da7-9ead-73ff655b9a51-CZJI5B_J.jpg', 'Resultado de limpeza de sofá', NULL, 0, 10, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(13, 1, '69ca06d4-9016-4a1b-8f7f-176da746dd57-CQfaHHds.jpg', 'assets/69ca06d4-9016-4a1b-8f7f-176da746dd57-CQfaHHds.jpg', 'Sofá limpo e fresco', NULL, 0, 11, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(14, 1, '6bcc5121-b424-41f9-919c-efd2cf22991d-B7EKx8sA.jpg', 'assets/6bcc5121-b424-41f9-919c-efd2cf22991d-B7EKx8sA.jpg', 'Sofá higienizado', NULL, 0, 12, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(15, 1, '933826c7-ebbd-49a1-9cdb-d54e94beedaa-C1razNqb.jpg', 'assets/933826c7-ebbd-49a1-9cdb-d54e94beedaa-C1razNqb.jpg', 'Sofá de 3 lugares limpo', NULL, 0, 13, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(16, 1, '9a212c4d-680f-4775-b879-6e2a0b2168d5-BlBpgmXR.jpg', 'assets/9a212c4d-680f-4775-b879-6e2a0b2168d5-BlBpgmXR.jpg', 'Sofá higienizado', NULL, 0, 14, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(17, 1, 'bcb07454-a573-4843-9f8c-b48ce9a7f747-BYZTlUdh.jpg', 'assets/bcb07454-a573-4843-9f8c-b48ce9a7f747-BYZTlUdh.jpg', 'Sofá higienizado', NULL, 0, 15, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(18, 1, 'c2309f06-d001-4d4c-8c8b-22e82bcd62d6-hkUVYzc9.jpg', 'assets/c2309f06-d001-4d4c-8c8b-22e82bcd62d6-hkUVYzc9.jpg', 'Sofá de 2 lugares higienizado', NULL, 0, 16, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(19, 1, 'd15fb832-62da-4904-a121-8a31a27d4abd-DLg9nTlz.jpg', 'assets/d15fb832-62da-4904-a121-8a31a27d4abd-DLg9nTlz.jpg', 'Sofá grande em L higienizado', NULL, 0, 17, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(20, 1, 'df8ae31b-a45d-4ea2-9568-9048994056ea-Dr6Yt1DA.jpg', 'assets/df8ae31b-a45d-4ea2-9568-9048994056ea-Dr6Yt1DA.jpg', 'Sofá higienizado', NULL, 0, 18, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(21, 1, 'eb7844e0-ddaf-4f5b-b5ef-2f00961fde08-DnB3eoRz.jpg', 'assets/eb7844e0-ddaf-4f5b-b5ef-2f00961fde08-DnB3eoRz.jpg', 'Sofá higienizado', NULL, 0, 19, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(22, 1, 'f7a8c29e-ba64-4117-8f2e-293cbcadfdfd-GSJ-hrTR.jpg', 'assets/f7a8c29e-ba64-4117-8f2e-293cbcadfdfd-GSJ-hrTR.jpg', 'Sofá em tecido limpo', NULL, 0, 20, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(23, 2, 'c9189014-2d8c-4e96-979f-8ab7dfeb979a-6sXJtKlS.jpg', 'assets/c9189014-2d8c-4e96-979f-8ab7dfeb979a-6sXJtKlS.jpg', 'Sofá em napa higienizado', NULL, 1, 1, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(24, 2, 'c2ff594d-33b1-4e43-a560-0fc25863f39d-Db41TxBy.jpg', 'assets/c2ff594d-33b1-4e43-a560-0fc25863f39d-Db41TxBy.jpg', 'Sofá em napa higienizado', NULL, 0, 2, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(25, 2, 'ad43c64c-ff00-4c46-93f1-7eec54fa27cd-BXy6QvLK.jpg', 'assets/ad43c64c-ff00-4c46-93f1-7eec54fa27cd-BXy6QvLK.jpg', 'Poltrona limpa', NULL, 0, 3, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(26, 2, '4e98cdef-5f94-45ba-9c8c-a26ca5f14f29-DxD3btyG.jpg', 'assets/4e98cdef-5f94-45ba-9c8c-a26ca5f14f29-DxD3btyG.jpg', 'Sofá em tecido tratado', NULL, 0, 4, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(27, 4, 'af99e346-f4f0-48e6-89ea-e85b309d55da-CHwYdstr.jpg', 'assets/af99e346-f4f0-48e6-89ea-e85b309d55da-CHwYdstr.jpg', 'Carpete limpa', NULL, 1, 1, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(28, 4, '6ba8d3c4-b958-4513-9f0d-380a5865312b-D0BL9BEV.jpg', 'assets/6ba8d3c4-b958-4513-9f0d-380a5865312b-D0BL9BEV.jpg', 'Limpeza de carpete', NULL, 1, 2, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(29, 4, '1538d88c-3f57-4ae5-8d1c-42462da9316b-BlJlOAju.jpg', 'assets/1538d88c-3f57-4ae5-8d1c-42462da9316b-BlJlOAju.jpg', 'Carpete limpa', NULL, 0, 3, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(30, 4, '755e7ea5-e03b-40b7-9e3e-72150d139a13-DilBGX-l.jpg', 'assets/755e7ea5-e03b-40b7-9e3e-72150d139a13-DilBGX-l.jpg', 'Tapete higienizado', NULL, 0, 4, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(31, 4, 'b676cdce-91b9-401d-adc9-d6414dd84ae1-DyyVMcdn.jpg', 'assets/b676cdce-91b9-401d-adc9-d6414dd84ae1-DyyVMcdn.jpg', 'Tapete limpo', NULL, 0, 5, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(32, 4, 'b89b46cd-3896-462d-89de-1eeb8f6f0374-CF4JfZ9n.jpg', 'assets/b89b46cd-3896-462d-89de-1eeb8f6f0374-CF4JfZ9n.jpg', 'Carpete higienizada', NULL, 0, 6, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(33, 4, 'b9ba933a-36f9-4389-aa51-2b67633a67b1-BHZQx6Il.jpg', 'assets/b9ba933a-36f9-4389-aa51-2b67633a67b1-BHZQx6Il.jpg', 'Tapete grande limpo', NULL, 0, 7, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(34, 4, 'd10fc036-048b-4dfe-8fc6-d773a1e8f49c-DkZ21fW6.jpg', 'assets/d10fc036-048b-4dfe-8fc6-d773a1e8f49c-DkZ21fW6.jpg', 'Limpeza profunda de carpete', NULL, 0, 8, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(35, 4, 'd569d195-f83f-4009-bf8d-597ba99ab3e8-BMj7ixqS.jpg', 'assets/d569d195-f83f-4009-bf8d-597ba99ab3e8-BMj7ixqS.jpg', 'Tapete higienizado', NULL, 0, 9, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(36, 5, '042d24ad-d9be-470c-965c-16970b2bee6b-PwHsiS2n.jpg', 'assets/042d24ad-d9be-470c-965c-16970b2bee6b-PwHsiS2n.jpg', 'Cortina higienizada', NULL, 1, 1, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(37, 5, '2fa28514-be37-4d64-b78c-02e3ce452147-CIy1Qc2A.jpg', 'assets/2fa28514-be37-4d64-b78c-02e3ce452147-CIy1Qc2A.jpg', 'Cortinado limpo', NULL, 0, 2, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(38, 5, '36d4f300-d593-4567-8cce-0cab20471955-DBQZJKSV.jpg', 'assets/36d4f300-d593-4567-8cce-0cab20471955-DBQZJKSV.jpg', 'Higienização de cortinas', NULL, 0, 3, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(39, 5, '494a161f-fa5d-4a74-9f04-03f43eab8336-C8Y7RNt5.jpg', 'assets/494a161f-fa5d-4a74-9f04-03f43eab8336-C8Y7RNt5.jpg', 'Cortinas tratadas', NULL, 0, 4, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(40, 5, '8e926ad9-998e-438f-a581-9c5c09221928-DBpnryxt.jpg', 'assets/8e926ad9-998e-438f-a581-9c5c09221928-DBpnryxt.jpg', 'Cortina higienizada', NULL, 0, 5, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(41, 5, '9afb77a1-f345-4142-9d7d-0a30488e152d-BbKaK9_a.jpg', 'assets/9afb77a1-f345-4142-9d7d-0a30488e152d-BbKaK9_a.jpg', 'Cortinado limpo', NULL, 0, 6, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(42, 5, 'a69cf151-ae36-44eb-a23f-f755b5beb4a0-BUbP4JJp.jpg', 'assets/a69cf151-ae36-44eb-a23f-f755b5beb4a0-BUbP4JJp.jpg', 'Cortinas higienizadas', NULL, 0, 7, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(43, 5, 'ad80b70a-ba6a-43ed-a662-154360ed0c8f-ugywKM2l.jpg', 'assets/ad80b70a-ba6a-43ed-a662-154360ed0c8f-ugywKM2l.jpg', 'Cortina tratada', NULL, 0, 8, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(44, 5, 'b5c32822-c689-489f-a051-3c65d819a1de-DMorcxXm.jpg', 'assets/b5c32822-c689-489f-a051-3c65d819a1de-DMorcxXm.jpg', 'Cortinado higienizado', NULL, 0, 9, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(45, 6, '8de21756-5147-4df9-9ec2-2e2c80eefc41-CooQ5SmV.jpg', 'assets/8de21756-5147-4df9-9ec2-2e2c80eefc41-CooQ5SmV.jpg', 'Interior automóvel higienizado', NULL, 1, 1, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(46, 7, '139e3789-349f-4f02-b5b9-891937e328f7-Ct7BX-6q.jpg', 'assets/139e3789-349f-4f02-b5b9-891937e328f7-Ct7BX-6q.jpg', 'Cadeira higienizada', NULL, 1, 1, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(47, 7, '1e312968-d9b0-4414-a058-b27837fe08f9-CqHnkRpA.jpg', 'assets/1e312968-d9b0-4414-a058-b27837fe08f9-CqHnkRpA.jpg', 'Cadeira limpa', NULL, 0, 2, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(48, 7, '29e2926c-494e-4759-afa0-5e6c47d21203-BoahG5gP.jpg', 'assets/29e2926c-494e-4759-afa0-5e6c47d21203-BoahG5gP.jpg', 'Conjunto de cadeiras higienizadas', NULL, 0, 3, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(49, 7, '2ebabc9c-dd02-45f1-b8a7-e01ca063bf02-4Pvd7CUz.jpg', 'assets/2ebabc9c-dd02-45f1-b8a7-e01ca063bf02-4Pvd7CUz.jpg', 'Cadeira restaurada', NULL, 0, 4, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(50, 7, '352927e2-0b8e-4aab-a868-1470dd2202b8-_mruR9Ze.jpg', 'assets/352927e2-0b8e-4aab-a868-1470dd2202b8-_mruR9Ze.jpg', 'Cadeira higienizada', NULL, 0, 5, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(51, 7, '4691af54-3093-4c80-b3b6-f34d13d73d80-DlJvmB3R.jpg', 'assets/4691af54-3093-4c80-b3b6-f34d13d73d80-DlJvmB3R.jpg', 'Poltrona limpa', NULL, 0, 6, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(52, 7, '4c02e728-adda-4045-bd46-f12df4895807-BkkWX99w.jpg', 'assets/4c02e728-adda-4045-bd46-f12df4895807-BkkWX99w.jpg', 'Cadeira de escritório higienizada', NULL, 0, 7, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(53, 7, '4ddfeee8-b2d2-4806-99eb-e3674a61b0bf-DNQM10i3.jpg', 'assets/4ddfeee8-b2d2-4806-99eb-e3674a61b0bf-DNQM10i3.jpg', 'Cadeira higienizada', NULL, 0, 8, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(54, 7, '53415f18-10f2-44d7-b9cb-6343b3f2ee3a-M6LF7Uh6.jpg', 'assets/53415f18-10f2-44d7-b9cb-6343b3f2ee3a-M6LF7Uh6.jpg', 'Cadeiras de jantar higienizadas', NULL, 0, 9, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(55, 7, '59667a1b-9fc5-4da5-9117-05733160304c-B8YSqj9v.jpg', 'assets/59667a1b-9fc5-4da5-9117-05733160304c-B8YSqj9v.jpg', 'Cadeira higienizada', NULL, 0, 10, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(56, 7, '5f713c21-2217-4eda-9dfe-09e365f11fcd-C_Rf8Yvl.jpg', 'assets/5f713c21-2217-4eda-9dfe-09e365f11fcd-C_Rf8Yvl.jpg', 'Cadeira limpa', NULL, 0, 11, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(57, 7, '6219c4f1-9903-47b9-aaeb-cc8810752f0d-DazjI2qO.jpg', 'assets/6219c4f1-9903-47b9-aaeb-cc8810752f0d-DazjI2qO.jpg', 'Cadeira higienizada', NULL, 0, 12, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(58, 7, '6435d58b-73db-46d2-ad30-03239c04b7b2-CZ3kiwqQ.jpg', 'assets/6435d58b-73db-46d2-ad30-03239c04b7b2-CZ3kiwqQ.jpg', 'Poltrona restaurada', NULL, 0, 13, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(59, 7, '699ea71f-7903-42cc-b7db-33711522f688-cSeJirG9.jpg', 'assets/699ea71f-7903-42cc-b7db-33711522f688-cSeJirG9.jpg', 'Cadeira higienizada', NULL, 0, 14, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(60, 7, '7680dc9d-77d9-4887-8655-5fd5781ab44f-B5VF4c30.jpg', 'assets/7680dc9d-77d9-4887-8655-5fd5781ab44f-B5VF4c30.jpg', 'Cadeiras limpas', NULL, 0, 15, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(61, 7, '77fcd117-fb79-43c6-9c97-83e75d58d989-DtOfXxW2.jpg', 'assets/77fcd117-fb79-43c6-9c97-83e75d58d989-DtOfXxW2.jpg', 'Cadeira higienizada', NULL, 0, 16, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(62, 7, '7c4e6f9a-2a85-46db-9311-6dcee24af435-C9Tc1Gx0.jpg', 'assets/7c4e6f9a-2a85-46db-9311-6dcee24af435-C9Tc1Gx0.jpg', 'Poltrona higienizada', NULL, 0, 17, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(63, 7, '7ddd2b3a-020b-4574-853a-bd79935eb4b9-DuJSQ4CE.jpg', 'assets/7ddd2b3a-020b-4574-853a-bd79935eb4b9-DuJSQ4CE.jpg', 'Cadeira de tecido higienizada', NULL, 0, 18, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(64, 7, '875befd4-c7fc-4949-a54a-717f734dfd73-NRE_LG2u.jpg', 'assets/875befd4-c7fc-4949-a54a-717f734dfd73-NRE_LG2u.jpg', 'Cadeira higienizada', NULL, 0, 19, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(65, 7, 'a0325385-5e52-4176-a1a4-a2b327f71fb1-JGNgtJPy.jpg', 'assets/a0325385-5e52-4176-a1a4-a2b327f71fb1-JGNgtJPy.jpg', 'Poltrona limpa', NULL, 0, 20, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(66, 7, 'a28eced9-7bea-4c9e-ab01-aed4b67471b3-Fyzzvr-N.jpg', 'assets/a28eced9-7bea-4c9e-ab01-aed4b67471b3-Fyzzvr-N.jpg', 'Cadeira higienizada', NULL, 0, 21, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(67, 7, 'a5ed54b8-366c-4148-8f21-9d22f9f77b34-DO2oGgun.jpg', 'assets/a5ed54b8-366c-4148-8f21-9d22f9f77b34-DO2oGgun.jpg', 'Cadeira de sala higienizada', NULL, 0, 22, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(68, 7, 'aa0579b1-ac6f-4356-b3db-1371a4548d9e-VsviwK5z.jpg', 'assets/aa0579b1-ac6f-4356-b3db-1371a4548d9e-VsviwK5z.jpg', 'Cadeira higienizada', NULL, 0, 23, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(69, 7, 'ab8b8318-389a-453a-8915-13979be8b6cc-DVZ3y5kN.jpg', 'assets/ab8b8318-389a-453a-8915-13979be8b6cc-DVZ3y5kN.jpg', 'Cadeira restaurada', NULL, 0, 24, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(70, 7, 'bd955121-8472-45ea-a25d-b2ef26e21b0a-BbxmsFZX.jpg', 'assets/bd955121-8472-45ea-a25d-b2ef26e21b0a-BbxmsFZX.jpg', 'Cadeira higienizada', NULL, 0, 25, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(71, 7, 'bf0cb32b-6a1c-4e50-92f8-77f5d3a5e5ba-CP_ZwJ5R.jpg', 'assets/bf0cb32b-6a1c-4e50-92f8-77f5d3a5e5ba-CP_ZwJ5R.jpg', 'Poltrona higienizada', NULL, 0, 26, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(72, 7, 'bfae46d8-deeb-4a03-abb3-81c385ff8b71-D8iD_ugm.jpg', 'assets/bfae46d8-deeb-4a03-abb3-81c385ff8b71-D8iD_ugm.jpg', 'Cadeira higienizada', NULL, 0, 27, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(73, 7, 'c3bf9f21-4359-4b69-bf57-2c13ddf4b317-CZJkX7le.jpg', 'assets/c3bf9f21-4359-4b69-bf57-2c13ddf4b317-CZJkX7le.jpg', 'Cadeira de jantar higienizada', NULL, 0, 28, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(74, 7, 'c6d8029f-9019-458f-96af-ca8784ca7107-BJ3Lhzmy.jpg', 'assets/c6d8029f-9019-458f-96af-ca8784ca7107-BJ3Lhzmy.jpg', 'Cadeira higienizada', NULL, 0, 29, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(75, 7, 'da3a9fd0-987e-464d-9762-9fddd6af77da-CQToB80U.jpg', 'assets/da3a9fd0-987e-464d-9762-9fddd6af77da-CQToB80U.jpg', 'Cadeira limpa', NULL, 0, 30, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(76, 7, 'db2a0cee-4dff-4abe-a075-5686cfc703ca-aWgu3-Ts.jpg', 'assets/db2a0cee-4dff-4abe-a075-5686cfc703ca-aWgu3-Ts.jpg', 'Cadeira higienizada', NULL, 0, 31, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(77, 7, 'de1ae452-6ab9-45e1-acf6-aea242202e6c-DAlSxgcp.jpg', 'assets/de1ae452-6ab9-45e1-acf6-aea242202e6c-DAlSxgcp.jpg', 'Poltrona restaurada', NULL, 0, 32, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(78, 7, 'e02645fa-5623-403a-a7cb-818a050f3e22-nmx3Qvpm.jpg', 'assets/e02645fa-5623-403a-a7cb-818a050f3e22-nmx3Qvpm.jpg', 'Cadeira higienizada', NULL, 0, 33, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(79, 7, 'e1c75587-62be-44ea-ac3c-a653cbc7a009-c7-pBxVn.jpg', 'assets/e1c75587-62be-44ea-ac3c-a653cbc7a009-c7-pBxVn.jpg', 'Cadeira higienizada', NULL, 0, 34, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(80, 7, 'e5853aa3-b20d-4352-9c5f-5d67a992953b-DnghbMQK.jpg', 'assets/e5853aa3-b20d-4352-9c5f-5d67a992953b-DnghbMQK.jpg', 'Cadeira limpa', NULL, 0, 35, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(81, 7, 'ea373b35-e2d8-497b-9de0-38aaa7aac52c-DTmRlSX0.jpg', 'assets/ea373b35-e2d8-497b-9de0-38aaa7aac52c-DTmRlSX0.jpg', 'Cadeira higienizada', NULL, 0, 36, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');
INSERT INTO `galeria` (`id`, `categoria_id`, `nome_ficheiro`, `caminho`, `alt_texto`, `legenda`, `em_destaque`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(82, 3, 'deeac9ec-06ed-4c0e-9751-9bb45d6dc074-3JR-q713.jpg', 'assets/deeac9ec-06ed-4c0e-9751-9bb45d6dc074-3JR-q713.jpg', 'Colchão higienizado', NULL, 1, 1, 1, '2026-05-11 23:37:50', '2026-05-11 23:37:50');

-- --------------------------------------------------------

--
-- Estrutura stand-in para vista `galeria_publica`
-- (Veja abaixo para a view atual)
--
DROP VIEW IF EXISTS `galeria_publica`;
CREATE TABLE `galeria_publica` (
`id` int(10) unsigned
,`nome_ficheiro` varchar(255)
,`caminho` varchar(500)
,`alt_texto` varchar(255)
,`legenda` varchar(255)
,`em_destaque` tinyint(1)
,`ordem` smallint(5) unsigned
,`categoria_nome` varchar(100)
,`categoria_slug` varchar(100)
);

-- --------------------------------------------------------

--
-- Estrutura da tabela `logs_admin`
--

DROP TABLE IF EXISTS `logs_admin`;
CREATE TABLE `logs_admin` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `admin_nome` varchar(100) NOT NULL,
  `acao` varchar(100) NOT NULL,
  `tabela_afetada` varchar(100) DEFAULT NULL,
  `registo_id` int(10) UNSIGNED DEFAULT NULL,
  `detalhe` text DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registo auditável de todas as ações no painel admin';

--
-- Extraindo dados da tabela `logs_admin`
--

INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(1, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-09 14:36:48');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(2, 1, 'Administrador', 'logout', 'administradores', 1, NULL, '::1', '2026-05-09 14:37:08');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(3, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-09 14:37:14');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(4, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-10 00:51:56');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(5, 1, 'Administrador', 'logout', 'administradores', 1, NULL, '::1', '2026-05-10 00:52:36');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(6, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-10 01:04:27');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(7, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-11 08:43:12');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(8, 1, 'Administrador', 'editou_faq', 'perguntas_frequentes', 1, NULL, '::1', '2026-05-11 08:44:53');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(9, 1, 'Administrador', 'editou_faq', 'perguntas_frequentes', 1, NULL, '::1', '2026-05-11 08:45:12');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(10, 1, 'Administrador', 'editou_servico', 'servicos', 30, '{\"nome_item\":\"Turismo Pequeno\",\"preco\":16000}', '::1', '2026-05-11 09:00:23');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(11, 1, 'Administrador', 'editou_servico', 'servicos', 30, '{\"nome_item\":\"Turismo Pequeno\",\"preco\":16000}', '::1', '2026-05-11 09:00:46');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(12, 1, 'Administrador', 'upload_imagem', 'galeria', 1, '{\"ficheiro\":\"jfn_6a018ded044e21.71379733.jpg\",\"categoria_id\":1}', '::1', '2026-05-11 09:06:05');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(13, 1, 'Administrador', 'upload_imagem', 'galeria', 2, '{\"ficheiro\":\"jfn_6a01b9159e2461.42108008.jpg\",\"categoria_id\":2}', '::1', '2026-05-11 12:10:13');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(14, 1, 'Administrador', 'editou_faq', 'perguntas_frequentes', 1, NULL, '::1', '2026-05-11 23:29:18');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(15, 1, 'Administrador', 'editou_faq', 'perguntas_frequentes', 1, NULL, '::1', '2026-05-11 23:29:45');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(16, 1, 'Administrador', 'editou_servico', 'servicos', 1, '{\"nome_item\":\"Mono-Sofá\",\"preco\":11000}', '::1', '2026-05-11 23:50:13');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(17, 1, 'Administrador', 'editou_servico', 'servicos', 1, '{\"nome_item\":\"Mono-Sofá\",\"preco\":10000}', '::1', '2026-05-11 23:51:01');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(18, 1, 'Administrador', 'logout', 'administradores', 1, NULL, '::1', '2026-05-12 00:05:03');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(19, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-12 00:06:27');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(20, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-12 07:54:12');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(21, 1, 'Administrador', 'logout', 'administradores', 1, NULL, '::1', '2026-05-12 07:54:37');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(22, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-12 07:56:47');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(23, 1, 'Administrador', 'logout', 'administradores', 1, NULL, '::1', '2026-05-12 08:02:30');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(24, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-12 08:03:04');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(25, 1, 'Administrador', 'editou_faq', 'perguntas_frequentes', 1, NULL, '::1', '2026-05-13 01:09:44');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(26, 1, 'Administrador', 'editou_faq', 'perguntas_frequentes', 1, NULL, '::1', '2026-05-13 01:09:55');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(27, 1, 'Administrador', 'editou_faq', 'perguntas_frequentes', 1, NULL, '::1', '2026-05-13 01:10:21');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(28, 1, 'Administrador', 'logout', 'administradores', 1, NULL, '::1', '2026-05-13 01:10:50');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(29, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-13 15:59:45');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(30, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-14 00:43:53');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(31, 1, 'Administrador', 'logout', 'administradores', 1, NULL, '::1', '2026-05-14 06:58:01');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(32, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-14 06:58:05');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(33, 1, 'Administrador', 'logout', 'administradores', 1, NULL, '::1', '2026-05-14 06:58:12');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(34, 1, 'Administrador', 'login', 'administradores', 1, NULL, '127.0.0.1', '2026-05-14 06:59:40');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(35, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-14 07:02:59');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(36, 1, 'Administrador', 'editou_faq', 'perguntas_frequentes', 1, NULL, '::1', '2026-05-14 07:03:48');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(37, 1, 'Administrador', 'criou_admin', 'administradores', 2, '{\"email\":\"zassalamario@gmail.com\",\"nivel\":1}', '::1', '2026-05-14 07:13:45');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(38, 1, 'Administrador', 'editou_admin', 'administradores', 2, '{\"nome\":\"ZASSALA MARIO DOMINGOS BUNGA\"}', '::1', '2026-05-14 07:14:42');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(39, 1, 'Administrador', 'logout', 'administradores', 1, NULL, '::1', '2026-05-14 07:14:47');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(40, 2, 'ZASSALA MARIO DOMINGOS BUNGA', 'login', 'administradores', 2, NULL, '::1', '2026-05-14 07:14:50');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(41, 2, 'ZASSALA MARIO DOMINGOS BUNGA', 'logout', 'administradores', 2, NULL, '::1', '2026-05-14 07:15:04');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(42, 1, 'Administrador', 'login', 'administradores', 1, NULL, '::1', '2026-05-14 07:15:08');
INSERT INTO `logs_admin` (`id`, `admin_id`, `admin_nome`, `acao`, `tabela_afetada`, `registo_id`, `detalhe`, `ip`, `criado_em`) VALUES(43, 1, 'Administrador', 'editou_admin', 'administradores', 2, '{\"nome\":\"Editor\"}', '::1', '2026-05-14 07:17:29');

-- --------------------------------------------------------

--
-- Estrutura da tabela `mensagens_contacto`
--

DROP TABLE IF EXISTS `mensagens_contacto`;
CREATE TABLE `mensagens_contacto` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefone` varchar(30) DEFAULT NULL,
  `servico` varchar(100) DEFAULT NULL,
  `mensagem` text NOT NULL,
  `lida` tinyint(1) NOT NULL DEFAULT 0,
  `respondida` tinyint(1) NOT NULL DEFAULT 0,
  `notas_internas` text DEFAULT NULL,
  `ip_origem` varchar(45) DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Mensagens recebidas pelo formulário de contacto';

-- --------------------------------------------------------

--
-- Estrutura stand-in para vista `mensagens_nao_lidas`
-- (Veja abaixo para a view atual)
--
DROP VIEW IF EXISTS `mensagens_nao_lidas`;
CREATE TABLE `mensagens_nao_lidas` (
`total` bigint(21)
);

-- --------------------------------------------------------

--
-- Estrutura da tabela `perguntas_frequentes`
--

DROP TABLE IF EXISTS `perguntas_frequentes`;
CREATE TABLE `perguntas_frequentes` (
  `id` int(10) UNSIGNED NOT NULL,
  `pergunta` varchar(300) NOT NULL,
  `resposta` text NOT NULL,
  `ordem` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Perguntas Frequentes exibidas na homepage';

--
-- Extraindo dados da tabela `perguntas_frequentes`
--

INSERT INTO `perguntas_frequentes` (`id`, `pergunta`, `resposta`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(1, 'Precisam de trazer algum material?', 'Não! A JF NÍTIDA fornece todos os materiais e equipamentos necessários para o serviço.', 1, 1, '2026-05-09 05:45:11', '2026-05-14 07:03:48');
INSERT INTO `perguntas_frequentes` (`id`, `pergunta`, `resposta`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(2, 'Quanto tempo demora o serviço?', 'Depende do tipo e tamanho do serviço. Um sofá de 3 lugares demora cerca de 1 a 2 horas. Informamos sempre o tempo estimado no agendamento.', 2, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `perguntas_frequentes` (`id`, `pergunta`, `resposta`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(3, 'O serviço é feito na minha casa?', 'Sim! Deslocamo-nos até à sua casa ou local de serviço. Não precisa de sair nem de transportar nada.', 3, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `perguntas_frequentes` (`id`, `pergunta`, `resposta`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(4, 'Como funciona o agendamento?', 'É muito simples: contacte-nos pelo WhatsApp, escolhemos a data e hora, confirmamos e realizamos o serviço.', 4, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');

-- --------------------------------------------------------

--
-- Estrutura da tabela `servicos`
--

DROP TABLE IF EXISTS `servicos`;
CREATE TABLE `servicos` (
  `id` int(10) UNSIGNED NOT NULL,
  `categoria_id` int(10) UNSIGNED NOT NULL,
  `nome_item` varchar(150) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ordem` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Itens de preço de cada serviço';

--
-- Extraindo dados da tabela `servicos`
--

INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(1, 1, 'Mono-Sofá', 10000.00, NULL, 1, 1, '2026-05-09 05:45:11', '2026-05-11 23:51:01');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(2, 1, '2 Lugares Tradicional', 14000.00, NULL, 2, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(3, 1, '3 Lugares Tradicional', 18000.00, NULL, 3, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(4, 1, '4 Lugares', 20000.00, NULL, 4, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(5, 1, '3 Lugares em L', 21000.00, NULL, 5, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(6, 1, '4 Lugares em L', 24000.00, NULL, 6, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(7, 1, 'Até 5 Lugares', 30000.00, NULL, 7, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(8, 1, '+5 Lugares', 35000.00, NULL, 8, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(9, 2, 'Mono-Sofá', 8000.00, NULL, 1, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(10, 2, '2 Lugares Tradicional', 12000.00, NULL, 2, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(11, 2, '3 Lugares Tradicional', 15000.00, NULL, 3, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(12, 2, '4 Lugares', 18000.00, NULL, 4, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(13, 2, '3 Lugares em L', 18000.00, NULL, 5, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(14, 2, '4 Lugares em L', 21000.00, NULL, 6, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(15, 2, 'Até 5 Lugares', 27000.00, NULL, 7, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(16, 2, '+5 Lugares', 32000.00, NULL, 8, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(17, 3, 'Berço', 5000.00, NULL, 1, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(18, 3, 'Solteiro', 10000.00, NULL, 2, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(19, 3, 'Solteiro Maior', 12000.00, NULL, 3, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(20, 3, 'Casal Normal', 14000.00, NULL, 4, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(21, 3, 'Casal King', 16000.00, NULL, 5, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(22, 4, 'Pequeno (até 2 m²)', 12000.00, NULL, 1, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(23, 4, 'Médio (até 4 m²)', 15000.00, NULL, 2, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(24, 4, 'Grande (até 6 m²)', 20000.00, NULL, 3, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(25, 4, 'Extra-Grande (até 10 m²)', 30000.00, NULL, 4, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(26, 5, 'Pequeno', 14000.00, NULL, 1, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(27, 5, 'Médio', 18000.00, NULL, 2, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(28, 5, 'Grande', 22000.00, NULL, 3, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(29, 5, 'Extra Grande', 26000.00, NULL, 4, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(30, 6, 'Turismo Pequeno', 16000.00, NULL, 1, 1, '2026-05-09 05:45:11', '2026-05-11 09:00:46');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(31, 6, 'Turismo Médio', 18000.00, NULL, 2, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(32, 6, 'SUV de 5 Lugares', 25000.00, NULL, 3, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(33, 6, 'SUV de 7 Lugares', 30000.00, NULL, 4, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(34, 7, 'Cadeira de Tecido', 3000.00, NULL, 1, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(35, 7, 'Cadeira de Napa', 2500.00, NULL, 2, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(36, 7, 'Pufs de Tecido', 2000.00, NULL, 3, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(37, 7, 'Pufs de Napa', 1500.00, NULL, 4, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(38, 7, 'Assentos', 1500.00, NULL, 5, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');
INSERT INTO `servicos` (`id`, `categoria_id`, `nome_item`, `preco`, `descricao`, `ordem`, `ativo`, `criado_em`, `atualizado_em`) VALUES(39, 8, 'Sob Consulta', 0.00, 'O preço varia conforme o tipo e dimensão do tecido. Contacte-nos para orçamento.', 1, 1, '2026-05-09 05:45:11', '2026-05-09 05:45:11');

-- --------------------------------------------------------

--
-- Estrutura stand-in para vista `servicos_publicos`
-- (Veja abaixo para a view atual)
--
DROP VIEW IF EXISTS `servicos_publicos`;
CREATE TABLE `servicos_publicos` (
`id` int(10) unsigned
,`nome_item` varchar(150)
,`preco` decimal(10,2)
,`descricao` text
,`item_ordem` tinyint(3) unsigned
,`categoria_id` int(10) unsigned
,`categoria_nome` varchar(100)
,`categoria_slug` varchar(100)
,`categoria_icone` varchar(100)
,`categoria_descricao` text
,`categoria_ordem` tinyint(3) unsigned
);

-- --------------------------------------------------------

--
-- Estrutura para vista `depoimentos_publicos`
--
DROP TABLE IF EXISTS `depoimentos_publicos`;

DROP VIEW IF EXISTS `depoimentos_publicos`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `depoimentos_publicos`  AS SELECT `depoimentos`.`id` AS `id`, `depoimentos`.`nome_cliente` AS `nome_cliente`, `depoimentos`.`localizacao` AS `localizacao`, `depoimentos`.`texto` AS `texto`, `depoimentos`.`avaliacao` AS `avaliacao`, `depoimentos`.`em_destaque` AS `em_destaque`, `depoimentos`.`ordem` AS `ordem` FROM `depoimentos` WHERE `depoimentos`.`aprovado` = 1 ORDER BY `depoimentos`.`em_destaque` DESC, `depoimentos`.`ordem` ASC ;

-- --------------------------------------------------------

--
-- Estrutura para vista `galeria_publica`
--
DROP TABLE IF EXISTS `galeria_publica`;

DROP VIEW IF EXISTS `galeria_publica`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `galeria_publica`  AS SELECT `g`.`id` AS `id`, `g`.`nome_ficheiro` AS `nome_ficheiro`, `g`.`caminho` AS `caminho`, `g`.`alt_texto` AS `alt_texto`, `g`.`legenda` AS `legenda`, `g`.`em_destaque` AS `em_destaque`, `g`.`ordem` AS `ordem`, `c`.`nome` AS `categoria_nome`, `c`.`slug` AS `categoria_slug` FROM (`galeria` `g` join `categorias_servico` `c` on(`c`.`id` = `g`.`categoria_id`)) WHERE `g`.`ativo` = 1 AND `c`.`ativo` = 1 ORDER BY `g`.`ordem` ASC, `g`.`id` ASC ;

-- --------------------------------------------------------

--
-- Estrutura para vista `mensagens_nao_lidas`
--
DROP TABLE IF EXISTS `mensagens_nao_lidas`;

DROP VIEW IF EXISTS `mensagens_nao_lidas`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `mensagens_nao_lidas`  AS SELECT count(0) AS `total` FROM `mensagens_contacto` WHERE `mensagens_contacto`.`lida` = 0 ;

-- --------------------------------------------------------

--
-- Estrutura para vista `servicos_publicos`
--
DROP TABLE IF EXISTS `servicos_publicos`;

DROP VIEW IF EXISTS `servicos_publicos`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `servicos_publicos`  AS SELECT `s`.`id` AS `id`, `s`.`nome_item` AS `nome_item`, `s`.`preco` AS `preco`, `s`.`descricao` AS `descricao`, `s`.`ordem` AS `item_ordem`, `c`.`id` AS `categoria_id`, `c`.`nome` AS `categoria_nome`, `c`.`slug` AS `categoria_slug`, `c`.`icone` AS `categoria_icone`, `c`.`descricao` AS `categoria_descricao`, `c`.`ordem` AS `categoria_ordem` FROM (`servicos` `s` join `categorias_servico` `c` on(`c`.`id` = `s`.`categoria_id`)) WHERE `s`.`ativo` = 1 AND `c`.`ativo` = 1 ORDER BY `c`.`ordem` ASC, `s`.`ordem` ASC ;

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_ativo` (`ativo`);

--
-- Índices para tabela `categorias_servico`
--
ALTER TABLE `categorias_servico`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_slug` (`slug`),
  ADD KEY `idx_ativo` (`ativo`),
  ADD KEY `idx_ordem` (`ordem`);

--
-- Índices para tabela `configuracoes`
--
ALTER TABLE `configuracoes`
  ADD PRIMARY KEY (`chave`),
  ADD KEY `idx_grupo` (`grupo`);

--
-- Índices para tabela `depoimentos`
--
ALTER TABLE `depoimentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_aprovado` (`aprovado`),
  ADD KEY `idx_destaque` (`em_destaque`),
  ADD KEY `idx_ordem` (`ordem`);

--
-- Índices para tabela `galeria`
--
ALTER TABLE `galeria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_categoria` (`categoria_id`),
  ADD KEY `idx_destaque` (`em_destaque`),
  ADD KEY `idx_ativo` (`ativo`),
  ADD KEY `idx_ordem` (`ordem`);

--
-- Índices para tabela `logs_admin`
--
ALTER TABLE `logs_admin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_admin_id` (`admin_id`),
  ADD KEY `idx_acao` (`acao`),
  ADD KEY `idx_criado` (`criado_em`);

--
-- Índices para tabela `mensagens_contacto`
--
ALTER TABLE `mensagens_contacto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_lida` (`lida`),
  ADD KEY `idx_respondida` (`respondida`),
  ADD KEY `idx_criado_em` (`criado_em`);

--
-- Índices para tabela `perguntas_frequentes`
--
ALTER TABLE `perguntas_frequentes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ativo` (`ativo`),
  ADD KEY `idx_ordem` (`ordem`);

--
-- Índices para tabela `servicos`
--
ALTER TABLE `servicos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_categoria` (`categoria_id`),
  ADD KEY `idx_ativo` (`ativo`),
  ADD KEY `idx_ordem` (`ordem`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `administradores`
--
ALTER TABLE `administradores`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `categorias_servico`
--
ALTER TABLE `categorias_servico`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `depoimentos`
--
ALTER TABLE `depoimentos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `galeria`
--
ALTER TABLE `galeria`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT de tabela `logs_admin`
--
ALTER TABLE `logs_admin`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT de tabela `mensagens_contacto`
--
ALTER TABLE `mensagens_contacto`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `perguntas_frequentes`
--
ALTER TABLE `perguntas_frequentes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `servicos`
--
ALTER TABLE `servicos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `galeria`
--
ALTER TABLE `galeria`
  ADD CONSTRAINT `fk_galeria_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_servico` (`id`) ON UPDATE CASCADE;

--
-- Limitadores para a tabela `servicos`
--
ALTER TABLE `servicos`
  ADD CONSTRAINT `fk_servico_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_servico` (`id`) ON UPDATE CASCADE;
SET FOREIGN_KEY_CHECKS=1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
