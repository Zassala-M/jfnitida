JF NÍTIDA — Plataforma Web Institucional

Plataforma web desenvolvida para a JF NÍTIDA, empresa especializada em serviços de higienização de estofados, tapetes, viaturas e outras superfícies.

O projecto foi concebido para apresentar os serviços da empresa, disponibilizar informações aos clientes e permitir a gestão dos conteúdos do website através de um painel administrativo.

Funcionalidades

Website público

- Apresentação institucional da empresa.
- Consulta de serviços e respectivos preços.
- Galeria de trabalhos realizados.
- Apresentação de depoimentos de clientes.
- Secção de perguntas frequentes.
- Formulário de contacto.
- Informações de contacto e localização da empresa.

Painel administrativo

- Autenticação de administradores.
- Gestão de serviços e categorias.
- Gestão de imagens da galeria.
- Gestão de depoimentos.
- Consulta e actualização de mensagens recebidas.
- Gestão de perguntas frequentes.
- Actualização de configurações do website.
- Gestão de administradores e respectivos níveis de acesso.
- Registo de actividades administrativas.

Tecnologias utilizadas

Frontend

- HTML5
- CSS3
- JavaScript

Backend

- PHP 8.2+
- MySQL / MariaDB
- PDO

Ambiente de desenvolvimento e alojamento

- XAMPP
- InfinityFree
- Apache

Estrutura do projecto

jfnitida/
│
├── api/
│   ├── administradores/
│   ├── auth/
│   ├── configuracoes/
│   ├── depoimentos/
│   ├── faq/
│   ├── galeria/
│   ├── mensagens/
│   ├── publico/
│   └── servicos/
│
├── config/
│   ├── app.php
│   ├── db.php
│   └── env.php
│
├── includes/
│   ├── cabecalho.php
│   ├── rodape.php
│   ├── notificacao.php
│   └── config_site.php
│
├── uploads/
│   └── galeria/
│
├── index.php
├── servicos.php
├── galeria.php
├── sobre.php
├── contacto.php
├── login.php
├── painel.html
├── app.js
├── painel.js
├── estilo.css
├── painel.css
└── .htaccess

Estrutura representativa, sujeita a actualização conforme a organização final do repositório.

Configuração e instalação

1. Clonar o repositório

git clone https://github.com/Zassala-M/jfnitida.git
cd jfnitida

2. Preparar o ambiente

Instalar e configurar um ambiente com:

- PHP 8.2 ou superior.
- MySQL ou MariaDB.
- Apache com suporte a PHP.

3. Configurar as variáveis de ambiente

Criar um ficheiro ".env" na raiz do projecto, com as configurações necessárias para a ligação à base de dados e para o ambiente de execução.

Não publicar este ficheiro nem partilhar as respectivas credenciais.

4. Configurar a base de dados

Criar a base de dados MySQL e importar o script SQL de instalação adequado ao ambiente utilizado.

5. Executar a aplicação

Colocar o projecto no directório público do servidor Apache e aceder através do endereço local ou domínio configurado.

«Nota: Os passos de instalação e os scripts SQL serão consolidados numa documentação técnica própria.»

Segurança

O projecto incorpora mecanismos de segurança, incluindo:

- Utilização de PDO e consultas preparadas.
- Verificação de palavras-passe com "password_verify()".
- Gestão de sessões e regeneração do identificador após autenticação.
- Validação de dados recebidos pela API.
- Controlo de acesso às funcionalidades administrativas.
- Validação de ficheiros enviados para a galeria.
- Protecção de ficheiros de configuração através de regras do servidor.

A configuração de produção e os mecanismos de protecção continuam sujeitos a revisão e validação.

Estado do projecto

O projecto encontra-se implementado com website público, painel administrativo e integração com base de dados.

Estão previstas melhorias contínuas na segurança, organização do código, documentação e manutenção.

Objectivo

Desenvolver uma solução web funcional para apoiar a presença digital da JF NÍTIDA, facilitar a comunicação com os clientes e simplificar a gestão dos conteúdos institucionais.

Autor

Zassala Mário Domingos Bunga

Desenvolvimento Web | Engenharia Informática

- GitHub: https://github.com/Zassala-M

---

Projecto desenvolvido no âmbito de uma iniciativa de desenvolvimento web para a JF NÍTIDA.
