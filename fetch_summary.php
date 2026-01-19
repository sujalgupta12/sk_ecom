<?php
session_start();
require("./config/db_connection.php");

$user_id = $_SESSION['user_id'] ?? 0;

// subtotal
$sql = "
SELECT SUM(products.price * cart.quantity) AS subtotal
FROM cart
JOIN products ON cart.product_id = products.id
WHERE cart.user_id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

$subtotal = $res['subtotal'] ?? 0;
$shipping = ($subtotal >= 999 || $subtotal == 0) ? 0 : 99;
$tax = round($subtotal * 0.05, 2);
$total = $subtotal + $shipping + $tax;

// item count
$countStmt = $conn->prepare("SELECT id FROM cart WHERE user_id=?");
$countStmt->bind_param("i", $user_id);
$countStmt->execute();
$itemCount = $countStmt->get_result()->num_rows;
?>

<h2 class="text-lg font-medium text-zinc-900">Order Summary</h2>

<dl class="mt-6 space-y-4">

    <div class="flex items-center justify-between border-b border-zinc-100 pb-4">
        <dt class="text-sm text-zinc-500">Subtotal</dt>
        <dd class="text-sm font-medium text-zinc-900">
            ₹<?= number_format($subtotal, 2) ?>
        </dd>
    </div>

    <div class="flex items-center justify-between pt-4">
        <dt class="text-sm text-zinc-500">Shipping</dt>
        <dd class="text-sm font-medium text-zinc-900">
            <?= $shipping == 0 ? 'Free' : '₹' . number_format($shipping, 2) ?>
        </dd>
    </div>

    <div class="flex items-center justify-between border-b border-zinc-100 pb-4">
        <dt class="text-sm text-zinc-500">Tax (5%)</dt>
        <dd class="text-sm font-medium text-zinc-900">
            ₹<?= number_format($tax, 2) ?>
        </dd>
    </div>

    <div class="flex items-center justify-between pt-2">
        <dt class="text-base font-medium text-zinc-900">Order Total</dt>
        <dd class="text-base font-medium text-zinc-900">
            ₹<?= number_format($total, 2) ?>
        </dd>
    </div>

</dl>

<div class="mt-6">
    <?php if ($itemCount > 0) { ?>
        <form action="checkout.php" method="POST">
            <button
                class="w-full rounded-lg bg-zinc-900 px-4 py-3 text-sm font-medium text-white hover:bg-zinc-800 transition-colors">
                Checkout
            </button>
        </form>
    <?php } else { ?>
        <p class="text-center text-sm text-zinc-500">Your cart is empty</p>
    <?php } ?>
</div>

<div class="mt-6 flex justify-center items-center gap-1 text-xs text-zinc-500">
    <span class="iconify" data-icon="lucide:lock" data-width="12"></span>
    Secure encrypted payment
</div>
