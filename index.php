<?php
session_start();
include 'Connection/connection.php';
require_once 'includes/layout.php';

if (isset($_SESSION['Is_Admin']) && $_SESSION['Is_Admin'] == 1) {
  header("Location: Admin/UserManagement/users_management.php"); exit();
}

$categories = ns_categories($connection);

$products = [];
$r = $connection->query("SELECT products.*, categories.Name AS Category_Name, users.Username AS Publisher_Name
  FROM products LEFT JOIN categories ON products.Category_ID = categories.ID
  LEFT JOIN users ON products.Publisher_ID = users.ID
  ORDER BY products.ID DESC LIMIT 12");
if ($r) while ($row = $r->fetch_assoc()) $products[] = $row;
$active = 'home';
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Marketplace moderno'); ?></head>
<body>
<?php include 'includes/navbar.php'; ?>

<main class="ns-page">
  <section class="ns-hero">
    <div class="ns-shell">
      <div class="ns-hero__grid">
        <div class="ns-reveal">
          <span class="ns-eyebrow">Marketplace · Edição 2026</span>
          <h1>Compra e vende com <em>estilo</em>.</h1>
          <p class="ns-hero__sub">Produtos curados de pessoas reais. Pagamento simulado por MBWay, entrega organizada por vendedor. Tudo num só lugar — sem ruído.</p>
          <div class="ns-hero__cta">
            <a class="ns-btn ns-btn--primary ns-btn--lg" href="#produtos">Explorar loja</a>
            <a class="ns-btn ns-btn--ghost ns-btn--lg" href="<?= isset($_SESSION['user']) ? 'Home/sell_product.php' : 'Authentication/register.php' ?>">Começar a vender</a>
          </div>
          <div class="ns-hero__stats">
            <div class="ns-hero__stat"><strong><?= count($categories) ?></strong><span>Categorias</span></div>
            <div class="ns-hero__stat"><strong>2%</strong><span>Comissão</span></div>
            <div class="ns-hero__stat"><strong>24/7</strong><span>Disponível</span></div>
          </div>
        </div>
        <div class="ns-hero__visual ns-reveal">
          <div class="ns-hero__tag"><small>Em destaque</small>Edição limitada · Novos vendedores todas as semanas.</div>
        </div>
      </div>
    </div>
  </section>

  <section class="ns-section" id="categorias">
    <div class="ns-shell">
      <div class="ns-section-head">
        <div><span class="ns-eyebrow">Catálogo</span><h2>Explora por categoria</h2></div>
        <a href="Home/products.php" class="ns-btn ns-btn--ghost ns-btn--sm">Ver tudo →</a>
      </div>
      <div class="ns-cats ns-reveal">
        <?php foreach ($categories as $cat): ?>
          <a class="ns-cat" href="Home/products.php?category_id=<?= intval($cat['id']) ?>">
            <i class="bi <?= htmlspecialchars($cat['Icon']) ?>"></i>
            <span><?= htmlspecialchars($cat['name']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="ns-section" id="produtos">
    <div class="ns-shell">
      <div class="ns-section-head">
        <div><span class="ns-eyebrow">Recém-chegados</span><h2>Produtos em destaque</h2><p>Os mais recentes adicionados pela comunidade.</p></div>
        <a href="Home/products.php" class="ns-btn ns-btn--ghost ns-btn--sm">Ver todos →</a>
      </div>
      <?php if (empty($products)): ?>
        <div class="ns-empty"><i class="bi bi-box-seam"></i><h3>Sem produtos ainda</h3><p>Volta em breve ou sê o primeiro a publicar.</p></div>
      <?php else: ?>
        <div class="ns-grid ns-reveal">
          <?php foreach ($products as $p):
            $img = ns_image_src($p['Image'] ?? null, 'Images/logoo.png');
            $stock = intval($p['Stock'] ?? 0);
          ?>
            <a class="product-card" href="Home/products.php?id=<?= intval($p['ID']) ?>">
              <div class="product-card__media">
                <div class="product-card__badges">
                  <?php if ($stock <= 0): ?><span class="ns-chip ns-chip--danger">Esgotado</span>
                  <?php elseif ($stock < 5): ?><span class="ns-chip ns-chip--accent">Últimas <?= $stock ?></span><?php endif; ?>
                </div>
                <img src="<?= $img ?>" alt="<?= htmlspecialchars($p['Name']) ?>" loading="lazy">
              </div>
              <div class="product-card__body">
                <span class="product-card__cat"><?= htmlspecialchars($p['Category_Name'] ?? 'Sem categoria') ?></span>
                <span class="product-card__name"><?= htmlspecialchars($p['Name']) ?></span>
                <span class="product-card__seller">por <?= htmlspecialchars($p['Publisher_Name'] ?? 'Anónimo') ?></span>
                <div class="product-card__foot">
                  <span class="product-card__price">€<?= number_format((float)$p['Price'], 2) ?></span>
                  <span class="product-card__cta" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ns_scripts(); ?>
</body></html>
