<?php
session_start(); include '../../Connection/connection.php'; require_once '../../includes/layout.php';
if (!isset($_SESSION['user'])) { header("Location: ../../Authentication/login.php"); exit(); }
if ($_SERVER["REQUEST_METHOD"]=="POST") {
  $email=$_POST['Email']; $username=$_POST['Username']; $phone=$_POST['Phone_Number']??null;
  $pwd=password_hash($_POST['Password'], PASSWORD_DEFAULT); $admin=isset($_POST['Is_Admin'])?1:0;
  $stmt=mysqli_prepare($connection,"INSERT INTO users (Email, Username, Phone_Number, Password, Is_Admin) VALUES (?,?,?,?,?)");
  mysqli_stmt_bind_param($stmt,"ssssi",$email,$username,$phone,$pwd,$admin);
  if (!mysqli_stmt_execute($stmt)) die("Error: " . mysqli_error($connection));
  mysqli_stmt_close($stmt); header("Location: users_management.php"); exit();
}
$admin_active='users';
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Adicionar utilizador'); ?></head>
<body class="admin-body"><div class="admin-shell">
<?php include '../includes/admin_navbar.php'; ?>
<main class="admin-main">
  <div class="admin-head"><div><h1>Adicionar utilizador</h1><p>Cria uma nova conta no sistema.</p></div></div>
  <div class="ns-form-card" style="max-width:640px;">
    <form method="POST">
      <div class="ns-field"><label class="ns-label">Email</label><input type="email" name="Email" class="ns-input" required></div>
      <div class="ns-field"><label class="ns-label">Username</label><input name="Username" class="ns-input" required></div>
      <div class="ns-field"><label class="ns-label">Telemóvel</label><input name="Phone_Number" class="ns-input" maxlength="9" pattern="9[0-9]{8}"></div>
      <div class="ns-field"><label class="ns-label">Palavra-passe</label><input type="password" name="Password" class="ns-input" required></div>
      <label class="ns-check" style="margin-bottom:18px;"><input type="checkbox" name="Is_Admin"> Conta de administrador</label>
      <div style="display:flex;gap:10px;"><button class="ns-btn ns-btn--primary">Criar utilizador</button>
        <a href="users_management.php" class="ns-btn ns-btn--ghost">Cancelar</a></div>
    </form>
  </div>
</main></div>
<?php ns_scripts(); ?></body></html>
