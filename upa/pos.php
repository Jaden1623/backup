<?php
session_start();

// Handle checkout submission
$checkoutMessage = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $paymentType = $_POST['paymentType'] ?? 'cash';
    $order = $_SESSION['order'] ?? [];

    $total = 0.0;
    foreach ($order as $item) {
        $total += $item['price'] * $item['qty'];
    }

    // Save order to JSON or DB
    file_put_contents('orders.json', json_encode([
        'order' => $order,
        'total' => $total,
        'payment' => $paymentType,
        'timestamp' => date('Y-m-d H:i:s'),
    ], JSON_PRETTY_PRINT));

    // Clear session after checkout
    unset($_SESSION['order']);

    $checkoutMessage = "Order paid. Total: ₱" . number_format($total, 2);
    // Redirect or flash message can be added here
}

// Handle AJAX POST from JS to update session order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $_SESSION['order'] = json_decode($_POST['order'], true);
    echo 'success';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Upâyâ Café | POS System</title>
  <link rel="stylesheet" href="pos.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600&family=Poppins:wght@400;500&display=swap" rel="stylesheet"/>
</head>
<body>

  <div class="logo">
    <h1>Upâyâ</h1>
    <p>Café</p>
  </div>

  <div class="pos-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <a href="pos.php" class="icon <?= (basename($_SERVER['PHP_SELF'])=='pos.php') ? 'active' : '' ?>">🏠</a>
      <a href="pos1.php" class="icon <?= (basename($_SERVER['PHP_SELF'])=='pos1.php') ? 'active' : '' ?>">☕</a>
      <a href="settings.php" class="icon <?= (basename($_SERVER['PHP_SELF'])=='settings.php') ? 'active' : '' ?>">⚙️</a>
    </div>

    <!-- Main Menu Section -->
    <div class="menu-section">
      <div class="search-bar">
        <input type="text" placeholder="SEARCH FOR PRODUCT" id="search-box" />
      </div>

      <div class="category-tabs">
        <button><a href="pos.php"><h3>COFFEE</h3></a></button>
        <button><a href="pos1.php">PREMIUM MATCHA SERIES</a></button>
        <button><a href="pos2.php">NON-COFFEE DRINKS</a></button>
        <button><a href="pos3.php">FRAPPE</a></button>
        <button><a href="pos4.php">FRUIT SODA</a></button>
        <button><a href="pos5.php">PREMIUM TEA SERIES</a></button>
        <button><a href="pos6.php">ADD-ONS</a></button>
        <button><a href="pos7.php">COOKIES & MUFFINS</a></button>
        <button><a href="pos8.php">WAFFLES</a></button>
        <button><a href="pos9.php">FLAVORED FRIES</a></button>
        <button><a href="pos10.php">PASTA</a></button>
      </div>

      <div class="product-grid" id="product-grid">
        <h3>PREMIUM MATCHA SERIES</h3>
        <div class="items">
          <div class="item" data-name="Matcha Latte" data-price="145">Matcha Latte - 145</div>
          <div class="item" data-name="Strawberry Matcha Latte" data-price="160">Strawberry Matcha Latte - 160</div>
          <div class="item" data-name="Blueberry Matcha Latte" data-price="170">Blueberry Matcha Latte - 170</div>
          <div class="item" data-name="Salted Matcha Latte" data-price="160">Salted Matcha Latte - 160</div>
          <div class="item" data-name="Banana Matcha Latte" data-price="160">Banana Matcha Latte - 160</div>
          <div class="item" data-name="Pure Matcha Latte" data-price="170">Pure Matcha Latte - 170</div>
          <div class="item" data-name="Creamy Matcha Latte" data-price="160">Creamy Matcha Latte - 160</div>
          <div class="item" data-name="Peach Matcha Latte" data-price="165">Peach Matcha Latte - 165</div>
          <div class="item" data-name="Dirty Matcha Latte" data-price="130">Dirty Matcha Latte - 130</div>
          <div class="item" data-name="Peach Mango Matcha Latte" data-price="160">Peach Mango Matcha Latte - 160</div>
          <div class="item" data-name="Mango Matcha Latte" data-price="160">Mango Matcha Latte - 160</div>
          <div class="item" data-name="Biscoff Matcha Latte" data-price="180">Biscoff Matcha Latte - 180</div>
          <div class="item" data-name="Hazelnut Matcha Latte" data-price="160">Hazelnut Matcha Latte - 160</div>
          <div class="item" data-name="White Choco Matcha Latte" data-price="120">White Choco Matcha Latte - 120</div>
          <div class="item" data-name="Vanilla Matcha Latte" data-price="160">Vanilla Matcha Latte - 160</div>
        </div>
      </div>
    </div>

    <!-- Order Summary -->
    <div class="order-summary">
      <h3>Order Summary</h3>
      <div class="summary-box" id="order-summary-box">
        <p>No items added yet.</p>
      </div>

      <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST" id="checkout-form" class="checkout-row">
        <div id="hidden-order-inputs"></div>
        <button class="clear" type="button">Clear</button>
        <button class="void" type="button">Void</button>
        <button class="checkout" type="submit" name="checkout">CHECKOUT ORDER</button>
      </form>

      <?php if (!empty($checkoutMessage)) : ?>
        <p style="margin-top:15px; font-weight:bold; color:green;"><?= htmlspecialchars($checkoutMessage) ?></p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Pass PHP session order to JavaScript -->
  <script>
    const initialOrder = <?php echo json_encode($_SESSION['order'] ?? []); ?>;
  </script>

  <script src="pos.js"></script>

</body>
</html>
