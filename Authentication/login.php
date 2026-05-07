<?php
session_start();
include '../Connection/connection.php';
require_once '../includes/layout.php';

if (isset($_POST['Login'])) {
  $Email = $_POST['Email']; $Password = $_POST['Password'];
  $stmt = $connection->prepare("SELECT * FROM users WHERE Email = ?");
  $stmt->bind_param("s", $Email); $stmt->execute();
  $result = $stmt->get_result();
  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($Password, $row['Password'])) {
      $_SESSION['user_id'] = $row['ID']; $_SESSION['user'] = $row['Username'];
      $_SESSION['Email'] = $Email; $_SESSION['Is_Admin'] = $row['Is_Admin'];
      header($row['Is_Admin'] ? "Location: ../Admin/UserManagement/users_management.php" : "Location: ../index.php");
      exit();
    } else { $error = "Email ou palavra-passe incorretos"; }
  } else { $error = "Email ou palavra-passe incorretos"; }
}
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Entrar'); ?></head>
<body>
<?php include '../includes/navbar.php'; ?>
<main class="ns-page">
  <div class="ns-auth">
    <aside class="ns-auth__brand">
      <small>NovusStore</small>
      <h2>Bem-vindo de volta. Continua a tua jornada.</h2>
      <p>Compra, vende e gere a tua conta num só lugar — com pagamentos simulados via MBWay.</p>
    </aside>
    <section class="ns-auth__panel">
      <div style="max-width:420px;width:100%;margin:0 auto;">
        <span class="ns-eyebrow">Conta</span>
        <h1 style="font-size:2rem;">Entrar</h1>
        <p style="color:var(--ns-muted);margin-bottom:28px;">Insere as tuas credenciais para continuar.</p>
        <?php if (isset($error)): ?><div class="ns-alert ns-alert--danger"><i class="bi bi-exclamation-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST">
          <div class="ns-field"><label class="ns-label">Email</label>
            <input type="email" name="Email" class="ns-input" placeholder="exemplo@gmail.com" required></div>
          <div class="ns-field"><label class="ns-label">Palavra-passe</label>
            <input type="password" name="Password" class="ns-input" placeholder="••••••••" required></div>
          <label class="ns-check" style="margin-bottom:24px;"><input type="checkbox"> Manter sessão iniciada</label>
          <button type="submit" name="Login" class="ns-btn ns-btn--primary ns-btn--block ns-btn--lg">Entrar</button>
        </form>
        <p style="text-align:center;margin-top:28px;color:var(--ns-muted);font-size:14px;">
          Sem conta? <a href="register.php" style="color:var(--ns-accent);font-weight:600;">Regista-te</a>
        </p>
      </div>
    </section>
  </div>
</main>
<?php ns_scripts(); ?>
</body></html>
