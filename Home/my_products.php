<?php
session_start();
include '../Connection/connection.php';
require_once '../includes/layout.php';
if (!isset($_SESSION['user'])) { header('Location: ../Authentication/login.php'); exit(); }
$userId = intval($_SESSION['user_id']); $message=''; $error='';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
  $deleteId = intval($_POST['delete_id']);
  $s = $connection->prepare('SELECT ID FROM products WHERE ID = ? AND Publisher_ID = ?');
  $s->bind_param('ii', $deleteId, $userId); $s->execute(); $s->store_result();
  if ($s->num_rows === 0) $error = 'Produto não encontrado.';
  else { $s->close(); $connection->begin_transaction();
    $d = $connection->prepare('DELETE FROM cart_items WHERE Product_ID = ?'); $d->bind_param('i', $deleteId); $d->execute(); $d->close();
    $d = $connection->prepare('DELETE FROM products WHERE ID = ?'); $d->bind_param('i', $deleteId);
    if ($d->execute()) { $message = 'Produto removido.'; $connection->commit(); } else { $connection->rollback(); $error='Falha.'; } $d->close();
  }
}

$products = [];
$s = $connection->prepare("SELECT products.*, categories.Name AS Category_Name FROM products LEFT JOIN categories ON products.Category_ID = categories.ID WHERE products.Publisher_ID = ? ORDER BY products.ID DESC");
$s->bind_param('i', $userId); $s->execute();
$r = $s->get_result(); while ($row = $r->fetch_assoc()) $products[] = $row; $s->close();
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Meus produtos'); ?></head>
<body>
<?php include '../includes/navbar.php'; ?>
<main class="ns-page">
  <section class="ns-section"><div class="ns-shell">
    <div class="ns-section-head">
      <div><span class="ns-eyebrow">Vendedor</span><h1>Meus produtos</h1><p>Gere os teus anúncios.</p></div>
      <a href="sell_product.php" class="ns-btn ns-btn--accent"><i class="bi bi-plus-lg"></i> Novo produto</a>
    </div>
    <?php if ($message): ?><div class="ns-alert ns-alert--success"><i class="bi bi-check-circle"></i><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="ns-alert ns-alert--danger"><i class="bi bi-exclamation-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (!empty($products)): ?>
    <div class="ns-grid">
      <?php foreach ($products as $p): $img = ns_image_src($p['Image'] ?? null); ?>
        <div class="product-card">
          <div class="product-card__media"><img src="<?= $img ?>" alt="" loading="lazy"></div>
          <div class="product-card__body">
            <span class="product-card__cat"><?= htmlspecialchars($p['Category_Name'] ?? 'Sem categoria') ?></span>
            <span class="product-card__name"><?= htmlspecialchars($p['Name']) ?></span>
            <span class="product-card__seller">Stock: <?= intval($p['Stock']) ?></span>
            <div class="product-card__foot"><span class="product-card__price">€<?= number_format((float)$p['Price'], 2) ?></span></div>
            <div style="display:flex;gap:8px;margin-top:10px;">
              <a href="edit_my_product.php?id=<?= intval($p['ID']) ?>" class="ns-btn ns-btn--ghost ns-btn--sm" style="flex:1;">Editar</a>
              <form method="POST" onsubmit="return confirm('Apagar este produto?');" style="flex:1;">
                <input type="hidden" name="delete_id" value="<?= intval($p['ID']) ?>">
                <button class="ns-btn ns-btn--danger ns-btn--sm ns-btn--block">Apagar</button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <div class="ns-empty"><i class="bi bi-box-seam"></i><h3>Ainda não tens produtos</h3><p>Publica o teu primeiro anúncio.</p>
        <a href="sell_product.php" class="ns-btn ns-btn--accent" style="margin-top:14px;">Publicar produto</a></div>
    <?php endif; ?>
  </div></section>
</main>
<?php include '../includes/footer.php'; ns_scripts(); ?>
</body></html>
