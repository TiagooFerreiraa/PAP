<?php
session_start();
include '../Connection/connection.php';
require_once '../includes/layout.php';
if (!isset($_SESSION['user'])) { header('Location: ../Authentication/login.php'); exit(); }
$userId = intval($_SESSION['user_id']); $balance = 0; $message=''; $error='';
$s = $connection->prepare('SELECT Balance FROM users WHERE ID = ?');
$s->bind_param('i', $userId); $s->execute();
if ($row = $s->get_result()->fetch_assoc()) $balance = floatval($row['Balance']); $s->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['withdraw'])) {
  $amount = floatval($_POST['amount']);
  if ($amount <= 0) $error='Valor inválido.';
  elseif ($amount > $balance) $error='Saldo insuficiente.';
  else {
    $newBalance = $balance - $amount;
    $s = $connection->prepare('UPDATE users SET Balance = ? WHERE ID = ?');
    $s->bind_param('di', $newBalance, $userId);
    if ($s->execute()) { $message = 'Saque simulado: €'.number_format($amount,2).'. Novo saldo: €'.number_format($newBalance,2); $balance=$newBalance; }
    else $error='Falha ao processar.';
    $s->close();
  }
}
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Saque'); ?></head>
<body>
<?php include '../includes/navbar.php'; ?>
<main class="ns-page"><section class="ns-section"><div class="ns-shell-sm">
  <span class="ns-eyebrow">Conta</span><h1>Levantar saldo</h1>
  <div class="ns-card" style="margin:24px 0 28px;">
    <div style="font-size:12px;color:var(--ns-muted);text-transform:uppercase;letter-spacing:.08em;">Saldo disponível</div>
    <div style="font-family:var(--ns-font-display);font-size:36px;font-weight:600;">€<?= number_format($balance, 2) ?></div>
  </div>
  <?php if ($message): ?><div class="ns-alert ns-alert--success"><i class="bi bi-check-circle"></i><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="ns-alert ns-alert--danger"><i class="bi bi-exclamation-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <div class="ns-form-card">
    <form method="POST">
      <div class="ns-field"><label class="ns-label">Valor a levantar (€)</label>
        <input type="number" step="0.01" min="0.01" max="<?= $balance ?>" class="ns-input" name="amount" required></div>
      <div style="display:flex;gap:10px;"><button name="withdraw" class="ns-btn ns-btn--accent">Confirmar saque</button>
        <a href="profile.php" class="ns-btn ns-btn--ghost">Voltar ao perfil</a></div>
    </form>
  </div>
</div></section></main>
<?php include '../includes/footer.php'; ns_scripts(); ?>
</body></html>
