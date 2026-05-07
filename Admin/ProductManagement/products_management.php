<?php
session_start(); include '../../Connection/connection.php'; require_once '../../includes/layout.php';
if (!isset($_SESSION['user'])) { header("Location: ../../Authentication/login.php"); exit(); }
$limit=10; $page=max(1,intval($_GET['page']??1)); $offset=($page-1)*$limit;
$total = $connection->query("SELECT COUNT(*) AS t FROM products")->fetch_assoc()['t'];
$total_pages = max(1,ceil($total/$limit));
$result = $connection->query("SELECT products.*, categories.Name AS Category_Name, users.Username AS Publisher_Name FROM products LEFT JOIN categories ON products.Category_ID=categories.ID LEFT JOIN users ON products.Publisher_ID=users.ID ORDER BY products.ID LIMIT $limit OFFSET $offset");
$admin_active='products';
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Produtos · Admin'); ?></head>
<body class="admin-body"><div class="admin-shell">
<?php include '../includes/admin_navbar.php'; ?>
<main class="admin-main">
  <div class="admin-head">
    <div><h1>Produtos</h1><p><?= $total ?> produtos no total</p></div>
    <a href="add_product.php" class="ns-btn ns-btn--primary"><i class="bi bi-plus-lg"></i> Adicionar produto</a>
  </div>
  <div class="ns-table-wrap"><table class="ns-table">
    <thead><tr><th>ID</th><th>Produto</th><th>Categoria</th><th>Vendedor</th><th>Preço</th><th>Stock</th><th></th></tr></thead>
    <tbody>
      <?php if ($result->num_rows>0): while ($p=$result->fetch_assoc()): $img=ns_image_src($p['Image']??null,'../../Images/logoo.png'); ?>
        <tr>
          <td>#<?= $p['ID'] ?></td>
          <td><div style="display:flex;align-items:center;gap:12px;"><img src="<?= $img ?>" width="42" height="42" style="border-radius:8px;object-fit:cover;background:#f4f3ee;"><strong><?= htmlspecialchars($p['Name']) ?></strong></div></td>
          <td><span class="ns-chip"><?= htmlspecialchars($p['Category_Name']??'—') ?></span></td>
          <td><?= htmlspecialchars($p['Publisher_Name']??'—') ?></td>
          <td>€<?= number_format((float)$p['Price'],2) ?></td>
          <td><?= intval($p['Stock'])>0 ? '<span class="ns-chip ns-chip--success">'.intval($p['Stock']).'</span>' : '<span class="ns-chip ns-chip--danger">0</span>' ?></td>
          <td class="actions">
            <a href="edit_product.php?id=<?= $p['ID'] ?>" class="ns-btn ns-btn--ghost ns-btn--sm"><i class="bi bi-pencil"></i></a>
            <a href="delete_product.php?id=<?= $p['ID'] ?>" class="ns-btn ns-btn--danger ns-btn--sm" onclick="return confirm('Apagar?');"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; else: ?><tr><td colspan="7" class="ns-table-empty">Sem produtos.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
  <nav class="ns-pagination">
    <?php for ($i=1;$i<=$total_pages;$i++): ?><a class="<?= $i==$page?'is-active':'' ?>" href="?page=<?= $i ?>"><?= $i ?></a><?php endfor; ?>
  </nav>
</main></div>
<?php ns_scripts(); ?></body></html>
