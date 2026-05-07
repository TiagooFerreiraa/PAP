<?php
session_start();
include '../Connection/connection.php';
require_once '../includes/layout.php';

if (!isset($_SESSION['user'])) { header('Location: ../Authentication/login.php'); exit(); }
$userId = intval($_SESSION['user_id']);

$stmt = $connection->prepare("SELECT ID FROM carts WHERE User_ID = ? AND Status = 'active' LIMIT 1");
$stmt->bind_param('i', $userId); $stmt->execute();
$cart = $stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$cart) {
  $stmt = $connection->prepare("INSERT INTO carts (User_ID) VALUES (?)");
  $stmt->bind_param('i', $userId); $stmt->execute();
  $cartId = $connection->insert_id; $stmt->close();
} else { $cartId = $cart['ID']; }

$checkoutMessage = ''; $checkoutError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
  $mbwayPhone = trim($_POST['mbway_phone'] ?? '');
  if (!preg_match('/^\s*\d{9}\s*$/', $mbwayPhone)) { $checkoutError = 'Por favor introduza um número de 9 dígitos para MBWay.'; }
  else {
    $stmt = $connection->prepare("SELECT ci.Quantity, p.ID AS ProductID, p.Price, p.Publisher_ID, p.Stock
                 FROM cart_items ci JOIN products p ON p.ID = ci.Product_ID WHERE ci.Cart_ID = ?");
    $stmt->bind_param('i', $cartId); $stmt->execute();
    $result = $stmt->get_result();
    $subtotal = 0; $sellerAmounts = []; $cartItems = []; $stockError = false; $selfPurchaseError = false;
    while ($row = $result->fetch_assoc()) {
      $cartItems[] = $row;
      if (intval($row['Publisher_ID']) === $userId) { $selfPurchaseError = true; break; }
      if ($row['Quantity'] > $row['Stock']) { $stockError = true; break; }
      $lineTotal = $row['Price'] * $row['Quantity']; $subtotal += $lineTotal;
      $sid = intval($row['Publisher_ID']);
      if ($sid > 0) { if (!isset($sellerAmounts[$sid])) $sellerAmounts[$sid] = 0; $sellerAmounts[$sid] += $lineTotal; }
    }
    $stmt->close();

    if ($selfPurchaseError) $checkoutError = 'Não pode comprar os seus próprios produtos.';
    elseif ($stockError) $checkoutError = 'Quantidade no carrinho excede stock disponível.';
    else {
      $commissionRate = 0.02; $commissionValue = round($subtotal * $commissionRate, 2);
      $totalWithCommission = round($subtotal + $commissionValue, 2);
      $connection->begin_transaction(); $canCommit = true;
      foreach ($cartItems as $item) {
        $newStock = intval($item['Stock']) - intval($item['Quantity']);
        if ($newStock > 0) {
          $s = $connection->prepare("UPDATE products SET Stock = ? WHERE ID = ?");
          $s->bind_param('ii', $newStock, $item['ProductID']);
          if (!$s->execute()) { $canCommit = false; break; } $s->close();
        } else {
          $s = $connection->prepare("DELETE FROM cart_items WHERE Product_ID = ?");
          $s->bind_param('i', $item['ProductID']); if (!$s->execute()) { $canCommit = false; break; } $s->close();
          $s = $connection->prepare("DELETE FROM products WHERE ID = ?");
          $s->bind_param('i', $item['ProductID']); if (!$s->execute()) { $canCommit = false; break; } $s->close();
        }
      }
      if ($canCommit) foreach ($sellerAmounts as $sid => $gross) {
        $net = round($gross * (1 - $commissionRate), 2);
        $s = $connection->prepare("UPDATE users SET Balance = Balance + ? WHERE ID = ?");
        $s->bind_param('di', $net, $sid); if (!$s->execute()) { $canCommit = false; break; } $s->close();
      }
      if ($canCommit) {
        $s = $connection->prepare("DELETE FROM cart_items WHERE Cart_ID = ?");
        $s->bind_param('i', $cartId); if (!$s->execute()) $canCommit = false; $s->close();
      }
      if ($canCommit) { $connection->commit();
        $checkoutMessage = sprintf('Pagamento simulado via MBWay (+%s). Subtotal: €%.2f · Comissão: €%.2f · Total: €%.2f', htmlspecialchars($mbwayPhone), $subtotal, $commissionValue, $totalWithCommission);
      } else { $connection->rollback(); $checkoutError = 'Erro durante o checkout. Tente novamente.'; }
    }
  }
}

$stmt = $connection->prepare("SELECT ci.ID AS CartItemID, ci.Quantity, p.ID AS ProductID, p.Name, p.Price, p.Stock, p.Image
        FROM cart_items ci JOIN products p ON p.ID = ci.Product_ID WHERE ci.Cart_ID = ?");
$stmt->bind_param('i', $cartId); $stmt->execute();
$result = $stmt->get_result(); $items = [];
while ($row = $result->fetch_assoc()) $items[] = $row; $stmt->close();
?>
<!DOCTYPE html><html lang="pt"><head><?php ns_head('Carrinho'); ?></head>
<body>
<?php include '../includes/navbar.php'; ?>
<main class="ns-page">
  <section class="ns-section">
    <div class="ns-shell">
      <span class="ns-eyebrow">Checkout</span>
      <h1>O teu carrinho</h1>
      <?php if ($checkoutMessage): ?><div class="ns-alert ns-alert--success"><i class="bi bi-check-circle"></i><?= $checkoutMessage ?></div><?php endif; ?>
      <?php if ($checkoutError): ?><div class="ns-alert ns-alert--danger"><i class="bi bi-exclamation-circle"></i><?= htmlspecialchars($checkoutError) ?></div><?php endif; ?>

      <?php if (empty($items)): ?>
        <div class="ns-empty"><i class="bi bi-bag"></i><h3>Carrinho vazio</h3><p>Descobre produtos e adiciona-os ao carrinho.</p>
          <a href="../index.php" class="ns-btn ns-btn--primary" style="margin-top:14px;">Continuar a comprar</a></div>
      <?php else:
        $grandTotal = 0; foreach ($items as $i) $grandTotal += $i['Price'] * $i['Quantity'];
        $commissionRate = 0.02; $commissionValue = $grandTotal * $commissionRate; $finalTotal = $grandTotal + $commissionValue;
      ?>
      <div class="ns-cart" style="margin-top:24px;">
        <div class="ns-cart__list">
          <?php foreach ($items as $item): $img = ns_image_src($item['Image'] ?? null); $line = $item['Price'] * $item['Quantity']; ?>
            <div class="ns-cart-item">
              <img src="<?= $img ?>" alt="" class="ns-cart-item__img">
              <div>
                <div class="ns-cart-item__name"><?= htmlspecialchars($item['Name']) ?></div>
                <div class="ns-cart-item__meta">€<?= number_format($item['Price'], 2) ?> · Stock: <?= intval($item['Stock']) ?></div>
                <form method="POST" action="update_cart.php" class="ns-cart-item__qty">
                  <input type="hidden" name="cart_item_id" value="<?= $item['CartItemID'] ?>">
                  <input type="number" name="quantity" value="<?= $item['Quantity'] ?>" min="1" max="<?= intval($item['Stock']) ?>" class="ns-input">
                  <button class="ns-btn ns-btn--ghost ns-btn--sm">Atualizar</button>
                </form>
              </div>
              <div class="ns-cart-item__side">
                <div class="ns-cart-item__price">€<?= number_format($line, 2) ?></div>
                <form method="POST" action="remove_from_cart.php">
                  <input type="hidden" name="cart_item_id" value="<?= $item['CartItemID'] ?>">
                  <button class="ns-btn ns-btn--danger ns-btn--sm"><i class="bi bi-trash"></i> Remover</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <aside class="ns-summary">
          <h3>Resumo da compra</h3>
          <div class="ns-summary__row"><span>Subtotal</span><span>€<?= number_format($grandTotal, 2) ?></span></div>
          <div class="ns-summary__row"><span>Comissão (2%)</span><span>€<?= number_format($commissionValue, 2) ?></span></div>
          <div class="ns-summary__row ns-summary__row--total"><span>Total</span><span>€<?= number_format($finalTotal, 2) ?></span></div>
          <hr>
          <span class="ns-mb-tag"><i class="bi bi-phone"></i> MBWay</span>
          <p style="font-size:13px;color:var(--ns-muted);margin:10px 0 14px;">Pagamento simulado. Nenhuma transação real será efetuada.</p>
          <form method="POST">
            <div class="ns-field">
              <label class="ns-label">Telemóvel (9 dígitos)</label>
              <input class="ns-input" type="text" name="mbway_phone" placeholder="912345678" pattern="\d{9}" maxlength="9" required>
            </div>
            <button name="checkout" class="ns-btn ns-btn--accent ns-btn--block ns-btn--lg"><i class="bi bi-shield-check"></i> Pagar €<?= number_format($finalTotal, 2) ?></button>
          </form>
          <a href="../index.php" class="ns-btn ns-btn--ghost ns-btn--block" style="margin-top:10px;">Continuar a comprar</a>
        </aside>
      </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php include '../includes/footer.php'; ns_scripts(); ?>
</body></html>
