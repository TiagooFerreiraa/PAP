<?php
session_start();
include '../Connection/connection.php';
require_once '../includes/layout.php';

$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$categoryId = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

$categoryName = 'Todos os produtos';
if ($categoryId > 0) {
  $cs = $connection->prepare("SELECT Name FROM categories WHERE ID = ?");
  $cs->bind_param('i', $categoryId); $cs->execute();
  $cr = $cs->get_result();
  if ($cr && $cr->num_rows > 0) { $r = $cr->fetch_assoc(); $categoryName = $r['Name']; }
  $cs->close();
}

$product = null; $products = []; $notFound = false;
if ($productId > 0) {
  $sql = "SELECT products.*, categories.Name AS Category_Name, users.Username AS Publisher_Name, users.Phone_Number AS Publisher_Phone
          FROM products LEFT JOIN categories ON products.Category_ID = categories.ID
          LEFT JOIN users ON products.Publisher_ID = users.ID WHERE products.ID = ?";
  $stmt = $connection->prepare($sql); $stmt->bind_param('i', $productId); $stmt->execute();
  $product = $stmt->get_result()->fetch_assoc(); $stmt->close();
  if (!$product) $notFound = true;
} else {
  $sql = "SELECT products.*, categories.Name AS Category_Name, users.Username AS Publisher_Name, users.Phone_Number AS Publisher_Phone
          FROM products LEFT JOIN categories ON products.Category_ID = categories.ID
          LEFT JOIN users ON products.Publisher_ID = users.ID";
  if ($categoryId > 0) {
    $sql .= " WHERE products.Category_ID = ? ORDER BY products.ID DESC";
    $stmt = $connection->prepare($sql); $stmt->bind_param('i', $categoryId); $stmt->execute();
    $result = $stmt->get_result(); $stmt->close();
  } else { $sql .= " ORDER BY products.ID DESC"; $result = $connection->query($sql); }
  if ($result && $result->num_rows > 0) while ($row = $result->fetch_assoc()) $products[] = $row;
}
$active = 'shop';
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head($product ? $product['Name'] : $categoryName); ?></head>
<body>
<?php include '../includes/navbar.php'; ?>
<main class="ns-page">
<?php if ($notFound): ?>
  <section class="ns-section"><div class="ns-shell"><div class="ns-empty"><i class="bi bi-search"></i><h3>Produto não encontrado</h3><p>Este produto não está disponível.</p><a href="products.php" class="ns-btn ns-btn--primary" style="margin-top:14px;">Ver loja</a></div></div></section>
<?php elseif ($product):
  $img = ns_image_src($product['Image'] ?? null);
  $stock = intval($product['Stock']);
?>
  <section class="ns-section">
    <div class="ns-shell">
      <a href="products.php" class="ns-btn ns-btn--ghost ns-btn--sm" style="margin-bottom:24px;"><i class="bi bi-arrow-left"></i> Voltar à loja</a>
      <div class="ns-pdp">
        <div class="ns-pdp__media"><img src="<?= $img ?>" alt="<?= htmlspecialchars($product['Name']) ?>"></div>
        <div>
          <div class="ns-pdp__cat"><?= htmlspecialchars($product['Category_Name'] ?? '') ?></div>
          <h1><?= htmlspecialchars($product['Name']) ?></h1>
          <div class="ns-pdp__price">€<?= number_format((float)$product['Price'], 2) ?></div>
          <p class="ns-pdp__desc"><?= nl2br(htmlspecialchars($product['Description'])) ?></p>
          <dl class="ns-pdp__meta">
            <div><dt>Vendedor</dt><dd><?= htmlspecialchars($product['Publisher_Name'] ?? 'Desconhecido') ?></dd></div>
            <div><dt>Contacto</dt><dd><?= htmlspecialchars($product['Publisher_Phone'] ?? 'N/D') ?></dd></div>
            <div><dt>Stock</dt><dd><?= $stock > 0 ? $stock . ' unidades' : '<span style="color:var(--ns-danger)">Esgotado</span>' ?></dd></div>
            <div><dt>Categoria</dt><dd><?= htmlspecialchars($product['Category_Name'] ?? 'Sem categoria') ?></dd></div>
          </dl>
          <?php if ($stock > 0): ?>
          <form method="POST" action="../Cart/add_to_cart.php" class="ns-pdp__buy">
            <input type="hidden" name="product_id" value="<?= intval($product['ID']) ?>">
            <input type="number" name="quantity" value="1" min="1" max="<?= $stock ?>" class="ns-input">
            <button type="submit" class="ns-btn ns-btn--accent ns-btn--lg" style="flex:1;"><i class="bi bi-bag-plus"></i> Adicionar ao carrinho</button>
          </form>
          <?php else: ?><button class="ns-btn ns-btn--ghost ns-btn--block ns-btn--lg" disabled>Indisponível</button><?php endif; ?>
        </div>
      </div>
    </div>
  </section>
<?php else: ?>
  <section class="ns-section">
    <div class="ns-shell">
      <div class="ns-section-head">
        <div><span class="ns-eyebrow">Catálogo</span><h2><?= htmlspecialchars($categoryName) ?></h2><p><?= count($products) ?> produto(s) disponíveis</p></div>
      </div>
      <?php if (!empty($products)): ?>
      <div class="ns-grid">
        <?php foreach ($products as $p): $img = ns_image_src($p['Image'] ?? null); $st = intval($p['Stock']); ?>
          <a class="product-card" href="products.php?id=<?= intval($p['ID']) ?>">
            <div class="product-card__media">
              <div class="product-card__badges">
                <?php if ($st <= 0): ?><span class="ns-chip ns-chip--danger">Esgotado</span>
                <?php elseif ($st < 5): ?><span class="ns-chip ns-chip--accent">Últimas <?= $st ?></span><?php endif; ?>
              </div>
              <img src="<?= $img ?>" alt="<?= htmlspecialchars($p['Name']) ?>" loading="lazy">
            </div>
            <div class="product-card__body">
              <span class="product-card__cat"><?= htmlspecialchars($p['Category_Name'] ?? '') ?></span>
              <span class="product-card__name"><?= htmlspecialchars($p['Name']) ?></span>
              <span class="product-card__seller">por <?= htmlspecialchars($p['Publisher_Name'] ?? 'Anónimo') ?></span>
              <div class="product-card__foot"><span class="product-card__price">€<?= number_format((float)$p['Price'], 2) ?></span>
                <span class="product-card__cta"><i class="bi bi-arrow-right"></i></span></div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
        <div class="ns-empty"><i class="bi bi-bag"></i><h3>Sem produtos nesta categoria</h3><p>Tenta outra categoria ou volta mais tarde.</p></div>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>
</main>
<?php include '../includes/footer.php'; ns_scripts(); ?>
</body></html>
