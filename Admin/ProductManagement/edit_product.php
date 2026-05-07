<?php
session_start(); include '../../Connection/connection.php'; require_once '../../includes/layout.php';
if (!isset($_SESSION['user'])) { header("Location: ../../Authentication/login.php"); exit(); }
if ($_SERVER["REQUEST_METHOD"]=="POST") {
  $id=intval($_POST['id']); $name=$_POST['Name']; $desc=$_POST['Description'];
  $price=$_POST['Price']; $stock=$_POST['Stock']; $img=null;
  if (isset($_FILES['Image']) && $_FILES['Image']['error']===UPLOAD_ERR_OK) {
    $d=file_get_contents($_FILES['Image']['tmp_name']);
    $f=finfo_open(FILEINFO_MIME_TYPE); $m=finfo_file($f,$_FILES['Image']['tmp_name']); finfo_close($f);
    $img='data:'.$m.';base64,'.base64_encode($d);
  }
  if ($img!==null) { $stmt=mysqli_prepare($connection,"UPDATE products SET Name=?, Description=?, Price=?, Stock=?, Image=? WHERE ID=?");
    mysqli_stmt_bind_param($stmt,"ssdiss",$name,$desc,$price,$stock,$img,$id);
  } else { $stmt=mysqli_prepare($connection,"UPDATE products SET Name=?, Description=?, Price=?, Stock=? WHERE ID=?");
    mysqli_stmt_bind_param($stmt,"ssssi",$name,$desc,$price,$stock,$id); }
  if (!mysqli_stmt_execute($stmt)) die("Error: " . mysqli_error($connection));
  mysqli_stmt_close($stmt); header("Location: products_management.php"); exit();
}
if (!isset($_GET['id'])) { header("Location: products_management.php"); exit(); }
$id=intval($_GET['id']);
$product = mysqli_fetch_assoc(mysqli_query($connection,"SELECT * FROM products WHERE ID = $id"));
$cur = ns_image_src($product['Image']??null,'../../Images/logoo.png');
$admin_active='products';
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Editar produto'); ?></head>
<body class="admin-body"><div class="admin-shell">
<?php include '../includes/admin_navbar.php'; ?>
<main class="admin-main">
  <div class="admin-head"><div><h1>Editar produto</h1><p>#<?= $product['ID'] ?></p></div></div>
  <div class="ns-form-card" style="max-width:720px;">
    <form method="POST" enctype="multipart/form-data"><input type="hidden" name="id" value="<?= $product['ID'] ?>">
      <div class="ns-field"><label class="ns-label">Nome</label><input name="Name" class="ns-input" value="<?= htmlspecialchars($product['Name']) ?>" required></div>
      <div class="ns-field"><label class="ns-label">Descrição</label><textarea name="Description" class="ns-textarea" required><?= htmlspecialchars($product['Description']) ?></textarea></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
        <div class="ns-field"><label class="ns-label">Preço (€)</label><input type="number" name="Price" class="ns-input" value="<?= htmlspecialchars($product['Price']) ?>" required></div>
        <div class="ns-field"><label class="ns-label">Stock</label><input type="number" name="Stock" class="ns-input" value="<?= htmlspecialchars($product['Stock']) ?>" required></div>
      </div>
      <div class="ns-field"><label class="ns-label">Imagem atual</label><img src="<?= $cur ?>" style="max-width:160px;border-radius:10px;border:1px solid var(--ns-line);"></div>
      <div class="ns-field"><label class="ns-label">Mudar imagem</label><input type="file" name="Image" class="ns-input" accept="image/*"></div>
      <div style="display:flex;gap:10px;"><button class="ns-btn ns-btn--primary">Atualizar</button>
        <a href="products_management.php" class="ns-btn ns-btn--ghost">Cancelar</a></div>
    </form>
  </div>
</main></div>
<?php ns_scripts(); ?></body></html>
