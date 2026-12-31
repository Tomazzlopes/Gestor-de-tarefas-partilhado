<?php
// Obtém o email enviado pelo formulário ou usa uma string vazia na primeira visita.
$email = $_POST['email'] ?? '';
// Aceita apenas um valor de texto e remove espaços nas extremidades.
$email = is_string($email) ? trim($email) : '';

// Inicializa a mensagem que será apresentada após o envio.
$message = '';

// Executa a validação apenas depois de o formulário ser enviado por POST.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // Confirma que o email tem um formato válido.
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $message = 'Indica um endereço de email válido.';
    } else {
        // O formato está correto, mas o envio do email ainda não está implementado.
        $message = 'O envio do email de recuperação ainda não foi implementado.';
    }
}
?>
<!doctype html>
<html lang="pt-PT">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Security-Policy" content="default-src 'none'; style-src 'self'; form-action 'self'; base-uri 'none'">
  <title>Recuperar palavra-passe · Nexo</title>
  <link rel="stylesheet" href="../assets/css/auth-base.css">
  <link rel="stylesheet" href="../assets/css/recuperar.css">
</head>
<body>
  <main class="recuperar">
    <div class="marca">Nexo</div>
    <h1>Recuperar palavra-passe</h1>
    <p class="explicacao">Indica o email da tua conta para receberes um link de recuperação.</p>
    <?php
    // Apresenta a mensagem apenas depois de um envio e escapa o conteúdo para HTML.
    if ($message !== ''):
    ?>
      <p class="aviso" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php
    // O formulário envia o email para esta mesma página usando POST.
    // htmlspecialchars() evita que o valor digitado seja interpretado como marcação HTML.
    ?>
    <form method="post" action="">
      <div class="bloco">
        <label for="email">Email</label>
        <div class="campo">
          <input id="email" name="email" type="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" placeholder="nome@exemplo.pt" autocomplete="email" required>
        </div>
      </div>
      <button class="botao" type="submit">Enviar link de recuperação</button>
    </form>
    <footer><a class="voltar" href="login.php">Voltar ao login</a></footer>
  </main>
</body>
</html>
