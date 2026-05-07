<?php
session_start(); include '../../Connection/connection.php'; require_once '../../includes/layout.php';
if (!isset($_SESSION['user'])) { header("Location: ../../Authentication/login.php"); exit(); }
$limit=10; $page=max(1,intval($_GET['page']??1)); $offset=($page-1)*$limit;
$total = $connection->query("SELECT COUNT(*) AS t FROM categories")->fetch_assoc()['t'];
$total_pages = max(1,ceil($total/$limit));
$result = $connection->query("SELECT * FROM categories ORDER BY ID LIMIT $limit OFFSET $offset");
$admin_active='categories';
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Categorias · Admin'); ?></head>
<body class="admin-body"><div class="admin-shell">
<?php include '../includes/admin_navbar.php'; ?>
<main class="admin-main">
  <div class="admin-head">
    <div><h1>Categorias</h1><p><?= $total ?> categorias no total</p></div>
    <a href="add_category.php" class="ns-btn ns-btn--primary"><i class="bi bi-plus-lg"></i> Adicionar categoria</a>
  </div>
  <div class="ns-table-wrap"><table class="ns-table">
    <thead><tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Criada</th><th></th></tr></thead>
    <tbody>
      <?php if ($result->num_rows>0): while ($c=$result->fetch_assoc()): ?>
        <tr><td>#<?= $c['ID'] ?></td><td><strong><?= htmlspecialchars($c['Name']) ?></strong></td>
          <td style="max-width:480px;color:var(--ns-muted);"><?= htmlspecialchars($c['Description']) ?></td>
          <td><?= htmlspecialchars($c['Created_At']) ?></td>
          <td class="actions">
            <a href="edit_category.php?id=<?= $c['ID'] ?>" class="ns-btn ns-btn--ghost ns-btn--sm"><i class="bi bi-pencil"></i></a>
            <a href="delete_category.php?id=<?= $c['ID'] ?>" class="ns-btn ns-btn--danger ns-btn--sm" onclick="return confirm('Apagar?');"><i class="bi bi-trash"></i></a>
          </td></tr>
      <?php endwhile; else: ?><tr><td colspan="5" class="ns-table-empty">Sem categorias.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
  <nav class="ns-pagination">
    <?php for ($i=1;$i<=$total_pages;$i++): ?><a class="<?= $i==$page?'is-active':'' ?>" href="?page=<?= $i ?>"><?= $i ?></a><?php endfor; ?>
  </nav>
</main></div>
<?php ns_scripts(); ?></body></html>
