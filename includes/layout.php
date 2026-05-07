<?php
/**
 * Shared layout helpers for NovusStore.
 * Computes a base URL prefix so includes work from any depth.
 */
if (!function_exists('ns_base')) {
  function ns_base() {
    $self = $_SERVER['PHP_SELF'] ?? '';
    if (strpos($self, '/Admin/') !== false && substr_count($self, '/') >= 4) {
      // /.../Admin/Section/file.php => necessário ../../
      return '../../';
    }
    if (strpos($self, '/Admin/') !== false) return '../';
    if (strpos($self, '/Authentication/') !== false) return '../';
    if (strpos($self, '/Cart/') !== false) return '../';
    if (strpos($self, '/Home/') !== false) return '../';
    return '';
  }
}

if (!function_exists('ns_image_src')) {
  function ns_image_src($value, $fallback = null) {
    if (!empty($value)) {
      if (strpos($value, 'data:') === 0) return $value;
      return htmlspecialchars($value);
    }
    return $fallback ?? (ns_base() . 'Images/logoo.png');
  }
}

if (!function_exists('ns_cart_count')) {
  function ns_cart_count($connection) {
    if (empty($_SESSION['user_id'])) return 0;
    $uid = intval($_SESSION['user_id']);
    $sql = "SELECT COALESCE(SUM(ci.Quantity),0) AS qty
            FROM carts c JOIN cart_items ci ON ci.Cart_ID = c.ID
            WHERE c.User_ID = ? AND c.Status = 'active'";
    if ($stmt = $connection->prepare($sql)) {
      $stmt->bind_param('i', $uid);
      $stmt->execute();
      $r = $stmt->get_result()->fetch_assoc();
      $stmt->close();
      return intval($r['qty'] ?? 0);
    }
    return 0;
  }
}

if (!function_exists('ns_categories')) {
  function ns_categories($connection) {
    $rows = [];
    $r = $connection->query("SELECT id, name, COALESCE(Icon, 'bi-list-ul') AS Icon FROM categories ORDER BY name");
    if ($r) while ($row = $r->fetch_assoc()) $rows[] = $row;
    return $rows;
  }
}

/** Renderizar recursos comuns de <head>. */
if (!function_exists('ns_head')) {
  function ns_head($title = 'NovusStore') {
    $base = ns_base();
    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . htmlspecialchars($title) . ' — NovusStore</title>';
    echo '<link rel="icon" type="image/x-icon" href="' . $base . 'Images/logoo.png">';
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">';
    echo '<link rel="stylesheet" href="' . $base . 'assets/css/style.css">';
  }
}

if (!function_exists('ns_scripts')) {
  function ns_scripts() {
    echo '<script src="' . ns_base() . 'assets/js/novus.js" defer></script>';
  }
}
