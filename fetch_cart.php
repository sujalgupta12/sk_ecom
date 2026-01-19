    <?php
    session_start();
    require("./config/db_connection.php");

    $user_id = $_SESSION['user_id'];

    $sql = "
    SELECT cart.id AS cart_id, cart.quantity,
    products.name, products.price, products.color, products.product_img
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($cart = $result->fetch_assoc()) {
        ?>
        <li class="flex flex-col sm:flex-row py-6 border-b border-zinc-100 last:border-0">

            <div class="h-32 w-32 overflow-hidden rounded-lg border">
                <img src="admin/uploads/<?= htmlspecialchars($cart['product_img']) ?>" class="h-full w-full object-cover">
            </div>

            <div class="ml-6 flex-1">
                <h3 class="font-medium"><?= htmlspecialchars($cart['name']) ?></h3>
                <p class="text-sm text-zinc-500"><?= htmlspecialchars($cart['color']) ?></p>
                <p class="mt-1 font-medium">₹<?= $cart['price'] ?></p>

                <div class="flex items-center mt-3">
                    <button onclick="updateQty(<?= $cart['cart_id'] ?>,'decr')" class="px-3">−</button>
                    <span class="px-4"><?= $cart['quantity'] ?></span>
                    <button onclick="updateQty(<?= $cart['cart_id'] ?>,'incr')" class="px-3">+</button>
                </div>
            </div>
            <button onclick="removeItem(<?= $cart['cart_id'] ?>)"
                class="inline-flex p-2 text-zinc-400 hover:text-red-500 transition-colors">
                <span class="iconify" data-icon="lucide:trash-2" data-width="18"></span>
            </button>


        </li>
    <?php } ?>