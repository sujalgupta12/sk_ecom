<?php
session_start();
require("./config/db_connection.php");

$user_id = $_SESSION['user_id'] ?? 0;

// Fetch cart items
$sql = "
SELECT cart.quantity, products.name, products.price, products.color, products.product_img
FROM cart
JOIN products ON cart.product_id = products.id
WHERE cart.user_id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// totals
$totalSql = "
SELECT SUM(products.price * cart.quantity) AS subtotal
FROM cart
JOIN products ON cart.product_id = products.id
WHERE cart.user_id = ?
";
$t = $conn->prepare($totalSql);
$t->bind_param("i", $user_id);
$t->execute();
$row = $t->get_result()->fetch_assoc();

$subtotal = $row['subtotal'] ?? 0;
$shipping = ($subtotal >= 999 || $subtotal == 0) ? 0 : 99;
$tax = round($subtotal * 0.05, 2);
$total = $subtotal + $shipping + $tax;
?>

<h2 class="text-lg font-medium tracking-tight text-neutral-900 mb-6 hidden lg:block">
    Order Summary
</h2>

<ul class="hidden lg:block space-y-6">
    <?php while ($cart = $result->fetch_assoc()) { ?>
        <li class="flex items-start space-x-4">
            <div class="relative h-20 w-20 overflow-hidden rounded-md border bg-white">
                <img src="admin/uploads/<?= htmlspecialchars($cart['product_img']) ?>" class="h-full w-full object-cover">
                <span
                    class="absolute -top-2 -right-2 h-5 w-5 rounded-full bg-neutral-500 text-white text-[10px] flex items-center justify-center">
                    <?= $cart['quantity'] ?>
                </span>
            </div>
            <div class="flex flex-1 justify-between text-sm">
                <div>
                    <h3 class="font-medium text-neutral-900"><?= htmlspecialchars($cart['name']) ?></h3>
                    <p class="text-xs text-neutral-500"><?= htmlspecialchars($cart['color']) ?></p>
                    <p class="text-xs text-neutral-500">
                        <?= htmlspecialchars($cart['color']) ?> · Qty <?= $cart['quantity'] ?>
                    </p>

                </div>
                <p class="font-medium text-neutral-900">
                    ₹<?= number_format($cart['price'] * $cart['quantity'], 2) ?>
                </p>
            </div>
        </li>
    <?php } ?>
</ul>

<dl class="mt-8 space-y-4 border-t border-neutral-200 pt-8 text-sm text-neutral-600">
    <div class="flex justify-between">
        <dt>Subtotal</dt>
        <dd class="font-medium text-neutral-900">₹<?= number_format($subtotal, 2) ?></dd>
    </div>
    <div class="flex justify-between">
        <dt>Shipping</dt>
        <dd class="font-medium text-neutral-900"><?= $shipping == 0 ? "Free" : "₹$shipping" ?></dd>
    </div>
    <div class="flex justify-between">
        <dt>Taxes</dt>
        <dd class="font-medium text-neutral-900">₹<?= number_format($tax, 2) ?></dd>
    </div>
    <div class="flex justify-between border-t pt-4">
        <dt class="text-base font-medium text-neutral-900">Total</dt>
        <dd class="text-xl font-semibold text-neutral-900">₹<?= number_format($total, 2) ?></dd>
    </div>
</dl>

<span id="checkoutTotal" class="hidden">
    <?= number_format($total, 2) ?>
</span>

