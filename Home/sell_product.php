<?php
session_start();
include '../Connection/connection.php';
require_once '../includes/layout.php';
if (!isset($_SESSION['user'])) { header("Location: ../Authentication/login.php"); exit(); }
$cat_result = $connection->query("SELECT ID, Name FROM categories ORDER BY Name");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $category_id = intval($_POST['Category_ID']); $name = trim($_POST['Name']);
  $description = trim($_POST['Description']); $price = floatval($_POST['Price']);
  $stock = intval($_POST['Stock']); $publisher_id = intval($_SESSION['user_id']);
  if (!isset($_FILES['Image']) || $_FILES['Image']['error'] !== UPLOAD_ERR_OK) $error = 'Carregue uma imagem.';
  else {
    $imageData = file_get_contents($_FILES['Image']['tmp_name']);
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $_FILES['Image']['tmp_name']); finfo_close($finfo);
    $imageDataUrl = 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
    $stmt = mysqli_prepare($connection, "INSERT INTO products (Category_ID, Publisher_ID, Name, Description, Price, Stock, Image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iissdis", $category_id, $publisher_id, $name, $description, $price, $stock, $imageDataUrl);
    if (!mysqli_stmt_execute($stmt)) $error = "Erro ao criar produto.";
    else { mysqli_stmt_close($stmt); header("Location: my_products.php"); exit(); }
  }
}
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Vender produto'); ?></head>
<body>
<?php include '../includes/navbar.php'; ?>
<main class="ns-page">
  <section class="ns-section"><div class="ns-shell-sm">
    <span class="ns-eyebrow">Publicar</span><h1>Vender um produto</h1>
    <p style="color:var(--ns-muted);">Adiciona um novo produto à loja. Recebe 98% do valor da venda.</p>
    <?php if (!empty($error)): ?><div class="ns-alert ns-alert--danger"><i class="bi bi-exclamation-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <div class="ns-form-card">
      <form method="POST" enctype="multipart/form-data">
        <div class="ns-field"><label class="ns-label">Categoria</label>
          <select class="ns-select" name="Category_ID" required>
            <?php while ($cat = $cat_result->fetch_assoc()): ?><option value="<?= $cat['ID'] ?>"><?= htmlspecialchars($cat['Name']) ?></option><?php endwhile; ?>
          </select></div>
        <div class="ns-field"><label class="ns-label">Nome do produto</label><input type="text" name="Name" class="ns-input" required></div>
        <div class="ns-field"><label class="ns-label">Descrição</label><textarea name="Description" class="ns-textarea" required></textarea></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
          <div class="ns-field"><label class="ns-label">Preço (€)</label><input type="number" name="Price" class="ns-input" min="0.01" step="0.01" required></div>
          <div class="ns-field"><label class="ns-label">Stock</label><input type="number" name="Stock" class="ns-input" min="0" step="1" required></div>
        </div>
        <div class="ns-field"><label class="ns-label">Imagem</label><input type="file" name="Image" class="ns-input" accept="image/*" required></div>
        <div style="display:flex;gap:10px;"><button class="ns-btn ns-btn--accent ns-btn--lg">Publicar produto</button>
          <a href="../index.php" class="ns-btn ns-btn--ghost">Cancelar</a></div>
      </form>
    </div>
  </div></section>
</main>
<?php include '../includes/footer.php'; ns_scripts(); ?>
</body></html>
