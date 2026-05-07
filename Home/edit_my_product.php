<?php
session_start();
include '../Connection/connection.php';
require_once '../includes/layout.php';
if (!isset($_SESSION['user'])) { header('Location: ../Authentication/login.php'); exit(); }
$userId = intval($_SESSION['user_id']); $message=''; $error='';
if (!isset($_GET['id'])) { header('Location: my_products.php'); exit(); }
$productId = intval($_GET['id']);
$s = $connection->prepare('SELECT * FROM products WHERE ID = ? AND Publisher_ID = ?');
$s->bind_param('ii', $productId, $userId); $s->execute();
$product = $s->get_result()->fetch_assoc(); $s->close();
if (!$product) { header('Location: my_products.php'); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name=trim($_POST['Name']??''); $description=trim($_POST['Description']??'');
  $price=floatval($_POST['Price']??0); $stock=intval($_POST['Stock']??0);
  if ($name==='' || $description==='') $error='Nome e descrição obrigatórios.';
  elseif ($price<=0) $error='Preço inválido.';
  elseif ($stock<0) $error='Stock inválido.';
  else {
    $imageDataUrl = null;
    if (isset($_FILES['Image']) && $_FILES['Image']['error']===UPLOAD_ERR_OK) {
      $d = file_get_contents($_FILES['Image']['tmp_name']);
      $f = finfo_open(FILEINFO_MIME_TYPE); $m = finfo_file($f, $_FILES['Image']['tmp_name']); finfo_close($f);
      $imageDataUrl = 'data:' . $m . ';base64,' . base64_encode($d);
    }
    if ($imageDataUrl !== null) {
      $s = $connection->prepare('UPDATE products SET Name=?, Description=?, Price=?, Stock=?, Image=? WHERE ID=? AND Publisher_ID=?');
      $s->bind_param('ssdissii', $name, $description, $price, $stock, $imageDataUrl, $productId, $userId);
    } else {
      $s = $connection->prepare('UPDATE products SET Name=?, Description=?, Price=?, Stock=? WHERE ID=? AND Publisher_ID=?');
      $s->bind_param('ssdiii', $name, $description, $price, $stock, $productId, $userId);
    }
    if ($s->execute()) { $message='Produto atualizado.'; $s->close();
      $s = $connection->prepare('SELECT * FROM products WHERE ID = ? AND Publisher_ID = ?');
      $s->bind_param('ii', $productId, $userId); $s->execute();
      $product = $s->get_result()->fetch_assoc(); $s->close();
    } else { $error='Falha ao atualizar.'; $s->close(); }
  }
}
$currentImage = ns_image_src($product['Image'] ?? null);
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Editar produto'); ?></head>
<body>
<?php include '../includes/navbar.php'; ?>
<main class="ns-page"><section class="ns-section"><div class="ns-shell-sm">
  <span class="ns-eyebrow">Editar</span><h1>Editar produto</h1>
  <?php if ($message): ?><div class="ns-alert ns-alert--success"><i class="bi bi-check-circle"></i><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="ns-alert ns-alert--danger"><i class="bi bi-exclamation-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <div class="ns-form-card">
    <form method="POST" enctype="multipart/form-data">
      <div class="ns-field"><label class="ns-label">Nome</label><input class="ns-input" name="Name" value="<?= htmlspecialchars($product['Name']) ?>" required></div>
      <div class="ns-field"><label class="ns-label">Descrição</label><textarea class="ns-textarea" name="Description" required><?= htmlspecialchars($product['Description']) ?></textarea></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
        <div class="ns-field"><label class="ns-label">Preço (€)</label><input type="number" class="ns-input" name="Price" min="0.01" step="0.01" value="<?= htmlspecialchars($product['Price']) ?>" required></div>
        <div class="ns-field"><label class="ns-label">Stock</label><input type="number" class="ns-input" name="Stock" min="0" value="<?= htmlspecialchars($product['Stock']) ?>" required></div>
      </div>
      <div class="ns-field"><label class="ns-label">Imagem atual</label><img src="<?= $currentImage ?>" style="max-width:240px;border-radius:12px;border:1px solid var(--ns-line);"></div>
      <div class="ns-field"><label class="ns-label">Mudar imagem (opcional)</label><input type="file" class="ns-input" name="Image" accept="image/*"></div>
      <div style="display:flex;gap:10px;"><button class="ns-btn ns-btn--primary">Atualizar produto</button>
        <a href="my_products.php" class="ns-btn ns-btn--ghost">Voltar</a></div>
    </form>
  </div>
</div></section></main>
<?php include '../includes/footer.php'; ns_scripts(); ?>
</body></html>
