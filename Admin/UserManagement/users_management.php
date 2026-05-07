<?php
session_start(); include '../../Connection/connection.php'; require_once '../../includes/layout.php';
if (!isset($_SESSION['user'])) { header("Location: ../../Authentication/login.php"); exit(); }
$limit=10; $page=max(1,intval($_GET['page']??1)); $offset=($page-1)*$limit;
$total = $connection->query("SELECT COUNT(*) AS t FROM users")->fetch_assoc()['t'];
$total_pages = max(1,ceil($total/$limit));
$result = $connection->query("SELECT * FROM users ORDER BY ID LIMIT $limit OFFSET $offset");
$admin_active='users';
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Utilizadores · Admin'); ?></head>
<body class="admin-body">
<div class="admin-shell">
<?php include '../includes/admin_navbar.php'; ?>
<main class="admin-main">
  <div class="admin-head">
    <div><h1>Utilizadores</h1><p><?= $total ?> registos no total</p></div>
    <a href="add_user.php" class="ns-btn ns-btn--primary"><i class="bi bi-plus-lg"></i> Adicionar utilizador</a>
  </div>
  <div class="ns-table-wrap"><table class="ns-table">
    <thead><tr><th>ID</th><th>Email</th><th>Username</th><th>Telemóvel</th><th>Admin</th><th>Registo</th><th></th></tr></thead>
    <tbody>
      <?php if ($result->num_rows>0): while ($u=$result->fetch_assoc()): ?>
        <tr>
          <td>#<?= htmlspecialchars($u['ID']) ?></td>
          <td><?= htmlspecialchars($u['Email']) ?></td>
          <td><?= htmlspecialchars($u['Username']) ?></td>
          <td><?= htmlspecialchars($u['Phone_number']??'—') ?></td>
          <td><?= $u['Is_Admin'] ? '<span class="ns-chip ns-chip--ink">Admin</span>' : '<span class="ns-chip">Utilizador</span>' ?></td>
          <td><?= htmlspecialchars($u['Registered_Date']) ?></td>
          <td class="actions">
            <a href="edit_user.php?id=<?= $u['ID'] ?>" class="ns-btn ns-btn--ghost ns-btn--sm"><i class="bi bi-pencil"></i> Editar</a>
            <a href="delete_user.php?id=<?= $u['ID'] ?>" class="ns-btn ns-btn--danger ns-btn--sm" onclick="return confirm('Eliminar este utilizador?');"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; else: ?><tr><td colspan="7" class="ns-table-empty">Sem utilizadores.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
  <nav class="ns-pagination">
    <?php for ($i=1;$i<=$total_pages;$i++): ?><a class="<?= $i==$page?'is-active':'' ?>" href="?page=<?= $i ?>"><?= $i ?></a><?php endfor; ?>
  </nav>
</main></div>
<?php ns_scripts(); ?>
</body></html>
