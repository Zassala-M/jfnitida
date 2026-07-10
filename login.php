<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — JF NÍTIDA</title>
  <meta name="robots" content="noindex, nofollow" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, hsl(210,65%,18%), hsl(210,65%,10%));
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      -webkit-font-smoothing: antialiased;
    }

    .login_cartao {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
      padding: 48px 40px;
      width: 100%;
      max-width: 420px;
    }

    .login_marca {
      text-align: center;
      margin-bottom: 36px;
    }

    .login_logo_icone {
      width: 56px;
      height: 56px;
      border-radius: 14px;
      background: linear-gradient(135deg, hsl(210,60%,45%), hsl(210,60%,35%));
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: #fff;
      margin-bottom: 16px;
    }

    .login_titulo {
      font-size: 1.5rem;
      font-weight: 800;
      color: hsl(220,9%,20%);
      margin-bottom: 4px;
    }

    .login_subtitulo {
      font-size: 0.875rem;
      color: hsl(220,9%,55%);
    }

    .form_grupo {
      margin-bottom: 16px;
    }

    .form_rotulo {
      display: block;
      font-size: 0.875rem;
      font-weight: 600;
      color: hsl(220,9%,20%);
      margin-bottom: 6px;
    }

    .form_campo_envolvente {
      position: relative;
    }

    .form_campo_icone {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: hsl(220,9%,60%);
      font-size: 0.875rem;
      pointer-events: none;
    }

    .form_campo {
      width: 100%;
      padding: 0.65rem 0.875rem 0.65rem 2.5rem;
      font-size: 0.9375rem;
      font-family: 'Inter', sans-serif;
      color: hsl(220,9%,20%);
      background: hsl(210,20%,98%);
      border: 1.5px solid hsl(214,20%,90%);
      border-radius: 10px;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form_campo:focus {
      border-color: hsl(210,60%,45%);
      box-shadow: 0 0 0 3px hsla(210,60%,45%,0.15);
      background: #fff;
    }

    .form_campo.invalido {
      border-color: hsl(0,84%,60%);
      box-shadow: 0 0 0 3px hsla(0,84%,60%,0.12);
    }

    .btn_login {
      width: 100%;
      padding: 0.75rem;
      background: hsl(210,60%,45%);
      color: #fff;
      border: none;
      border-radius: 10px;
      font-size: 1rem;
      font-weight: 700;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      transition: background 0.2s, transform 0.15s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      margin-top: 8px;
    }

    .btn_login:hover:not(:disabled) {
      background: hsl(210,60%,38%);
      transform: translateY(-1px);
    }

    .btn_login:disabled {
      opacity: 0.7;
      cursor: not-allowed;
    }

    .alerta {
      padding: 12px 16px;
      border-radius: 10px;
      font-size: 0.875rem;
      margin-bottom: 20px;
      display: none;
      align-items: center;
      gap: 10px;
    }

    .alerta.erro {
      background: hsl(0,84%,97%);
      border-left: 4px solid hsl(0,84%,60%);
      color: hsl(0,60%,35%);
      display: flex;
    }

    .rodape_login {
      text-align: center;
      margin-top: 28px;
      font-size: 0.8125rem;
      color: hsl(220,9%,60%);
    }

    .rodape_login a {
      color: hsl(210,60%,45%);
      text-decoration: none;
      font-weight: 600;
    }

    .rodape_login a:hover { text-decoration: underline; }

    @media (max-width: 480px) {
      .login_cartao { padding: 36px 24px; }
    }
  </style>
</head>
<body>

<div class="login_cartao">

  <div class="login_marca">
    <div class="login_logo_icone">
      <i class="fa-solid fa-droplet"></i>
    </div>
    <h1 class="login_titulo">JF NÍTIDA</h1>
    <p class="login_subtitulo">Painel Administrativo — Acesso Restrito</p>
  </div>

  <!-- Alerta de erro (preenchido via JS após resposta PHP) -->
  <div class="alerta erro" id="alerta_erro">
    <i class="fa-solid fa-circle-xmark"></i>
    <span id="alerta_erro_texto">Email ou password incorrectos.</span>
  </div>

  <form id="form_login" novalidate>

    <div class="form_grupo">
      <label class="form_rotulo" for="campo_email">Email</label>
      <div class="form_campo_envolvente">
        <i class="fa-solid fa-envelope form_campo_icone"></i>
        <input
          class="form_campo"
          type="email"
          id="campo_email"
          name="email"
          placeholder="admin@jfnitida.pt"
          autocomplete="email"
          required
        />
      </div>
    </div>

    <div class="form_grupo">
      <label class="form_rotulo" for="campo_password">Password</label>
      <div class="form_campo_envolvente">
        <i class="fa-solid fa-lock form_campo_icone"></i>
        <input
          class="form_campo"
          type="password"
          id="campo_password"
          name="password"
          placeholder="••••••••"
          autocomplete="current-password"
          required
        />
      </div>
    </div>

    <button type="submit" class="btn_login" id="btn_login">
      <i class="fa-solid fa-right-to-bracket"></i>
      <span id="btn_login_texto">Entrar</span>
    </button>

  </form>

  <div class="rodape_login">
    <a href="index.php">
      <i class="fa-solid fa-arrow-left"></i> Voltar ao site
    </a>
  </div>

</div>

<script>
  const form      = document.getElementById('form_login');
  const btnLogin  = document.getElementById('btn_login');
  const btnTexto  = document.getElementById('btn_login_texto');
  const alerta    = document.getElementById('alerta_erro');
  const alertaTxt = document.getElementById('alerta_erro_texto');

  const mostrarErro = (msg) => {
    alertaTxt.textContent = msg;
    alerta.style.display  = 'flex';
  };

  const esconderErro = () => {
    alerta.style.display = 'none';
  };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    esconderErro();

    const email    = document.getElementById('campo_email').value.trim();
    const password = document.getElementById('campo_password').value;

    if (!email || !password) {
      mostrarErro('Por favor preencha o email e a password.');
      return;
    }

    // Estado de carregamento
    btnLogin.disabled  = true;
    btnTexto.textContent = 'A verificar...';

    try {
      const resposta = await fetch('api/auth/login.php', {
        method : 'POST',
        headers: { 'Content-Type': 'application/json' },
        body   : JSON.stringify({ email, password }),
      });

      const json = await resposta.json();

      if (json.sucesso) {
        btnTexto.textContent = 'A redirecionar...';
        window.location.href = 'painel.html';
      } else {
        mostrarErro(json.mensagem || 'Email ou password incorrectos.');
      }
    } catch {
      mostrarErro('Erro de ligação ao servidor. Tente novamente.');
    } finally {
      btnLogin.disabled    = false;
      btnTexto.textContent = 'Entrar';
    }
  });

  // Limpar erro ao escrever
  ['campo_email', 'campo_password'].forEach(id => {
    document.getElementById(id).addEventListener('input', esconderErro);
  });
</script>

</body>
</html>
