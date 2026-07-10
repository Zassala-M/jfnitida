<?php
/**
 * JF NÍTIDA — Endpoint do Formulário de Contacto
 * POST /api/contacto.php
 *
 * Recebe os dados do formulário público (contacto.html),
 * valida, guarda na BD e envia email de notificação.
 *
 * Body JSON:
 * {
 *   "nome":     "...",
 *   "email":    "...",
 *   "telefone": "...",   (opcional)
 *   "servico":  "...",   (opcional)
 *   "mensagem": "..."
 * }
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

exigirMetodo('POST');

$corpo = lerCorpoJson();

/* ------------------------------------------------
   VALIDAÇÃO
   ------------------------------------------------ */
$erros = validarCamposObrigatorios($corpo, ['nome', 'email', 'mensagem']);
if (!empty($erros)) responderErro('Por favor preencha todos os campos obrigatórios.', 400, $erros);

$nome     = limpar((string) $corpo['nome']);
$email    = limpar((string) $corpo['email']);
$telefone = limpar((string) ($corpo['telefone'] ?? ''));
$servico  = limpar((string) ($corpo['servico']  ?? ''));
$mensagem = limpar((string) $corpo['mensagem']);

if ($nome === '')    responderErro('O nome não pode estar vazio.', 400);
if ($mensagem === '') responderErro('A mensagem não pode estar vazia.', 400);
if (!emailValido($email)) responderErro('Por favor introduza um email válido.', 400);

// Comprimentos máximos
if (mb_strlen($nome, 'UTF-8')     > 100) responderErro('Nome demasiado longo (máx. 100 caracteres).', 400);
if (mb_strlen($mensagem, 'UTF-8') > 3000) responderErro('Mensagem demasiado longa (máx. 3000 caracteres).', 400);

/* ------------------------------------------------
   PROTECÇÃO CONTRA SPAM (rate limit por IP)
   Máximo 3 mensagens por hora por IP.
   ------------------------------------------------ */
iniciarSessao();
$ip        = $_SERVER['REMOTE_ADDR'] ?? 'desconhecido';
$chaveRato = 'contacto_envios_' . md5($ip);

if (!isset($_SESSION[$chaveRato])) {
    $_SESSION[$chaveRato] = ['total' => 0, 'desde' => time()];
}

$rasto = &$_SESSION[$chaveRato];

// Repor contador se já passou 1 hora
if ((time() - $rasto['desde']) > 3600) {
    $rasto = ['total' => 0, 'desde' => time()];
}

if ($rasto['total'] >= 3) {
    responderErro('Demasiadas mensagens enviadas. Tente novamente mais tarde.', 429);
}

/* ------------------------------------------------
   GUARDAR NA BASE DE DADOS
   ------------------------------------------------ */
try {
    $pdo  = obterPDO();
    $stmt = $pdo->prepare(
        'INSERT INTO mensagens_contacto
            (nome, email, telefone, servico, mensagem, ip_origem)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $nome,
        $email,
        $telefone ?: null,
        $servico  ?: null,
        $mensagem,
        $ip,
    ]);

    $novoId = (int) $pdo->lastInsertId();

} catch (PDOException $e) {
    error_log('[JF NÍTIDA] contacto BD: ' . $e->getMessage());
    responderErro('Erro ao guardar a mensagem. Tente novamente.', 500);
}

// Incrementar contador de rate limit só após guardar com sucesso
$rasto['total']++;

/* ------------------------------------------------
   ENVIAR EMAIL DE NOTIFICAÇÃO
   ------------------------------------------------ */
$notificacaoActiva = obterConfiguracao($pdo, 'notificacao_ativa', '1');

if ($notificacaoActiva === '1') {
    $emailDestino  = obterConfiguracao($pdo, 'email_notificacao_contacto', env('MAIL_TO', 'jfnitida@gmail.com'));
    $emailRemetente = env('MAIL_FROM',      'noreply@jfnitida.pt');
    $nomeRemetente  = env('MAIL_FROM_NAME', 'JF NÍTIDA');
    $empresaNome    = obterConfiguracao($pdo, 'empresa_nome', 'JF NÍTIDA');

    $assunto = "Nova mensagem de contacto — {$empresaNome}";

    $corpoEmail = construirEmailHtml([
        'empresa'  => $empresaNome,
        'nome'     => $nome,
        'email'    => $email,
        'telefone' => $telefone,
        'servico'  => $servico,
        'mensagem' => $mensagem,
        'data'     => date('d/m/Y \à\s H:i'),
        'id'       => $novoId,
    ]);

    $cabecalhos  = "MIME-Version: 1.0\r\n";
    $cabecalhos .= "Content-Type: text/html; charset=UTF-8\r\n";
    $cabecalhos .= "From: {$nomeRemetente} <{$emailRemetente}>\r\n";
    $cabecalhos .= "Reply-To: {$nome} <{$email}>\r\n";
    $cabecalhos .= "X-Mailer: PHP/" . PHP_VERSION . "\r\n";

    $enviado = @mail($emailDestino, $assunto, $corpoEmail, $cabecalhos);

    if (!$enviado) {
        // Falha no email não cancela o sucesso — mensagem já está guardada
        error_log("[JF NÍTIDA] Falha ao enviar email de notificação para: {$emailDestino}");
    }
}

responderSucesso(
    ['id' => $novoId],
    'Mensagem enviada com sucesso! Entraremos em contacto brevemente.'
);


/* ------------------------------------------------
   FUNÇÕES AUXILIARES
   ------------------------------------------------ */

/**
 * Obtém um valor da tabela configuracoes.
 */
function obterConfiguracao(PDO $pdo, string $chave, string $padrao = ''): string
{
    try {
        $stmt = $pdo->prepare('SELECT valor FROM configuracoes WHERE chave = ?');
        $stmt->execute([$chave]);
        $row = $stmt->fetch();
        return $row ? (string) $row['valor'] : $padrao;
    } catch (PDOException) {
        return $padrao;
    }
}

/**
 * Constrói o corpo HTML do email de notificação.
 */
function construirEmailHtml(array $dados): string
{
    $html = function (string $txt): string {
        return htmlspecialchars($txt, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    };

    $servicoLinha = $dados['servico']
        ? "<tr><td style='padding:8px 12px;color:#6b7280;width:140px'>Serviço</td><td style='padding:8px 12px;font-weight:600'>" . $html($dados['servico']) . "</td></tr>"
        : '';

    $telefoneLinha = $dados['telefone']
        ? "<tr><td style='padding:8px 12px;color:#6b7280'>Telefone</td><td style='padding:8px 12px'><a href='tel:{$html($dados['telefone'])}' style='color:#3b82f6'>{$html($dados['telefone'])}</a></td></tr>"
        : '';

    return "<!DOCTYPE html>
<html lang='pt-PT'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width,initial-scale=1'>
  <title>Nova mensagem de contacto</title>
</head>
<body style='margin:0;padding:0;background:#f3f4f6;font-family:Inter,Arial,sans-serif'>
  <div style='max-width:580px;margin:32px auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.08)'>

    <!-- Cabeçalho -->
    <div style='background:linear-gradient(135deg,hsl(210,65%,18%),hsl(210,60%,35%));padding:28px 32px'>
      <p style='margin:0;font-size:1.25rem;font-weight:800;color:#fff'>{$html($dados['empresa'])}</p>
      <p style='margin:4px 0 0;font-size:.875rem;color:rgba(255,255,255,.75)'>Nova mensagem de contacto</p>
    </div>

    <!-- Corpo -->
    <div style='padding:28px 32px'>
      <p style='margin:0 0 20px;font-size:.9375rem;color:#374151'>
        Recebeu uma nova mensagem através do formulário de contacto do site.
      </p>

      <!-- Dados do contacto -->
      <table style='width:100%;border-collapse:collapse;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;margin-bottom:20px'>
        <tr style='background:#f9fafb'>
          <td style='padding:8px 12px;color:#6b7280;width:140px'>Nome</td>
          <td style='padding:8px 12px;font-weight:600'>{$html($dados['nome'])}</td>
        </tr>
        <tr style='border-top:1px solid #e5e7eb'>
          <td style='padding:8px 12px;color:#6b7280'>Email</td>
          <td style='padding:8px 12px'><a href='mailto:{$html($dados['email'])}' style='color:#3b82f6'>{$html($dados['email'])}</a></td>
        </tr>
        {$telefoneLinha}
        {$servicoLinha}
        <tr style='border-top:1px solid #e5e7eb'>
          <td style='padding:8px 12px;color:#6b7280'>Data</td>
          <td style='padding:8px 12px'>{$html($dados['data'])}</td>
        </tr>
      </table>

      <!-- Mensagem -->
      <p style='margin:0 0 8px;font-size:.875rem;font-weight:600;color:#374151'>Mensagem:</p>
      <div style='background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:16px;font-size:.9375rem;color:#374151;line-height:1.65;white-space:pre-wrap'>{$html($dados['mensagem'])}</div>
    </div>

    <!-- Acções -->
    <div style='padding:0 32px 28px;display:flex;gap:12px'>
      <a href='mailto:{$html($dados['email'])}' style='display:inline-block;padding:10px 20px;background:#2563eb;color:#fff;border-radius:8px;font-size:.875rem;font-weight:600;text-decoration:none'>
        Responder por Email
      </a>
      " . ($dados['telefone'] ? "<a href='https://wa.me/" . preg_replace('/\D/', '', $dados['telefone']) . "' style='display:inline-block;padding:10px 20px;background:#16a34a;color:#fff;border-radius:8px;font-size:.875rem;font-weight:600;text-decoration:none'>Responder no WhatsApp</a>" : '') . "
    </div>

    <!-- Rodapé -->
    <div style='background:#f9fafb;border-top:1px solid #e5e7eb;padding:16px 32px;text-align:center'>
      <p style='margin:0;font-size:.75rem;color:#9ca3af'>
        Mensagem #{$dados['id']} · {$html($dados['empresa'])} · Sistema de Contacto
      </p>
    </div>

  </div>
</body>
</html>";
}
