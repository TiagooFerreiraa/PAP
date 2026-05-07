<?php
session_start();
include '../Connection/connection.php';
require_once '../includes/layout.php';

if (isset($_POST['Register'])) {
  $Username = $_POST['Username']; $Email = $_POST['Email'];
  $Phone_Number = $_POST['Phone_Number']; $Password = $_POST['Password'];
  $Hashed = password_hash($Password, PASSWORD_DEFAULT);
  $check = $connection->prepare("SELECT ID FROM users WHERE Email = ?");
  $check->bind_param("s", $Email); $check->execute(); $check->store_result();
  if (!preg_match('/^9[0-9]{8}$/', $Phone_Number)) $error = "Número de telemóvel inválido.";
  elseif ($check->num_rows > 0) $error = "Este email já existe";
  else {
    $stmt = $connection->prepare("INSERT INTO users (Username, Email, Phone_Number, Password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $Username, $Email, $Phone_Number, $Hashed);
    if ($stmt->execute()) { $_SESSION['user_id'] = $connection->insert_id; $_SESSION['user'] = $Email; header("Location: login.php"); exit(); }
    else $error = "Erro ao criar conta";
  }
}
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Criar conta'); ?></head>
<body>
<?php include '../includes/navbar.php'; ?>
<main class="ns-page">
  <div class="ns-auth">
    <aside class="ns-auth__brand">
      <small>NovusStore</small>
      <h2>Junta-te a uma comunidade de compradores e vendedores.</h2>
      <p>Cria a tua conta em segundos. Sem custos de adesão. Comissão de apenas 2% por venda.</p>
    </aside>
    <section class="ns-auth__panel">
      <div style="max-width:420px;width:100%;margin:0 auto;">
        <span class="ns-eyebrow">Conta</span>
        <h1 style="font-size:2rem;">Criar conta</h1>
        <p style="color:var(--ns-muted);margin-bottom:28px;">Demora menos de 30 segundos.</p>
        <?php if (isset($error)): ?><div class="ns-alert ns-alert--danger"><i class="bi bi-exclamation-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST">
          <div class="ns-field"><label class="ns-label">Nome de utilizador</label>
            <input type="text" name="Username" class="ns-input" required></div>
          <div class="ns-field"><label class="ns-label">Email</label>
            <input type="email" name="Email" class="ns-input" required></div>
          <div class="ns-field"><label class="ns-label">Telemóvel</label>
            <input type="tel" name="Phone_Number" class="ns-input" maxlength="9" pattern="9[0-9]{8}" placeholder="912345678" required></div>
          <div class="ns-field"><label class="ns-label">Palavra-passe</label>
            <input type="password" name="Password" class="ns-input" required></div>
          <button type="submit" name="Register" class="ns-btn ns-btn--primary ns-btn--block ns-btn--lg">Criar conta</button>
        </form>
        <p style="text-align:center;margin-top:28px;color:var(--ns-muted);font-size:14px;">
          Já tens conta? <a href="login.php" style="color:var(--ns-accent);font-weight:600;">Entra</a>
        </p>
      </div>
    </section>
  </div>
</main>
<?php ns_scripts(); ?>
</body></html>
