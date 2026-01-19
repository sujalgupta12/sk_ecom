<?php
session_start();
require("./config/db_connection.php");


if (isset($_POST['get_submit'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $fullName = $firstname . " " . $lastname;
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $plainPassword = $_POST['password'];
    $password = password_hash($plainPassword, PASSWORD_DEFAULT);
    $check = "SELECT id FROM user_info Where email = '$email'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        echo "user already registered";
        exit;
    }

    $sql1 = "INSERT INTO `user_info`(`name`, `email`, `phone`, `password`) VALUES ('$fullName','$email','$phone','$password')";

    if ($conn->query($sql1)) {
        echo "user created succesfully";
        //   header("location:login.php");
    } else {
        echo "error in user details";
    }
}

if (isset($_POST["update_user"])) {

    $fullName = $_POST["name"];
    $address = $_POST["address"];
    $city = $_POST["city"];
    $pincode = $_POST["pincode"];
    $user_id = $_POST['user_id'];


    if ($_FILES['profile_pic']['name']) {
        $image = $_FILES['profile_pic']['name'];
        $tempname = $_FILES['profile_pic']['tmp_name'];
        $folder = "./uploads/" . $image;

        $sql4 = "UPDATE `user_info` SET `name`='$fullName',`address`='$address',`city`='$city',`pincode`='$pincode',`profile_pic`='$image' WHERE `id`='$user_id'";

        if ($conn->query($sql4)) {
            move_uploaded_file($tempname, $folder);
            echo "<script>alert('User updated successfully');</script>";
        } else {
            echo "<script>alert('error updating user details');</script>";
        }

    }
}

if (isset($_POST['login_btn'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, password FROM user_info WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {

            $_SESSION['user_id'] = $row['id'];


            header("Location: index.php");
            exit;
        } else {
            echo "Password galat hai ❌";
        }
    } else {
        echo "kripiya apne aap ko register kijiye register btn per click kerke ❌";
    }
}
if (isset($_SESSION["user_id"])) {
    $sql3 = "SELECT * FROM user_info WHERE id = '$_SESSION[user_id]'";
    $profileResult = mysqli_query($conn, $sql3);
    $row = mysqli_fetch_assoc($profileResult);
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
$user_id = $_SESSION['user_id'];

$sql5 = "
SELECT
    cart.id AS cart_id,
    cart.quantity,
    products.id AS product_id,
    products.name,
    products.price,
    products.color,
    products.product_img
FROM cart
JOIN products ON cart.product_id = products.id
WHERE cart.user_id = ?
ORDER BY cart.created_at DESC
";


$stmt = $conn->prepare($sql5);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$itemCount = $result->num_rows;


if (isset($_POST['remove_cart'])) {
    $cart_id = $_POST['cart_id'];
    $user_id = $_SESSION['user_id'];

    $del = $conn->prepare(
        "DELETE FROM cart WHERE id = ? AND user_id = ?"
    );
    $del->bind_param("ii", $cart_id, $user_id);
    $del->execute();

    header("Location: cart.php");
    exit;
}

$subtotal = 0;

$sqlSubtotal = "
    SELECT SUM(products.price * cart.quantity) AS subtotal
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
";

$stmtSubtotal = $conn->prepare($sqlSubtotal);
$stmtSubtotal->bind_param("i", $user_id);
$stmtSubtotal->execute();
$resSubtotal = $stmtSubtotal->get_result();

if ($rowSub = $resSubtotal->fetch_assoc()) {
    $subtotal = $rowSub['subtotal'] ?? 0;
}

$shipping = ($subtotal >= 999) ? 0 : 99;
$tax = round($subtotal * 0.05, 2);
$total = $subtotal + $shipping + $tax;


// INCREASE quantity
if (isset($_POST['increase_qty'])) {
    $cart_id = $_POST['cart_id'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare(
        "UPDATE cart SET quantity = quantity + 1 WHERE id = ? AND user_id = ?"
    );
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();

    header("Location: cart.php");
    exit;
}

// DECREASE quantity
if (isset($_POST['decrease_qty'])) {
    $cart_id = $_POST['cart_id'];
    $user_id = $_SESSION['user_id'];

    // First reduce quantity
    $stmt = $conn->prepare(
        "UPDATE cart SET quantity = quantity - 1 WHERE id = ? AND user_id = ? AND quantity > 1"
    );
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();

    header("Location: cart.php");
    exit;
}







?>

<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSSK E-Commerce</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    fontSize: {
                        xxs: '0.65rem',
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom scrollbar for webkit */
        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #e4e4e7;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #d4d4d8;
        }

        .fade-in {
            animation: fadeIn 0.2s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(2px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Custom Scrollbar for Modal */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Smooth Fade In/Out */
        #product-modal {
            transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
        }

        #product-modal.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        #product-modal:not(.hidden) {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        /* Modal Content Slide Up Animation */
        #modal-content {
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        #product-modal.hidden #modal-content {
            transform: translateY(20px) scale(0.98);
        }

        #product-modal:not(.hidden) #modal-content {
            transform: translateY(0) scale(1);
        }

        /* Accordion Animation */
        details>summary {
            list-style: none;
        }

        details>summary::-webkit-details-marker {
            display: none;
        }
    </style>
</head>

<body class="bg-white text-zinc-900 selection:bg-zinc-100 selection:text-zinc-900">

    <!-- Navbar -->
    <nav class="fixed top-0 w-full z-40 bg-white/80 backdrop-blur-md border-b border-zinc-100 transition-all duration-300"
        id="navbar">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <!-- Mobile Menu Trigger -->
            <button class="md:hidden p-2 text-zinc-500 hover:text-zinc-900">
                <span class="iconify" data-icon="lucide:menu" data-width="20" data-stroke-width="1.5"></span>
            </button>

            <!-- Brand -->
            <a href="index.php" class="text-lg font-semibold tracking-tighter uppercase z-50">
                SSSK <span class="text-zinc-400">E-Commerce</span>
            </a>

            <!-- Desktop Links -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-zinc-500">
                <a href="index.php" class="hover:text-zinc-900 transition-colors">Home</a>
                <a href="#new" class="hover:text-zinc-900 transition-colors">New Arrivals</a>
                <a href="#men" class="hover:text-zinc-900 transition-colors">Men</a>
                <a href="#women" class="hover:text-zinc-900 transition-colors">Women</a>
                <a href="#accessories" class="hover:text-zinc-900 transition-colors">Accessories</a>
            </div>

            <!-- Utilities -->
            <div class="flex items-center gap-4">
                <button class="p-2 text-zinc-500 hover:text-zinc-900 transition-colors">
                    <span class="iconify" data-icon="lucide:search" data-width="20" data-stroke-width="1.5"></span>
                </button>
                <button class="p-2 text-zinc-500 hover:text-zinc-900 transition-colors relative">
                    <span class="iconify" data-icon="lucide:shopping-bag" data-width="20"
                        data-stroke-width="1.5"></span>
                    <span class="absolute top-1.5 right-1 h-2 w-2 bg-zinc-900 rounded-full"></span>
                </button>
                <!-- <button onclick="toggleAuthModal()" class="p-2 text-zinc-500 hover:text-zinc-900 transition-colors">
                    <span class="iconify" data-icon="lucide:user" data-width="20" data-stroke-width="1.5"></span>
                </button> -->
                <!-- User Avatar -->
                <div class="relative group cursor-pointer">
                    <div
                        class="h-12 w-12 rounded-full bg-zinc-200 border border-zinc-300 flex items-center justify-center overflow-hidden">

                        <?php if (empty($row['profile_pic'])) { ?>
                            <!-- Default icon -->
                            <span onclick="toggleAuthModal()" class="iconify" data-icon="lucide:user" data-width="20"
                                data-stroke-width="1.5"></span>
                        <?php } else { ?>
                            <!-- Profile image -->
                            <img onclick="toggleAuthModal()" src="./uploads/<?= htmlspecialchars($row['profile_pic']) ?>"
                                class="h-full w-full object-cover" alt="User Avatar">
                        <?php } ?>

                    </div>
                </div>
            </div>
        </div>
    </nav>


    <!-- Main Content -->
    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" style="margin-top: 65px;">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between mb-10 gap-4">
            <h1 class="text-3xl font-medium tracking-tight text-zinc-900">Shopping Bag</h1>
            <p class="text-sm text-zinc-500">
                <span class="text-zinc-900 font-medium">
                    <?= $itemCount ?> items
                </span> in your bag
            </p>
        </div>

        <div class="lg:grid lg:grid-cols-12 lg:gap-12 lg:items-start">

            <!-- Cart Items List -->
            <div class="lg:col-span-8 max-h-[calc(100vh-180px)] overflow-y-auto">

                <!-- Free Shipping Progress -->
                <!-- <div class="bg-white rounded-xl p-4 border border-zinc-200 mb-6 flex items-center gap-4 shadow-sm">
                    <div class="bg-zinc-100 p-2 rounded-full">
                        <span class="iconify text-zinc-900" data-icon="lucide:truck" data-width="20" data-height="20"
                            data-stroke-width="1.5"></span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="font-medium">Free Shipping</span>
                            <span class="text-zinc-500 text-xs">You're $45 away</span>
                        </div>
                        <div class="w-full bg-zinc-100 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-zinc-900 h-1.5 rounded-full w-3/4"></div>
                        </div>
                    </div>
                </div> -->
                <form method="POST" action="cart.php">
                    <ul role="list" class="space-y-6">
                        <?php while ($cart = $result->fetch_assoc()) { ?>
                            <!-- Item 1 -->
                            <li class="flex flex-col sm:flex-row py-6 border-b border-zinc-100 last:border-0">
                                <!-- CHECKBOX -->
                                <div class="flex items-start mr-4 mt-2">
                                    <input type="checkbox" name="selected_items[]" value="<?= $cart['cart_id'] ?>"
                                        class="w-4 h-4 accent-zinc-900">
                                </div>

                                <div
                                    class="h-32 w-full sm:w-32 flex-shrink-0 overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50">
                                    <img src="admin/uploads/<?= htmlspecialchars($cart['product_img']) ?>" alt="Basic Tee"
                                        class="h-full w-full object-cover object-center">
                                </div>

                                <div class="mt-4 sm:mt-0 sm:ml-6 flex flex-1 flex-col justify-between">
                                    <div class="relative pr-9 sm:grid sm:grid-cols-2 sm:gap-x-6 sm:pr-0">
                                        <div>
                                            <div class="flex justify-between">
                                                <h3 class="text-base font-medium text-zinc-900">
                                                    <a href="#"><?= htmlspecialchars($cart['name']) ?></a>
                                                </h3>
                                            </div>
                                            <div class="mt-1 flex text-sm text-zinc-500 gap-3">
                                                <p class="border-r border-zinc-200 pr-3">
                                                    <?= htmlspecialchars($cart['color']) ?>
                                                </p>

                                            </div>
                                            <p class="mt-2 text-sm font-medium text-zinc-900">
                                                ₹<?= htmlspecialchars($cart['price']) ?></p>
                                        </div>

                                        <div class="mt-4 sm:mt-0 sm:pr-9">
                                            <div class="flex items-center gap-4">
                                                <!-- Custom Quantity -->
                                                <!-- Quantity Control -->
                                                <div
                                                    class="flex items-center border border-zinc-200 rounded-lg overflow-hidden">

                                                    <!-- Decrease -->

                                                    <input type="hidden" name="cart_id" value="<?= $cart['cart_id'] ?>">
                                                    <button type="submit" name="decrease_qty"  onclick="increseQunatity(<?= $cart['cart_id'] ?>,1,'decr')"
                                                        class="px-3 py-2 text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50">
                                                        −
                                                    </button>


                                                    <!-- Quantity -->
                                                    <span class="px-4 text-sm font-medium text-zinc-900">
                                                        <?= $cart['quantity'] ?>
                                                    </span>

                                                    <!-- Increase -->

                                                    <input type="hidden" name="cart_id" value="<?= $cart['cart_id'] ?>">
                                                    <button type="button" name="increase_qty"
                                                        onclick="increseQunatity(<?= $cart['cart_id'] ?>,1,'incr')"
                                                        class="px-3 py-2 text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50">
                                                        +
                                                    </button>
                                                </div>

                                                <div class="absolute right-0 top-0 sm:relative sm:right-auto sm:top-auto">

                                                    <input type="hidden" name="cart_id" value="<?= $cart['cart_id'] ?>">
                                                    <button type="submit" name="remove_cart"
                                                        class="inline-flex p-2 text-zinc-400 hover:text-red-500 transition-colors">
                                                        <span class="iconify" data-icon="lucide:trash-2"
                                                            data-width="18"></span>
                                                    </button>


                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4 flex items-center gap-2 text-xs text-green-600 font-medium">
                                        <span class="iconify" data-icon="lucide:check" data-width="14"
                                            data-height="14"></span>
                                        <span>In stock</span>
                                    </div>
                                </div>
                            </li>
                        <?php } ?>

                    </ul>
                </form>
            </div>

            <script>
                const increseQunatity = (cart_id, qty, type) => {
                    $.ajax({
                        url: "./manage_quantity.php",
                        type: "POST",
                        data: {
                            cart_id: cart_id,
                            qty: qty,
                            type: type
                        },
                        success: (response) => {
                             location.reload();

                        }
                    })
                }
            </script>


            <!-- Order Summary -->
            <div
                class="mt-16 bg-white rounded-2xl border border-zinc-200 shadow-sm lg:col-span-4 lg:mt-0 lg:sticky lg:top-24">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-zinc-900">Order Summary</h2>

                    <dl class="mt-6 space-y-4">
                        <!-- Subtotal -->
                        <div class="flex items-center justify-between border-b border-zinc-100 pb-4">
                            <dt class="text-sm text-zinc-500">Subtotal</dt>
                            <dd class="text-sm font-medium text-zinc-900">
                                ₹<?= number_format($subtotal, 2) ?>
                            </dd>
                        </div>

                        <!-- Shipping -->
                        <div class="flex items-center justify-between pt-4">
                            <dt class="text-sm text-zinc-500">Shipping</dt>
                            <dd class="text-sm font-medium text-zinc-900">
                                <?= $shipping == 0 ? 'Free' : '₹' . number_format($shipping, 2) ?>
                            </dd>
                        </div>

                        <!-- Tax -->
                        <div class="flex items-center justify-between border-b border-zinc-100 pb-4">
                            <dt class="text-sm text-zinc-500">Tax (5%)</dt>
                            <dd class="text-sm font-medium text-zinc-900">
                                ₹<?= number_format($tax, 2) ?>
                            </dd>
                        </div>

                        <!-- Total -->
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
                                <button type="submit" class="w-full rounded-lg bg-zinc-900 px-4 py-3 text-white">
                                    Checkout
                                </button>
                            </form>
                        <?php } else { ?>
                            <p class="text-center text-sm text-zinc-500">Your cart is empty</p>
                        <?php } ?>


                    </div>

                    <div class="mt-6 flex justify-center text-xs text-zinc-500">
                        <span class="iconify" data-icon="lucide:lock" data-width="12"></span>
                        Secure encrypted payment
                    </div>
                </div>
            </div>

        </div>

    </main>
    <!-- Footer -->
    <footer class="bg-white border-t border-zinc-100 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <div class="col-span-1 md:col-span-1">
                <a href="#" class="text-sm font-semibold tracking-tighter uppercase block mb-4">SSSK E-Commerce</a>
                <p class="text-xs text-zinc-500 leading-relaxed">
                    Designed for the contemporary aesthete. Quality, simplicity, and functionality in every stitch.
                </p>
            </div>
            <div>
                <h4 class="text-xs font-semibold uppercase tracking-wider text-zinc-900 mb-4">Shop</h4>
                <ul class="space-y-2 text-sm text-zinc-500">
                    <li><a href="#" class="hover:text-zinc-900">New Arrivals</a></li>
                    <li><a href="#" class="hover:text-zinc-900">Apparel</a></li>
                    <li><a href="#" class="hover:text-zinc-900">Footwear</a></li>
                    <li><a href="#" class="hover:text-zinc-900">Accessories</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-xs font-semibold uppercase tracking-wider text-zinc-900 mb-4">Support</h4>
                <ul class="space-y-2 text-sm text-zinc-500">
                    <li><a href="#" class="hover:text-zinc-900">Shipping &amp; Returns</a></li>
                    <li><a href="#" class="hover:text-zinc-900">FAQ</a></li>
                    <li><a href="#" class="hover:text-zinc-900">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-xs font-semibold uppercase tracking-wider text-zinc-900 mb-4">Legal</h4>
                <ul class="space-y-2 text-sm text-zinc-500">
                    <li><a href="#" class="hover:text-zinc-900">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-zinc-900">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div
            class="max-w-7xl mx-auto px-6 border-t border-zinc-100 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-zinc-400">
            <p>© 2024 SSSK E-Commerce. All rights reserved.</p>
            <div class="flex gap-4 mt-4 md:mt-0">
                <span class="iconify hover:text-zinc-900 cursor-pointer transition-colors" data-icon="lucide:instagram"
                    data-width="16"></span>
                <span class="iconify hover:text-zinc-900 cursor-pointer transition-colors" data-icon="lucide:twitter"
                    data-width="16"></span>
            </div>
        </div>
    </footer>

    <!-- Auth / Profile Modal Overlay -->
    <div id="authModal" class="fixed inset-0 z-50 hidden pointer-events-none">

        <!-- Backdrop -->
        <div class="absolute inset-0 bg-zinc-900/20 backdrop-blur-sm transition-opacity" onclick="toggleAuthModal()">
        </div>

        <!-- Modal Content -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-sm p-4">
            <div class="bg-white rounded-lg shadow-xl border border-zinc-100 overflow-hidden relative">
                <button onclick="toggleAuthModal()" class="absolute top-4 right-4 text-zinc-400 hover:text-zinc-900">
                    <span class="iconify" data-icon="lucide:x" data-width="18" data-stroke-width="1.5"></span>
                </button>

                <!-- Login View -->
                <div id="loginView" class="p-8">
                    <h2 class="text-xl font-medium tracking-tight mb-2">Welcome back</h2>
                    <p class="text-sm text-zinc-500 mb-6">Enter your credentials to access your account.</p>

                    <form method="POST" action="" class="flex flex-col gap-4">

                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Email address</label>
                            <input type="email" name="email" required=""
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded text-sm focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Password</label>
                            <input type="password" name="password" required=""
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded text-sm focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition-all">
                        </div>

                        <div class="flex items-center justify-between mt-1">
                            <label class="flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox">
                                <span class="text-xs text-zinc-500">Remember me</span>
                            </label>
                            <a href="#" class="text-xs text-zinc-500 hover:text-zinc-900">Forgot password?</a>
                        </div>

                        <button type="submit" name="login_btn"
                            class="mt-2 w-full bg-zinc-900 text-white py-2 rounded text-sm font-medium hover:bg-zinc-800 transition-colors">Sign
                            in</button>
                    </form>

                    <div class="mt-6 text-center pt-6 border-t border-zinc-100">
                        <p class="text-xs text-zinc-500">
                            Don't have an account?
                            <button onclick="switchView('register')"
                                class="text-zinc-900 font-medium hover:underline">Register</button>
                        </p>
                    </div>
                </div>

                <!-- Register View -->
                <div id="registerView" class="p-8 hidden">
                    <h2 class="text-xl font-medium tracking-tight mb-2">Create account</h2>
                    <p class="text-sm text-zinc-500 mb-6">Join SSSK for exclusive member benefits.</p>

                    <form method="POST" action="" class="flex flex-col gap-4">

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-zinc-700 mb-1.5">First name</label>
                                <input type="text" name="firstname" required
                                    class="w-full px-3 py-2 bg-zinc-50 border rounded">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-zinc-700 mb-1.5">Last name</label>
                                <input type="text" name="lastname" required
                                    class="w-full px-3 py-2 bg-zinc-50 border rounded">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Email</label>
                            <input type="email" name="email" required
                                class="w-full px-3 py-2 bg-zinc-50 border rounded">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Phone</label>
                            <input type="text" name="phone" required class="w-full px-3 py-2 bg-zinc-50 border rounded">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Password</label>
                            <input type="password" name="password" required
                                class="w-full px-3 py-2 bg-zinc-50 border rounded">
                        </div>

                        <button type="submit" name="get_submit"
                            class="mt-2 w-full bg-zinc-900 text-white py-2 rounded text-sm font-medium">
                            Create account
                        </button>
                    </form>


                    <div class="mt-6 text-center pt-6 border-t border-zinc-100">
                        <p class="text-xs text-zinc-500">
                            Already a member?
                            <button onclick="switchView('login')" class="text-zinc-900 font-medium hover:underline">Sign
                                in</button>
                        </p>
                    </div>
                </div>

                <!-- Profile View (Simulated Authenticated State) -->
                <!-- Main Container -->
                <div id="profile-container"
                    class="w-full max-w-sm bg-white border border-zinc-200 rounded-lg shadow-sm overflow-hidden relative">
                    <input type="hidden" name="user_id" value="<?= $row['id'] ?>">


                    <!-- VIEW MODE (Your Existing Code + Edit Trigger) -->
                    <div id="profileView" class="fade-in block">
                        <div class="p-6 bg-zinc-50/50 border-b border-zinc-100 flex items-start justify-between gap-4">
                            <div class="flex items-center gap-4">

                                <!-- User Avatar -->
                                <div class="relative group cursor-pointer">
                                    <div
                                        class="h-12 w-12 rounded-full bg-zinc-200 border border-zinc-300 flex items-center justify-center overflow-hidden">

                                        <?php if (empty($row['profile_pic'])) { ?>
                                            <!-- Default icon -->
                                            <span class="iconify text-zinc-500" data-icon="lucide:user"
                                                data-width="20"></span>
                                        <?php } else { ?>
                                            <!-- Profile image -->
                                            <img src="./uploads/<?= htmlspecialchars($row['profile_pic']) ?>"
                                                class="h-full w-full object-cover" alt="User Avatar">
                                        <?php } ?>

                                    </div>
                                </div>

                                <!-- User Info -->
                                <div>
                                    <h3 class="font-medium text-zinc-900"><?= htmlspecialchars($row['name']) ?></h3>
                                    <p class="text-xs text-zinc-500"><?= htmlspecialchars($row['email']) ?></p>
                                    <p class="text-xs text-zinc-500"><?= htmlspecialchars($row['phone']) ?></p>
                                </div>
                            </div>

                            <!-- Edit Button -->
                            <button onclick="toggleEditMode()"
                                class="p-2 -mr-2 rounded-md text-zinc-400 hover:text-zinc-900 hover:bg-zinc-100 transition-all duration-200">
                                <span class="iconify" data-icon="lucide:pencil" data-width="16"></span>
                            </button>
                        </div>


                        <div class="p-2">
                            <div class="space-y-0.5">
                                <button
                                    class="w-full flex items-center justify-between p-2.5 rounded-md hover:bg-zinc-50 transition-colors group">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="p-1.5 rounded bg-zinc-50 border border-zinc-100 text-zinc-500 group-hover:text-zinc-900 group-hover:border-zinc-200 transition-colors">
                                            <span class="iconify" data-icon="lucide:package" data-width="16"></span>
                                        </div>
                                        <span
                                            class="text-sm text-zinc-600 font-medium group-hover:text-zinc-900">Orders</span>
                                    </div>
                                    <span class="iconify text-zinc-300 group-hover:text-zinc-400"
                                        data-icon="lucide:chevron-right" data-width="14"></span>
                                </button>

                                <button
                                    class="w-full flex items-center justify-between p-2.5 rounded-md hover:bg-zinc-50 transition-colors group">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="p-1.5 rounded bg-zinc-50 border border-zinc-100 text-zinc-500 group-hover:text-zinc-900 group-hover:border-zinc-200 transition-colors">
                                            <span class="iconify" data-icon="lucide:heart" data-width="16"></span>
                                        </div>
                                        <span
                                            class="text-sm text-zinc-600 font-medium group-hover:text-zinc-900">Wishlist</span>
                                    </div>
                                    <span class="iconify text-zinc-300 group-hover:text-zinc-400"
                                        data-icon="lucide:chevron-right" data-width="14"></span>
                                </button>

                                <button
                                    class="w-full flex items-center justify-between p-2.5 rounded-md hover:bg-zinc-50 transition-colors group">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="p-1.5 rounded bg-zinc-50 border border-zinc-100 text-zinc-500 group-hover:text-zinc-900 group-hover:border-zinc-200 transition-colors">
                                            <span class="iconify" data-icon="lucide:settings" data-width="16"></span>
                                        </div>
                                        <span
                                            class="text-sm text-zinc-600 font-medium group-hover:text-zinc-900">Settings</span>
                                    </div>
                                    <span class="iconify text-zinc-300 group-hover:text-zinc-400"
                                        data-icon="lucide:chevron-right" data-width="14"></span>
                                </button>
                            </div>

                            <div class="mt-4 pt-3 border-t border-zinc-100 px-2 pb-2">
                                <a href="logout.php"
                                    class="w-full flex items-center justify-center gap-2 p-2.5 text-xs text-red-600 hover:bg-red-50 hover:text-red-700 hover:border-red-100 border border-transparent rounded-md transition-all font-medium">
                                    <span class="iconify" data-icon="lucide:log-out" data-width="14"></span> Sign out
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- EDIT MODE (Hidden by default) -->
                    <div id="editView" class="hidden h-full flex flex-col bg-white">
                        <!-- Header -->
                        <div class="px-6 py-4 border-b border-zinc-100 flex items-center justify-between bg-zinc-50/50">
                            <h3 class="font-medium text-zinc-900 tracking-tight">Edit Profile</h3>
                            <button type="button" onclick="toggleEditMode()"
                                class="text-zinc-400 hover:text-zinc-700 transition-colors">
                                <span class="iconify" data-icon="lucide:x" data-width="18"></span>
                            </button>
                        </div>

                        <!-- Form -->
                        <form action="" method="POST" enctype="multipart/form-data"
                            class="flex-1 overflow-y-auto p-6 space-y-5">
                            <input type="hidden" name="user_id" value="<?= $row['id'] ?>">



                            <!-- Profile Picture Upload -->
                            <div class="flex flex-col items-center justify-center mb-6">
                                <div class="relative group">
                                    <div
                                        class="h-20 w-20 rounded-full bg-zinc-100 border border-zinc-200 flex items-center justify-center overflow-hidden shadow-inner">

                                        <!-- Default icon -->
                                        <?php if (empty($row['profile_pic'])) { ?>
                                            <span class="iconify text-zinc-300" data-icon="lucide:user"
                                                data-width="32"></span>
                                        <?php } ?>

                                        <!-- Profile image -->
                                        <?php if (!empty($row['profile_pic'])) { ?>
                                            <img id="avatarPreview"
                                                src="./uploads/<?= htmlspecialchars($row['profile_pic']) ?>"
                                                class="h-full w-full object-cover" />
                                        <?php } else { ?>
                                            <img id="avatarPreview" class="hidden h-full w-full object-cover" />
                                        <?php } ?>
                                    </div>

                                    <label for="profilePic"
                                        class="absolute bottom-0 right-0 p-1.5 bg-zinc-900 text-white rounded-full cursor-pointer hover:bg-zinc-700 transition-colors shadow-sm ring-2 ring-white">
                                        <span class="iconify" data-icon="lucide:camera" data-width="12"></span>
                                        <input type="file" id="profilePic" name="profile_pic" class="hidden"
                                            accept="image/*" onchange="previewImage(this)">
                                    </label>
                                </div>

                                <p class="mt-2 text-xs text-zinc-400 font-medium">Tap icon to change</p>
                            </div>


                            <!-- Personal Details -->
                            <div class="space-y-4">
                                <div class="space-y-1.5">

                                    <label
                                        class="text-xs font-medium text-zinc-500 uppercase tracking-wider ml-0.5">Full
                                        Name</label>
                                    <input type="text" name="name"
                                        class="w-full bg-zinc-50 border border-zinc-200 text-zinc-900 text-sm rounded-md focus:ring-1 focus:ring-zinc-400 focus:border-zinc-400 block w-full p-2.5 outline-none transition-all placeholder:text-zinc-300 shadow-sm"
                                        placeholder="Your name" value="<?= $row['name'] ?>">
                                </div>

                                <!-- Address Section -->
                                <div class="space-y-1.5">
                                    <label
                                        class="text-xs font-medium text-zinc-500 uppercase tracking-wider ml-0.5">Address</label>
                                    <textarea name="address" rows="2"
                                        class="w-full bg-zinc-50 border border-zinc-200 text-zinc-900 text-sm rounded-md focus:ring-1 focus:ring-zinc-400 focus:border-zinc-400 block w-full p-2.5 outline-none transition-all placeholder:text-zinc-300 resize-none shadow-sm"
                                        placeholder="Street address, apartment, etc."><?= $row['address'] ?></textarea>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-1.5">
                                        <label
                                            class="text-xs font-medium text-zinc-500 uppercase tracking-wider ml-0.5">City</label>
                                        <input type="text" name="city" value="<?= $row['city'] ?>"
                                            class="w-full bg-zinc-50 border border-zinc-200 text-zinc-900 text-sm rounded-md focus:ring-1 focus:ring-zinc-400 focus:border-zinc-400 block w-full p-2.5 outline-none transition-all placeholder:text-zinc-300 shadow-sm"
                                            placeholder="New York">
                                    </div>
                                    <div class="space-y-1.5">
                                        <label
                                            class="text-xs font-medium text-zinc-500 uppercase tracking-wider ml-0.5">Pin
                                            Code</label>
                                        <input type="text" name="pincode" value="<?= $row['pincode'] ?>"
                                            class="w-full bg-zinc-50 border border-zinc-200 text-zinc-900 text-sm rounded-md focus:ring-1 focus:ring-zinc-400 focus:border-zinc-400 block w-full p-2.5 outline-none transition-all placeholder:text-zinc-300 shadow-sm"
                                            placeholder="10001">
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="pt-4 flex items-center gap-3">
                                <button type="button" onclick="toggleEditMode()"
                                    class="flex-1 py-2.5 px-4 bg-white border border-zinc-200 text-zinc-600 text-sm font-medium rounded-md hover:bg-zinc-50 hover:text-zinc-900 transition-colors focus:outline-none focus:ring-2 focus:ring-zinc-100">
                                    Cancel
                                </button>
                                <button type="submit" name="update_user"
                                    class="flex-1 py-2.5 px-4 bg-zinc-900 text-zinc-50 text-sm font-medium rounded-md hover:bg-zinc-800 transition-all shadow-sm flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-zinc-900">
                                    <span>Save Changes</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script>
        function toggleEditMode() {
            const viewMode = document.getElementById('profileView');
            const editMode = document.getElementById('editView');

            if (viewMode.classList.contains('hidden')) {
                // Show View, Hide Edit
                editMode.classList.add('hidden');
                viewMode.classList.remove('hidden');
                viewMode.classList.add('fade-in');
            } else {
                // Show Edit, Hide View
                viewMode.classList.add('hidden');
                viewMode.classList.remove('hidden'); // bug fix logic
                viewMode.classList.add('hidden');
                editMode.classList.remove('hidden');
                editMode.classList.add('fade-in');
            }
        }

        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    const img = document.getElementById('avatarPreview');
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    // Hide the default icon
                    img.previousElementSibling.style.display = 'none';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Simple state management for the UI
        let isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;

        function toggleAuthModal() {
            const modal = document.getElementById('authModal');

            if (modal.classList.contains('hidden')) {
                // OPEN MODAL
                modal.classList.remove('hidden', 'pointer-events-none');

                if (isLoggedIn) {
                    switchView('profile');
                } else {
                    switchView('login');
                }
            } else {
                // CLOSE MODAL
                modal.classList.add('hidden', 'pointer-events-none');
            }
        }

        function switchView(viewName) {
            document.getElementById('loginView').classList.add('hidden');
            document.getElementById('registerView').classList.add('hidden');
            document.getElementById('profileView').classList.add('hidden');

            document.getElementById(viewName + 'View').classList.remove('hidden');
        }

        function handleLogin(e) {
            e.preventDefault();
            // Simulate API call
            const btn = e.target.querySelector('button[type="submit"]');
            const originalText = btn.innerText;
            btn.innerText = "Processing...";
            btn.disabled = true;

            setTimeout(() => {
                isLoggedIn = true;
                btn.innerText = originalText;
                btn.disabled = false;
                switchView('profile');
            }, 800);
        }

        function handleLogout() {
            isLoggedIn = false;
            switchView('login');
        }

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 20) {
                nav.classList.add('shadow-sm');
                nav.classList.replace('bg-white/80', 'bg-white/95');
            } else {
                nav.classList.remove('shadow-sm');
                nav.classList.replace('bg-white/95', 'bg-white/80');
            }
        });
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    const img = document.getElementById('avatarPreview');
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                };

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    <!-- Scroll behavior script -->
    <script>
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 20) {
                nav.classList.add('shadow-sm');
                nav.classList.replace('bg-white/80', 'bg-white/95');
            } else {
                nav.classList.remove('shadow-sm');
                nav.classList.replace('bg-white/95', 'bg-white/80');
            }
        });
    </script>
    <script>
        document.body.classList.remove("overflow-hidden");
        document.documentElement.classList.remove("overflow-hidden");
    </script>


</body>
<?php if (!empty($msg)) { ?>
    <div style="padding:10px; background:#fee; color:#900; text-align:center;">
        <?= htmlspecialchars($msg) ?>
    </div>
<?php } ?>


</html>