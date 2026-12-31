<?php
// Obtém o nome enviado pelo formulário; se não existir, começa com uma string vazia.
$firstName = $_POST['first_name'] ?? '';
// Aceita apenas texto e remove espaços no início e no fim.
$firstName = is_string($firstName) ? trim($firstName) : '';

// Obtém e limpa o apelido pelo mesmo processo usado para o nome.
$lastName = $_POST['last_name'] ?? '';
$lastName = is_string($lastName) ? trim($lastName) : '';

// Obtém o email e remove espaços antes de o validar.
$email = $_POST['email'] ?? '';
$email = is_string($email) ? trim($email) : '';

// Obtém as duas palavras-passe sem aplicar trim, para não alterar o valor escolhido.
$password = $_POST['password'] ?? '';
$password = is_string($password) ? $password : '';
$passwordConfirmation = $_POST['password_confirmation'] ?? '';
$passwordConfirmation = is_string($passwordConfirmation) ? $passwordConfirmation : '';

// Mantém vazia a mensagem enquanto o formulário ainda não foi enviado.
$message = '';

// Executa as verificações seguintes apenas quando o formulário foi enviado por POST.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // Confirma que os nomes não estão vazios e que o email tem um formato válido.
    if ($firstName === '' || $lastName === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $message = 'Preenche o nome, o apelido e um email válido.';
    // Exige pelo menos 8 caracteres na palavra-passe.
    } elseif (strlen($password) < 8) {
        $message = 'A palavra-passe deve ter pelo menos 8 caracteres.';
    // Confirma que a pessoa escreveu a mesma palavra-passe nos dois campos.
    } elseif ($password !== $passwordConfirmation) {
        $message = 'As palavras-passe não coincidem.';
    } else {
        // Os campos passaram nas verificações, mas ainda não existe gravação de conta.
        $message = 'A validação passou. O registo ainda não guarda dados nem envia email.';
    }
}
?>
<!doctype html>
<html lang="pt-PT">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Security-Policy" content="default-src 'none'; style-src 'self'; form-action 'self'; base-uri 'none'">
  <title>Criar conta · Nexo</title>
  <link rel="stylesheet" href="../assets/css/auth-base.css">
  <link rel="stylesheet" href="../assets/css/registo.css">
</head>
<body>
  <main class="registo">
    <div class="marca">Nexo</div>
    <h1>Criar conta</h1>
    <?php
    // Mostra uma mensagem apenas depois do envio e escapa o texto antes de o inserir no HTML.
    if ($message !== ''):
    ?>
      <p class="aviso" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php
    // O formulário envia os dados para esta mesma página através de POST.
    // htmlspecialchars() volta a mostrar com segurança os nomes e o email já introduzidos.
    ?>
    <form method="post" action="">
      <div class="nomes">
        <div class="bloco">
          <label for="nome">Nome</label>
          <div class="campo">
            <input id="nome" name="first_name" type="text" value="<?= htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8') ?>" autocomplete="given-name" required>
          </div>
        </div>
        <div class="bloco">
          <label for="apelido">Apelido</label>
          <div class="campo">
            <input id="apelido" name="last_name" type="text" value="<?= htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8') ?>" autocomplete="family-name" required>
          </div>
        </div>
      </div>
      <div class="bloco">
        <label for="email">Email</label>
        <div class="campo">
          <input id="email" name="email" type="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" placeholder="nome@exemplo.pt" autocomplete="email" required>
        </div>
      </div>
      <div class="bloco">
        <label for="senha">Palavra-passe</label>
        <div class="campo">
          <input id="senha" name="password" type="password" autocomplete="new-password" minlength="8" required>
        </div>
      </div>
      <div class="bloco">
        <label for="confirmar">Confirmar palavra-passe</label>
        <div class="campo">
          <input id="confirmar" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
        </div>
      </div>
      <button class="botao" type="submit">Criar conta</button>
    </form>
    <footer>Já tens conta? <a href="login.php">Inicia sessão</a></footer>
  </main>
</body>
</html>
