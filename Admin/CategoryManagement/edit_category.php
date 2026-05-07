<?php
session_start(); include '../../Connection/connection.php'; require_once '../../includes/layout.php';
if (!isset($_SESSION['user'])) { header("Location: ../../Authentication/login.php"); exit(); }
if ($_SERVER["REQUEST_METHOD"]=="POST") {
  $id=intval($_POST['id']);
  $stmt=mysqli_prepare($connection,"UPDATE categories SET Name=?, Description=? WHERE ID=?");
  mysqli_stmt_bind_param($stmt,"ssi",$_POST['Name'],$_POST['Description'],$id);
  if (!mysqli_stmt_execute($stmt)) die("Error: " . mysqli_error($connection));
  mysqli_stmt_close($stmt); header("Location: categories_management.php"); exit();
}
if (!isset($_GET['id'])) { header("Location: categories_management.php"); exit(); }
$id=intval($_GET['id']);
$cat = mysqli_fetch_assoc(mysqli_query($connection,"SELECT * FROM categories WHERE ID = $id"));
$admin_active='categories';
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Editar categoria'); ?></head>
<body class="admin-body"><div class="admin-shell">
<?php include '../includes/admin_navbar.php'; ?>
<main class="admin-main">
  <div class="admin-head"><div><h1>Editar categoria</h1><p>#<?= $cat['ID'] ?></p></div></div>
  <div class="ns-form-card" style="max-width:640px;">
    <form method="POST"><input type="hidden" name="id" value="<?= $cat['ID'] ?>">
      <div class="ns-field"><label class="ns-label">Nome</label><input name="Name" class="ns-input" value="<?= htmlspecialchars($cat['Name']) ?>" required></div>
      <div class="ns-field"><label class="ns-label">Descrição</label><textarea name="Description" class="ns-textarea" required><?= htmlspecialchars($cat['Description']) ?></textarea></div>
      <div style="display:flex;gap:10px;"><button class="ns-btn ns-btn--primary">Atualizar</button>
        <a href="categories_management.php" class="ns-btn ns-btn--ghost">Cancelar</a></div>
    </form>
  </div>
</main></div>
<?php ns_scripts(); ?></body></html>
