<?php
session_start(); include '../../Connection/connection.php'; require_once '../../includes/layout.php';
if (!isset($_SESSION['user'])) { header("Location: ../../Authentication/login.php"); exit(); }
if (!isset($_SESSION['Is_Admin']) || $_SESSION['Is_Admin']!=1) { header("Location: ../../index.php"); exit(); }
$cat_result = mysqli_query($connection, "SELECT ID, Name FROM categories ORDER BY Name");
if ($_SERVER["REQUEST_METHOD"]=="POST") {
  $cid=$_POST['Category_ID']; $name=$_POST['Name']; $desc=$_POST['Description'];
  $price=$_POST['Price']; $stock=$_POST['Stock']; $pid=$_SESSION['user_id'];
  $d=file_get_contents($_FILES['Image']['tmp_name']);
  $f=finfo_open(FILEINFO_MIME_TYPE); $m=finfo_file($f,$_FILES['Image']['tmp_name']); finfo_close($f);
  $img='data:'.$m.';base64,'.base64_encode($d);
  $stmt=mysqli_prepare($connection,"INSERT INTO products (Category_ID, Name, Description, Price, Stock, Image, Publisher_ID) VALUES (?,?,?,?,?,?,?)");
  mysqli_stmt_bind_param($stmt,"issdisi",$cid,$name,$desc,$price,$stock,$img,$pid);
  if (!mysqli_stmt_execute($stmt)) die("Error: " . mysqli_error($connection));
  mysqli_stmt_close($stmt); header("Location: products_management.php"); exit();
}
$admin_active='products';
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Adicionar produto'); ?></head>
<body class="admin-body"><div class="admin-shell">
<?php include '../includes/admin_navbar.php'; ?>
<main class="admin-main">
  <div class="admin-head"><div><h1>Adicionar produto</h1></div></div>
  <div class="ns-form-card" style="max-width:720px;">
    <form method="POST" enctype="multipart/form-data">
      <div class="ns-field"><label class="ns-label">Categoria</label>
        <select name="Category_ID" class="ns-select"><?php while($c=mysqli_fetch_assoc($cat_result)): ?>
          <option value="<?= $c['ID'] ?>"><?= htmlspecialchars($c['Name']) ?></option><?php endwhile; ?></select></div>
      <div class="ns-field"><label class="ns-label">Nome</label><input name="Name" class="ns-input" required></div>
      <div class="ns-field"><label class="ns-label">Descrição</label><textarea name="Description" class="ns-textarea" required></textarea></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
        <div class="ns-field"><label class="ns-label">Preço (€)</label><input type="number" name="Price" class="ns-input" step="0.01" required></div>
        <div class="ns-field"><label class="ns-label">Stock</label><input type="number" name="Stock" class="ns-input" required></div>
      </div>
      <div class="ns-field"><label class="ns-label">Imagem</label><input type="file" name="Image" class="ns-input" accept="image/*" required></div>
      <div style="display:flex;gap:10px;"><button class="ns-btn ns-btn--primary">Criar produto</button>
        <a href="products_management.php" class="ns-btn ns-btn--ghost">Cancelar</a></div>
    </form>
  </div>
</main></div>
<?php ns_scripts(); ?></body></html>
