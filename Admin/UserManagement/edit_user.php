<?php
session_start(); include '../../Connection/connection.php'; require_once '../../includes/layout.php';
if (!isset($_SESSION['user'])) { header("Location: ../../Authentication/login.php"); exit(); }
if ($_SERVER["REQUEST_METHOD"]=="POST") {
  $id=intval($_POST['id']); $username=$_POST['Username']; $email=$_POST['Email'];
  $phone=$_POST['Phone_Number']??null; $admin=isset($_POST['Is_Admin'])?1:0;
  $stmt=mysqli_prepare($connection,"UPDATE users SET Username=?, Email=?, Phone_Number=?, Is_Admin=? WHERE ID=?");
  mysqli_stmt_bind_param($stmt,"sssii",$username,$email,$phone,$admin,$id);
  if (!mysqli_stmt_execute($stmt)) die("Error: " . mysqli_error($connection));
  mysqli_stmt_close($stmt); header("Location: users_management.php"); exit();
}
if (!isset($_GET['id'])) { header("Location: users_management.php"); exit(); }
$id=intval($_GET['id']);
$user = mysqli_fetch_assoc(mysqli_query($connection, "SELECT * FROM users WHERE ID = $id"));
$admin_active='users';
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Editar utilizador'); ?></head>
<body class="admin-body"><div class="admin-shell">
<?php include '../includes/admin_navbar.php'; ?>
<main class="admin-main">
  <div class="admin-head"><div><h1>Editar utilizador</h1><p>#<?= htmlspecialchars($user['ID']) ?></p></div></div>
  <div class="ns-form-card" style="max-width:640px;">
    <form method="POST"><input type="hidden" name="id" value="<?= $user['ID'] ?>">
      <div class="ns-field"><label class="ns-label">Username</label><input name="Username" class="ns-input" value="<?= htmlspecialchars($user['Username']) ?>" required></div>
      <div class="ns-field"><label class="ns-label">Email</label><input type="email" name="Email" class="ns-input" value="<?= htmlspecialchars($user['Email']) ?>" required></div>
      <div class="ns-field"><label class="ns-label">Telemóvel</label><input name="Phone_Number" class="ns-input" value="<?= htmlspecialchars($user['Phone_Number']??'') ?>" maxlength="9" pattern="9[0-9]{8}"></div>
      <label class="ns-check" style="margin-bottom:18px;"><input type="checkbox" name="Is_Admin" <?= $user['Is_Admin']?'checked':'' ?>> Administrador</label>
      <div style="display:flex;gap:10px;"><button class="ns-btn ns-btn--primary">Atualizar</button>
        <a href="users_management.php" class="ns-btn ns-btn--ghost">Cancelar</a></div>
    </form>
  </div>
</main></div>
<?php ns_scripts(); ?></body></html>
