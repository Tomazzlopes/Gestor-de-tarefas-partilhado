<?php
// Carrega os exemplos e inicia a sessão partilhada pelas páginas.
require_once __DIR__ . '/../includes/dashboard_demo.php';

// Lê uma mensagem que outra página deixou na sessão.
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

// Estes valores controlam o formulário de criação do grupo.
$showGroupForm = false;
$groupName = '';
$messageType = 'success';

// Mostra o formulário quando a pessoa carrega em «Criar grupo».
if (isset($_GET['form']) && $_GET['form'] === 'group') {
    $showGroupForm = true;
}

// Trata o formulário enviado pelo browser.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sentToken = $_POST['csrf_token'] ?? '';
    $action = $_POST['action'] ?? '';

    // Confirma que o formulário veio desta sessão.
    if (!is_string($sentToken) || !hash_equals($csrfToken, $sentToken)) {
        $message = 'O formulário expirou. Atualiza a página e tenta novamente.';
        $messageType = 'error';
        $showGroupForm = true;
    } elseif ($action === 'create_group') {
        $groupName = $_POST['name'] ?? '';
        if (!is_string($groupName)) {
            $groupName = '';
        }
        $groupName = trim($groupName);

        if ($groupName === '') {
            $message = 'Escreve um nome para o grupo.';
            $messageType = 'error';
            $showGroupForm = true;
        } else {
            // O utilizador atual passa a ser o dono do novo grupo.
            $newGroupId = uniqid('grupo_');
            $groups[$newGroupId] = [
                'name' => $groupName,
                'owner' => $userId,
                'members' => [$userId => 'Tomás Lopes'],
                'tasks' => [],
            ];

            // Abre a página de dono depois de criar o grupo.
            $_SESSION['message'] = 'Grupo criado nesta sessão de demonstração.';
            header('Location: group-owner.php?group=' . urlencode($newGroupId));
            exit;
        }
    } else {
        $message = 'A ação pedida não é reconhecida.';
        $messageType = 'error';
    }
}

// Separa os grupos próprios dos grupos em que Tomás participa como membro.
$ownedGroups = [];
$memberGroups = [];

foreach ($groups as $groupId => $group) {
    if (isset($group['members'][$userId])) {
        if ($group['owner'] === $userId) {
            $ownedGroups[$groupId] = $group;
        } else {
            $memberGroups[$groupId] = $group;
        }
    }
}
?>
<!doctype html>
<html lang="pt-PT">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Security-Policy" content="default-src 'none'; style-src 'self'; form-action 'self'; base-uri 'none'">
  <title>Os teus grupos · Nexo</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
  <div class="app">
    <!-- A barra superior mostra a conta de exemplo e o acesso ao login. -->
    <header class="topbar">
      <a class="brand" href="dashboard.php" aria-label="Nexo, início">NEXO</a>
      <div class="account">
        <span class="avatar" aria-hidden="true">TL</span>
        <span class="account-name">Tomás Lopes</span>
        <a class="logout" href="../auth/logout.php" aria-label="Terminar sessão" title="Terminar sessão">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3m9-8h7a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-7"/></svg>
        </a>
      </div>
    </header>

    <main>
      <!-- O dashboard mostra apenas os grupos. Cada grupo abre a sua própria página. -->
      <section class="welcome">
        <div>
          <p class="eyebrow">O TEU ESPAÇO PARTILHADO</p>
          <h1>Olá, Tomás!</h1>
          <p class="welcome-copy">Organiza tarefas e acompanha o trabalho dos teus grupos.</p>
        </div>
        <a class="button button-primary" href="?form=group"><span aria-hidden="true">+</span> Criar grupo</a>
      </section>

      <?php if ($message !== ''): ?>
        <p class="flash-message flash-<?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
      <?php endif; ?>

      <div class="dashboard-groups">
        <section class="panel group-panel">
          <div class="panel-heading">
            <div>
              <h2>Grupos que criei <span>(Dono)</span></h2>
              <p>Gere os membros e as tarefas dos teus grupos.</p>
            </div>
            <span class="count"><?= count($ownedGroups) ?></span>
          </div>
          <div class="dashboard-group-list">
            <?php foreach ($ownedGroups as $groupId => $group): ?>
              <a class="group-item" href="group-owner.php?group=<?= urlencode($groupId) ?>">
                <span class="group-icon" aria-hidden="true">▰</span>
                <span class="group-copy">
                  <strong><?= htmlspecialchars($group['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                  <small>Dono · <?= count($group['tasks']) ?> tarefas</small>
                </span>
                <span class="chevron" aria-hidden="true">›</span>
              </a>
            <?php endforeach; ?>
            <?php if (count($ownedGroups) === 0): ?>
              <p class="list-empty">Ainda não criaste nenhum grupo.</p>
            <?php endif; ?>
          </div>
        </section>

        <section class="panel group-panel">
          <div class="panel-heading">
            <div>
              <h2>Grupos a que pertenço <span>(Membro)</span></h2>
              <p>Abre um grupo para consultar e atualizar tarefas.</p>
            </div>
            <span class="count"><?= count($memberGroups) ?></span>
          </div>
          <div class="dashboard-group-list">
            <?php foreach ($memberGroups as $groupId => $group): ?>
              <a class="group-item" href="group-member.php?group=<?= urlencode($groupId) ?>">
                <span class="group-icon people-icon" aria-hidden="true">♧</span>
                <span class="group-copy">
                  <strong><?= htmlspecialchars($group['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                  <small>Membro · <?= count($group['tasks']) ?> tarefas</small>
                </span>
                <span class="chevron" aria-hidden="true">›</span>
              </a>
            <?php endforeach; ?>
            <?php if (count($memberGroups) === 0): ?>
              <p class="list-empty">Ainda não pertences a outros grupos.</p>
            <?php endif; ?>
          </div>
        </section>
      </div>

      <p class="demo-note">Os exemplos ficam apenas na sessão. Login, convites, emails e cron ainda não estão ligados.</p>
    </main>
  </div>

  <!-- O formulário envia o nome ao PHP por POST, sem JavaScript. -->
  <?php if ($showGroupForm): ?>
    <div class="modal-overlay">
      <section class="dialog" role="dialog" aria-modal="true" aria-labelledby="group-dialog-title">
        <form class="dialog-content" method="post" action="dashboard.php">
          <div class="dialog-heading">
            <h2 id="group-dialog-title">Criar grupo</h2>
            <a class="icon-button" href="dashboard.php" aria-label="Fechar">×</a>
          </div>
          <label for="group-name">Nome do grupo</label>
          <input id="group-name" name="name" type="text" value="<?= htmlspecialchars($groupName, ENT_QUOTES, 'UTF-8') ?>" maxlength="60" required>
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="action" value="create_group">
          <div class="dialog-actions">
            <a class="button button-subtle" href="dashboard.php">Cancelar</a>
            <button class="button button-primary" type="submit">Criar grupo</button>
          </div>
        </form>
      </section>
    </div>
  <?php endif; ?>
</body>
</html>
