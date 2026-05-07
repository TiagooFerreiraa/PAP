<?php
// Nav lateral para páginas admin. Use $admin_active = 'users' | 'products' | 'categories'.
$admin_active = $admin_active ?? '';
$base = '../../';
?>
<aside class="admin-side">
  <a class="ns-brand" href="<?= $base ?>index.php"><span class="ns-brand__dot"></span>NovusStore</a>
  <span class="ns-eyebrow" style="margin-top:6px;color:rgba(255,255,255,.4);">Admin Panel</span>
  <nav class="admin-side__nav">
    <a class="admin-side__link <?= $admin_active==='users'?'is-active':'' ?>" href="<?= $base ?>Admin/UserManagement/users_management.php"><i class="bi bi-people"></i> Utilizadores</a>
    <a class="admin-side__link <?= $admin_active==='products'?'is-active':'' ?>" href="<?= $base ?>Admin/ProductManagement/products_management.php"><i class="bi bi-box-seam"></i> Produtos</a>
    <a class="admin-side__link <?= $admin_active==='categories'?'is-active':'' ?>" href="<?= $base ?>Admin/CategoryManagement/categories_management.php"><i class="bi bi-tags"></i> Categorias</a>
  </nav>
  <div class="admin-side__foot">
    Sessão: <strong style="color:#fff;"><?= htmlspecialchars($_SESSION['user'] ?? '') ?></strong><br>
    <a href="<?= $base ?>Authentication/logout.php" style="color:#fff;display:inline-block;margin-top:8px;font-size:13px;"><i class="bi bi-box-arrow-right"></i> Terminar sessão</a>
  </div>
</aside>
