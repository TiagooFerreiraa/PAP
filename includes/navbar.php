<?php
// Espera $connection (da página) e uma chave $active opcional.
$base = ns_base();
$cats = ns_categories($connection);
$cartCount = ns_cart_count($connection);
$active = $active ?? '';
$user = $_SESSION['user'] ?? null;
?>
<header class="ns-nav" role="banner">
  <div class="ns-nav__inner">
    <a class="ns-brand" href="<?= $base ?>index.php">
      <span class="ns-brand__dot"></span>NovusStore
    </a>

    <nav class="ns-nav__links" aria-label="Principal">
      <a class="ns-nav__link <?= $active==='home'?'is-active':'' ?>" href="<?= $base ?>index.php">Início</a>
      <div class="ns-menu">
        <a href="#" class="ns-nav__link ns-nav__link--has-menu" data-ns-menu>Categorias</a>
        <div class="ns-menu__panel ns-megamenu" role="menu">
          <?php foreach ($cats as $c): ?>
            <a class="ns-menu__item" href="<?= $base ?>Home/products.php?category_id=<?= intval($c['id']) ?>">
              <i class="bi <?= htmlspecialchars($c['Icon']) ?>"></i> <?= htmlspecialchars($c['name']) ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
      <a class="ns-nav__link <?= $active==='shop'?'is-active':'' ?>" href="<?= $base ?>Home/products.php">Loja</a>
      <?php if ($user): ?>
        <a class="ns-nav__link <?= $active==='sell'?'is-active':'' ?>" href="<?= $base ?>Home/sell_product.php">Vender</a>
      <?php endif; ?>
    </nav>

    <div class="ns-nav__spacer"></div>

    <div class="ns-nav__actions">
      <?php if ($user): ?>
        <a class="ns-icon-btn" href="<?= $base ?>Cart/cart.php" aria-label="Carrinho">
          <i class="bi bi-bag"></i>
          <?php if ($cartCount > 0): ?><span class="ns-cart-badge"><?= $cartCount ?></span><?php endif; ?>
        </a>
        <div class="ns-menu">
          <button class="ns-icon-btn" data-ns-menu aria-label="Conta"><i class="bi bi-person"></i></button>
          <div class="ns-menu__panel" role="menu">
            <div style="padding:10px 12px 6px;font-size:12px;color:var(--ns-muted);">Olá, <strong style="color:var(--ns-ink)"><?= htmlspecialchars($user) ?></strong></div>
            <div class="ns-menu__divider"></div>
            <a class="ns-menu__item" href="<?= $base ?>Home/profile.php"><i class="bi bi-person"></i> Perfil</a>
            <a class="ns-menu__item" href="<?= $base ?>Home/my_products.php"><i class="bi bi-box-seam"></i> Meus Produtos</a>
            <a class="ns-menu__item" href="<?= $base ?>Home/withdraw.php"><i class="bi bi-wallet2"></i> Saldo & Saques</a>
            <div class="ns-menu__divider"></div>
            <a class="ns-menu__item" href="<?= $base ?>Authentication/logout.php"><i class="bi bi-box-arrow-right"></i> Terminar sessão</a>
          </div>
        </div>
      <?php else: ?>
        <a class="ns-btn ns-btn--ghost ns-btn--sm" href="<?= $base ?>Authentication/login.php">Entrar</a>
        <a class="ns-btn ns-btn--primary ns-btn--sm" href="<?= $base ?>Authentication/register.php">Registar</a>
      <?php endif; ?>
      <button class="ns-nav__toggle" data-ns-mobile-toggle aria-label="Menu"><i class="bi bi-list" style="font-size:22px"></i></button>
    </div>
  </div>

  <div class="ns-mobile" data-ns-mobile>
    <a href="<?= $base ?>index.php">Início</a>
    <a href="<?= $base ?>Home/products.php">Loja</a>
    <div class="ns-mobile__group-title">Categorias</div>
    <?php foreach ($cats as $c): ?>
      <a href="<?= $base ?>Home/products.php?category_id=<?= intval($c['id']) ?>"><i class="bi <?= htmlspecialchars($c['Icon']) ?>"></i> <?= htmlspecialchars($c['name']) ?></a>
    <?php endforeach; ?>
    <?php if ($user): ?>
      <div class="ns-mobile__group-title">Conta</div>
      <a href="<?= $base ?>Cart/cart.php">Carrinho (<?= $cartCount ?>)</a>
      <a href="<?= $base ?>Home/sell_product.php">Vender</a>
      <a href="<?= $base ?>Home/profile.php">Perfil</a>
      <a href="<?= $base ?>Home/my_products.php">Meus Produtos</a>
      <a href="<?= $base ?>Home/withdraw.php">Saldo & Saques</a>
      <a href="<?= $base ?>Authentication/logout.php">Terminar sessão</a>
    <?php else: ?>
      <div class="ns-mobile__group-title">Conta</div>
      <a href="<?= $base ?>Authentication/login.php">Entrar</a>
      <a href="<?= $base ?>Authentication/register.php">Registar</a>
    <?php endif; ?>
  </div>
</header>
