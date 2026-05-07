<?php
session_start(); include '../../Connection/connection.php'; require_once '../../includes/layout.php';
if (!isset($_SESSION['user'])) { header("Location: ../../Authentication/login.php"); exit(); }
if ($_SERVER["REQUEST_METHOD"]=="POST") {
  $stmt=mysqli_prepare($connection,"INSERT INTO categories (Name, Description) VALUES (?,?)");
  mysqli_stmt_bind_param($stmt,"ss",$_POST['Name'],$_POST['Description']);
  if (!mysqli_stmt_execute($stmt)) die("Error: " . mysqli_error($connection));
  mysqli_stmt_close($stmt); header("Location: categories_management.php"); exit();
}
$admin_active='categories';
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Adicionar categoria'); ?></head>
<body class="admin-body"><div class="admin-shell">
<?php include '../includes/admin_navbar.php'; ?>
<main class="admin-main">
  <div class="admin-head"><div><h1>Adicionar categoria</h1></div></div>
  <div class="ns-form-card" style="max-width:640px;">
    <form method="POST">
      <div class="ns-field"><label class="ns-label">Nome</label><input name="Name" class="ns-input" required></div>
      <div class="ns-field"><label class="ns-label">Descrição</label><textarea name="Description" class="ns-textarea" required></textarea></div>
      <div style="display:flex;gap:10px;"><button class="ns-btn ns-btn--primary">Criar categoria</button>
        <a href="categories_management.php" class="ns-btn ns-btn--ghost">Cancelar</a></div>
    </form>
  </div>
</main></div>
<?php ns_scripts(); ?></body></html>
