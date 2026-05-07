<?php
session_start();
include '../Connection/connection.php';
require_once '../includes/layout.php';
if (!isset($_SESSION['user'])) { header('Location: ../Authentication/login.php'); exit(); }
$userId = intval($_SESSION['user_id']); $message=''; $error='';
$stmt = $connection->prepare('SELECT Username, Email, Phone_Number, Balance FROM users WHERE ID = ?');
$stmt->bind_param('i', $userId); $stmt->execute();
$userData = $stmt->get_result()->fetch_assoc(); $stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
  $username=trim($_POST['Username']??''); $email=trim($_POST['Email']??'');
  $phone=trim($_POST['Phone_Number']??''); $newPwd=trim($_POST['Password']??'');
  if ($username==='' || $email==='') $error = 'Nome e email são obrigatórios.';
  elseif ($phone!=='' && !preg_match('/^9\d{8}$/', $phone)) $error = 'Telemóvel inválido.';
  else {
    $s = $connection->prepare('SELECT ID FROM users WHERE Email = ? AND ID != ?');
    $s->bind_param('si', $email, $userId); $s->execute(); $s->store_result();
    if ($s->num_rows > 0) $error = 'Este email já está em uso.';
    else { $s->close();
      if ($newPwd !== '') {
        $h = password_hash($newPwd, PASSWORD_DEFAULT);
        $s = $connection->prepare('UPDATE users SET Username=?, Email=?, Phone_Number=?, Password=? WHERE ID=?');
        $s->bind_param('ssssi', $username, $email, $phone, $h, $userId);
      } else {
        $s = $connection->prepare('UPDATE users SET Username=?, Email=?, Phone_Number=? WHERE ID=?');
        $s->bind_param('sssi', $username, $email, $phone, $userId);
      }
      if ($s->execute()) { $message='Perfil atualizado com sucesso.'; $_SESSION['user']=$username;
        $userData['Username']=$username; $userData['Email']=$email; $userData['Phone_Number']=$phone; }
      else $error = 'Falha ao atualizar.';
      $s->close();
    }
  }
}
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Perfil'); ?></head>
<body>
<?php include '../includes/navbar.php'; ?>
<main class="ns-page">
  <section class="ns-section">
    <div class="ns-shell-sm">
      <span class="ns-eyebrow">Conta</span>
      <h1>Perfil</h1>
      <p style="color:var(--ns-muted);">Atualiza os teus dados pessoais e gere o saldo da conta.</p>

      <div class="ns-card" style="display:flex;justify-content:space-between;align-items:center;margin:24px 0 28px;">
        <div><div style="font-size:12px;color:var(--ns-muted);text-transform:uppercase;letter-spacing:.08em;">Saldo disponível</div>
          <div style="font-family:var(--ns-font-display);font-size:32px;font-weight:600;">€<?= number_format((float)$userData['Balance'], 2) ?></div></div>
        <a href="withdraw.php" class="ns-btn ns-btn--primary"><i class="bi bi-wallet2"></i> Levantar saldo</a>
      </div>

      <?php if ($message): ?><div class="ns-alert ns-alert--success"><i class="bi bi-check-circle"></i><?= htmlspecialchars($message) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="ns-alert ns-alert--danger"><i class="bi bi-exclamation-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>

      <div class="ns-form-card">
        <h2 style="margin-top:0;">Editar dados</h2>
        <form method="POST"><input type="hidden" name="update_profile" value="1">
          <div class="ns-field"><label class="ns-label">Nome de utilizador</label><input class="ns-input" name="Username" value="<?= htmlspecialchars($userData['Username']) ?>" required></div>
          <div class="ns-field"><label class="ns-label">Email</label><input type="email" class="ns-input" name="Email" value="<?= htmlspecialchars($userData['Email']) ?>" required></div>
          <div class="ns-field"><label class="ns-label">Telemóvel</label><input class="ns-input" name="Phone_Number" value="<?= htmlspecialchars($userData['Phone_Number']??'') ?>" maxlength="9" placeholder="912345678"></div>
          <div class="ns-field"><label class="ns-label">Nova palavra-passe (opcional)</label><input type="password" class="ns-input" name="Password" placeholder="Deixar vazio para manter"></div>
          <div style="display:flex;gap:10px;"><button class="ns-btn ns-btn--primary">Guardar alterações</button>
            <a href="../index.php" class="ns-btn ns-btn--ghost">Cancelar</a></div>
        </form>
      </div>
    </div>
  </section>
</main>
<?php include '../includes/footer.php'; ns_scripts(); ?>
</body></html>
