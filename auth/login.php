<?php
// Lê o email enviado pelo formulário; usa texto vazio na primeira visita à página.
$email = $_POST['email'] ?? '';
// Garante que o valor é texto antes de remover espaços nas extremidades.
$email = is_string($email) ? trim($email) : '';

// Lê a palavra-passe sem alterar espaços que possam fazer parte do valor.
$password = $_POST['password'] ?? '';
$password = is_string($password) ? $password : '';

// A mensagem fica vazia até o formulário ser enviado.
$message = '';

// O servidor só valida os campos depois de receber um pedido POST do formulário.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // Verifica o formato do email e se a palavra-passe foi preenchida.
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || $password === '') {
        $message = 'Preenche um email válido e a palavra-passe.';
    } else {
        // Os campos são válidos, mas a autenticação real ainda não foi implementada.
        $message = 'A autenticação ainda não foi ligada ao sistema de utilizadores.';
    }
}
?>
<!doctype html>
<html lang="pt-PT">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Security-Policy" content="default-src 'none'; style-src 'self'; form-action 'self'; base-uri 'none'">
  <title>Iniciar sessão · Nexo</title>
  <link rel="stylesheet" href="../assets/css/auth-base.css">
  <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
  <main class="login">
    <div class="marca">Nexo</div>
    <h1>Iniciar sessão</h1>
    <?php
    // Só mostra a mensagem depois do envio e escapa-a para que seja tratada como texto HTML.
    if ($message !== ''):
    ?>
      <p class="aviso" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php
    // O formulário envia os dados por POST para esta mesma página.
    // O email é escapado ao voltar a preencher o campo; a palavra-passe não é reposta.
    ?>
    <form method="post" action="">
      <div class="bloco">
        <label for="email">Email</label>
        <div class="campo">
          <input id="email" name="email" type="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" placeholder="nome@exemplo.pt" autocomplete="email" required>
        </div>
      </div>
      <div class="bloco">
        <label for="senha">Palavra-passe</label>
        <div class="campo">
          <input id="senha" name="password" type="password" placeholder="A tua palavra-passe" autocomplete="current-password" required>
        </div>
      </div>
      <p class="esqueci"><a href="recuperar.php">Esqueci-me da palavra-passe</a></p>
      <button class="botao" type="submit">Entrar</button>
    </form>
    <footer>Ainda não tens conta? <a href="registo.php">Regista-te</a></footer>
  </main>
</body>
</html>
