<?php
// Carrega os grupos que estão guardados temporariamente na sessão.
require_once __DIR__ . '/../includes/dashboard_demo.php';

// Lê o identificador do grupo enviado pelo dashboard.
$groupId = $_GET['group'] ?? '';
if (!is_string($groupId) || !isset($groups[$groupId])) {
    header('Location: dashboard.php');
    exit;
}

// Confirma que a pessoa atual é membro e dona deste grupo.
if (!isset($groups[$groupId]['members'][$userId])) {
    header('Location: dashboard.php');
    exit;
}
if ($groups[$groupId]['owner'] !== $userId) {
    header('Location: group-member.php?group=' . urlencode($groupId));
    exit;
}

// Guarda uma referência ao grupo para atualizar os dados na sessão.
$group = &$groups[$groupId];

// Lê a mensagem da ação anterior, se existir.
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
$messageType = 'success';

// Estas variáveis dizem ao HTML que formulário deve aparecer.
$showTaskForm = isset($_GET['form']) && $_GET['form'] === 'task';
$showMembers = isset($_GET['view']) && $_GET['view'] === 'members';
$taskId = '';
$taskTitle = '';
$taskDescription = '';
$taskDue = '';
$taskAssignee = '';
$taskStatus = 'pending';

// Se o endereço tiver um ID de tarefa, preenche o formulário para a editar.
if ($showTaskForm && isset($_GET['task_id']) && is_string($_GET['task_id'])) {
    $taskId = $_GET['task_id'];
    if (isset($group['tasks'][$taskId])) {
        $taskTitle = $group['tasks'][$taskId]['title'];
        $taskDescription = $group['tasks'][$taskId]['description'];
        $taskDue = $group['tasks'][$taskId]['due'];
        $taskAssignee = $group['tasks'][$taskId]['assignee'];
        $taskStatus = $group['tasks'][$taskId]['status'];
    } else {
        $message = 'A tarefa já não existe.';
        $messageType = 'error';
        $showTaskForm = false;
    }
}

// Processa os formulários enviados à página do dono.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sentToken = $_POST['csrf_token'] ?? '';
    $action = $_POST['action'] ?? '';
    $postedGroupId = $_POST['group_id'] ?? '';

    // Confirma o token e o grupo antes de alterar os dados.
    if (!is_string($sentToken) || !hash_equals($csrfToken, $sentToken)) {
        $message = 'O formulário expirou. Atualiza a página e tenta novamente.';
        $messageType = 'error';
    } elseif ($postedGroupId !== $groupId) {
        $message = 'O grupo indicado no formulário não corresponde à página.';
        $messageType = 'error';
    } elseif ($action === 'create_task' || $action === 'update_task') {
        // Lê os campos da tarefa. Os campos são texto enviados pelo formulário.
        $taskTitle = $_POST['title'] ?? '';
        $taskDescription = $_POST['description'] ?? '';
        $taskDue = $_POST['due'] ?? '';
        $taskAssignee = $_POST['assignee'] ?? '';
        $taskStatus = $_POST['status'] ?? '';
        $taskId = $_POST['task_id'] ?? '';

        if (!is_string($taskTitle)) {
            $taskTitle = '';
        }
        if (!is_string($taskDescription)) {
            $taskDescription = '';
        }
        if (!is_string($taskDue)) {
            $taskDue = '';
        }
        if (!is_string($taskId)) {
            $taskId = '';
        }
        $taskTitle = trim($taskTitle);
        $taskDescription = trim($taskDescription);
        $taskDue = trim($taskDue);
        $showTaskForm = true;

        // Confirma que os campos obrigatórios têm valores válidos.
        $dueTimestamp = strtotime($taskDue);
        if ($taskTitle === '') {
            $message = 'Escreve um título para a tarefa.';
            $messageType = 'error';
        } elseif ($taskDescription === '') {
            $message = 'Escreve uma descrição para a tarefa.';
            $messageType = 'error';
        } elseif ($dueTimestamp === false || date('Y-m-d', $dueTimestamp) !== $taskDue) {
            $message = 'Escolhe um prazo válido.';
            $messageType = 'error';
        } elseif (!is_string($taskAssignee) || !isset($group['members'][$taskAssignee])) {
            $message = 'Escolhe um responsável que pertença ao grupo.';
            $messageType = 'error';
        } elseif ($taskStatus !== 'pending' && $taskStatus !== 'done') {
            $message = 'Escolhe um estado válido.';
            $messageType = 'error';
        } elseif ($action === 'update_task' && (!is_string($taskId) || !isset($group['tasks'][$taskId]))) {
            $message = 'A tarefa que tentaste editar já não existe.';
            $messageType = 'error';
        } else {
            // Cria um ID novo ou reutiliza o ID da tarefa que está a ser editada.
            if ($action === 'create_task') {
                $taskId = uniqid('tarefa_');
            }

            // Guarda os valores na sessão. Ainda não existe uma tabela de tarefas.
            $group['tasks'][$taskId] = [
                'title' => $taskTitle,
                'description' => $taskDescription,
                'due' => $taskDue,
                'assignee' => $taskAssignee,
                'status' => $taskStatus,
            ];

            $_SESSION['message'] = 'Tarefa guardada na sessão. Ainda não é enviado email.';
            header('Location: group-owner.php?group=' . urlencode($groupId));
            exit;
        }
    } elseif ($action === 'toggle_task') {
        // O botão de seleção alterna entre pendente e concluída.
        $taskId = $_POST['task_id'] ?? '';
        if (is_string($taskId) && isset($group['tasks'][$taskId])) {
            if ($group['tasks'][$taskId]['status'] === 'done') {
                $group['tasks'][$taskId]['status'] = 'pending';
            } else {
                $group['tasks'][$taskId]['status'] = 'done';
            }

            $_SESSION['message'] = 'Estado da tarefa atualizado.';
            header('Location: group-owner.php?group=' . urlencode($groupId));
            exit;
        }
        $message = 'A tarefa já não existe.';
        $messageType = 'error';
    } elseif ($action === 'delete_task') {
        // Remove a tarefa da lista de exemplo guardada na sessão.
        $taskId = $_POST['task_id'] ?? '';
        if (is_string($taskId) && isset($group['tasks'][$taskId])) {
            unset($group['tasks'][$taskId]);
            $_SESSION['message'] = 'Tarefa eliminada desta sessão.';
            header('Location: group-owner.php?group=' . urlencode($groupId));
            exit;
        }
        $message = 'A tarefa já não existe.';
        $messageType = 'error';
    } elseif ($action === 'remove_member') {
        // Só o dono pode remover membros e nunca pode remover o próprio dono.
        $memberId = $_POST['member_id'] ?? '';
        if (
            is_string($memberId)
            && isset($group['members'][$memberId])
            && $memberId !== $group['owner']
        ) {
            unset($group['members'][$memberId]);

            // Reatribui ao dono as tarefas que estavam atribuídas ao membro removido.
            foreach ($group['tasks'] as $id => $task) {
                if ($task['assignee'] === $memberId) {
                    $group['tasks'][$id]['assignee'] = $group['owner'];
                }
            }

            $_SESSION['message'] = 'Membro removido desta sessão.';
            header('Location: group-owner.php?group=' . urlencode($groupId) . '&view=members');
            exit;
        }
        $message = 'Não é possível remover esse membro.';
        $messageType = 'error';
    } elseif ($action === 'invite_member') {
        // O formulário valida o email, mas esta demonstração não envia convites.
        $email = $_POST['email'] ?? '';
        if (!is_string($email)) {
            $email = '';
        }
        $email = trim($email);
        $showMembers = true;

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $message = 'Escreve um endereço de email válido.';
            $messageType = 'error';
        } else {
            $message = 'Modo de demonstração: o convite para ' . $email . ' não foi enviado.';
            $messageType = 'info';
        }
    } elseif ($action === 'delete_group') {
        // Elimina o grupo de exemplo e regressa ao dashboard.
        unset($groups[$groupId]);
        $_SESSION['message'] = 'Grupo eliminado desta sessão.';
        header('Location: dashboard.php');
        exit;
    } else {
        $message = 'A ação pedida não é reconhecida.';
        $messageType = 'error';
    }
}
?>
<!doctype html>
<html lang="pt-PT">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Security-Policy" content="default-src 'none'; style-src 'self'; form-action 'self'; base-uri 'none'">
  <title><?= htmlspecialchars($group['name'], ENT_QUOTES, 'UTF-8') ?> · Dono · Nexo</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
  <div class="app">
    <!-- A página mostra que este utilizador é o dono do grupo. -->
    <header class="topbar">
      <a class="brand" href="dashboard.php" aria-label="Nexo, início">NEXO</a>
      <div class="account">
        <span class="avatar" aria-hidden="true">TL</span>
        <span class="account-name">Tomás Lopes · Dono</span>
        <a class="logout" href="../auth/logout.php" aria-label="Terminar sessão" title="Terminar sessão">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3m9-8h7a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-7"/></svg>
        </a>
      </div>
    </header>

    <main class="group-main">
      <!-- O link permite voltar à página que lista todos os grupos. -->
      <section class="welcome group-welcome">
        <div>
          <a class="back-link" href="dashboard.php">‹ Os teus grupos</a>
          <p class="eyebrow">PÁGINA DO DONO</p>
          <h1><?= htmlspecialchars($group['name'], ENT_QUOTES, 'UTF-8') ?></h1>
          <p class="welcome-copy">Gere os membros e as tarefas deste grupo.</p>
        </div>
      </section>

      <section class="panel tasks-panel group-tasks-panel">
        <?php if ($message !== '' && !$showTaskForm && !$showMembers): ?>
          <p class="flash-message flash-<?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <!-- O dono pode gerir membros e eliminar o seu grupo. -->
        <div class="tasks-heading">
          <div class="group-title">
            <div>
              <p class="eyebrow">GRUPO · DONO</p>
              <h2>Tarefas</h2>
            </div>
          </div>
          <div class="group-actions">
            <a class="button button-subtle" href="?group=<?= urlencode($groupId) ?>&amp;view=members">Gerir membros</a>
            <form method="post" action="?group=<?= urlencode($groupId) ?>">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
              <input type="hidden" name="group_id" value="<?= htmlspecialchars($groupId, ENT_QUOTES, 'UTF-8') ?>">
              <input type="hidden" name="action" value="delete_group">
              <button class="button button-danger-outline" type="submit">Eliminar grupo</button>
            </form>
          </div>
        </div>

        <div class="task-toolbar">
          <p><?= count($group['tasks']) ?> tarefas</p>
          <a class="button button-primary button-small" href="?group=<?= urlencode($groupId) ?>&amp;form=task">+ Criar tarefa</a>
        </div>

        <!-- Cada tarefa mostra o seu prazo, responsável e estado. -->
        <?php if (count($group['tasks']) > 0): ?>
          <div class="task-list">
            <?php foreach ($group['tasks'] as $id => $task): ?>
              <?php
              $date = strtotime($task['due']);
              $formattedDate = $date === false ? 'Sem prazo' : date('d/m/Y', $date);
              $assigneeName = $group['members'][$task['assignee']] ?? 'Sem responsável';
              $isDone = $task['status'] === 'done';
              ?>
              <article class="task-row<?= $isDone ? ' is-done' : '' ?>">
                <form class="task-check-form" method="post" action="?group=<?= urlencode($groupId) ?>">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="group_id" value="<?= htmlspecialchars($groupId, ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="task_id" value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="action" value="toggle_task">
                  <button class="task-check" type="submit" aria-label="Alterar estado de <?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?>" aria-pressed="<?= $isDone ? 'true' : 'false' ?>"></button>
                </form>
                <div class="task-copy">
                  <strong><?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                  <p><?= htmlspecialchars($task['description'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($assigneeName, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <span class="task-meta"><?= htmlspecialchars($formattedDate, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="status<?= $isDone ? ' is-done' : '' ?>"><?= $isDone ? 'Concluída' : 'Pendente' ?></span>
                <span class="task-actions">
                  <a class="task-action" href="?group=<?= urlencode($groupId) ?>&amp;form=task&amp;task_id=<?= urlencode($id) ?>" aria-label="Editar tarefa">✎</a>
                  <form method="post" action="?group=<?= urlencode($groupId) ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="group_id" value="<?= htmlspecialchars($groupId, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="task_id" value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="delete_task">
                    <button class="task-action delete" type="submit" aria-label="Apagar tarefa">▤</button>
                  </form>
                </span>
              </article>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <h3>Sem tarefas por agora</h3>
            <p>Cria uma tarefa para começar a organizar este grupo.</p>
          </div>
        <?php endif; ?>
      </section>

      <!-- A lista de membros só aparece na página do dono. -->
      <?php if ($showMembers): ?>
        <section class="panel members-panel">
          <div class="panel-heading">
            <div>
              <h2>Membros do grupo</h2>
              <p>O dono pode convidar ou remover membros.</p>
            </div>
          </div>
          <?php if ($message !== ''): ?>
            <p class="flash-message flash-<?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
          <?php endif; ?>
          <form class="invite-row" method="post" action="?group=<?= urlencode($groupId) ?>&amp;view=members">
            <input type="email" name="email" placeholder="email@exemplo.pt" required>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="group_id" value="<?= htmlspecialchars($groupId, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="invite_member">
            <button class="button button-primary button-small" type="submit">Enviar convite</button>
          </form>
          <p class="demo-note">O envio de emails e o token de convite válido por 7 dias ainda não estão ligados.</p>
          <ul class="member-list">
            <?php foreach ($group['members'] as $memberId => $memberName): ?>
              <li class="member-row">
                <span class="member-name"><?= htmlspecialchars($memberName, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="role-pill"><?= $memberId === $group['owner'] ? 'Dono' : 'Membro' ?></span>
                <?php if ($memberId !== $group['owner']): ?>
                  <form method="post" action="?group=<?= urlencode($groupId) ?>&amp;view=members">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="group_id" value="<?= htmlspecialchars($groupId, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="member_id" value="<?= htmlspecialchars($memberId, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="remove_member">
                    <button class="member-remove" type="submit" aria-label="Remover membro">×</button>
                  </form>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endif; ?>
    </main>
  </div>

  <!-- Este formulário também serve para criar uma tarefa nova ou editar uma existente. -->
  <?php if ($showTaskForm): ?>
    <div class="modal-overlay">
      <section class="dialog" role="dialog" aria-modal="true" aria-labelledby="task-dialog-title">
        <form class="dialog-content" method="post" action="?group=<?= urlencode($groupId) ?>">
          <div class="dialog-heading">
            <h2 id="task-dialog-title"><?= $taskId === '' ? 'Criar tarefa' : 'Editar tarefa' ?></h2>
            <a class="icon-button" href="?group=<?= urlencode($groupId) ?>" aria-label="Fechar">×</a>
          </div>
          <?php if ($message !== ''): ?>
            <p class="flash-message flash-error" role="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
          <?php endif; ?>
          <div class="form-field">
            <label for="task-title">Título</label>
            <input id="task-title" name="title" type="text" value="<?= htmlspecialchars($taskTitle, ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
          <div class="form-field">
            <label for="task-description">Descrição</label>
            <textarea id="task-description" name="description" rows="3" required><?= htmlspecialchars($taskDescription, ENT_QUOTES, 'UTF-8') ?></textarea>
          </div>
          <div class="form-row">
            <div class="form-field">
              <label for="task-due">Prazo</label>
              <input id="task-due" name="due" type="date" value="<?= htmlspecialchars($taskDue, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="form-field">
              <label for="task-status">Estado</label>
              <select id="task-status" name="status">
                <option value="pending"<?= $taskStatus === 'pending' ? ' selected' : '' ?>>Pendente</option>
                <option value="done"<?= $taskStatus === 'done' ? ' selected' : '' ?>>Concluída</option>
              </select>
            </div>
          </div>
          <div class="form-field">
            <label for="task-assignee">Responsável</label>
            <select id="task-assignee" name="assignee" required>
              <?php foreach ($group['members'] as $memberId => $memberName): ?>
                <option value="<?= htmlspecialchars($memberId, ENT_QUOTES, 'UTF-8') ?>"<?= $taskAssignee === $memberId ? ' selected' : '' ?>>
                  <?= htmlspecialchars($memberName, ENT_QUOTES, 'UTF-8') ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="group_id" value="<?= htmlspecialchars($groupId, ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="task_id" value="<?= htmlspecialchars($taskId, ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="action" value="<?= $taskId === '' ? 'create_task' : 'update_task' ?>">
          <div class="dialog-actions">
            <a class="button button-subtle" href="?group=<?= urlencode($groupId) ?>">Cancelar</a>
            <button class="button button-primary" type="submit">Guardar tarefa</button>
          </div>
        </form>
      </section>
    </div>
  <?php endif; ?>
</body>
</html>
