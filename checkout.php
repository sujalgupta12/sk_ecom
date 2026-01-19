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

$sql5 = "SELECT * FROM products ORDER BY updated_at DESC";
$result5 = mysqli_query($conn, $sql5);
$row5 = mysqli_fetch_assoc($result5);

if (isset($_POST['add_cart'])) {

    if (!isset($_SESSION['user_id'])) {
        die("Login required");

    }

    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];

    $sql7 = "
        INSERT INTO cart (user_id, product_id, quantity)
        VALUES (?, ?, 1)
        ON DUPLICATE KEY UPDATE quantity = quantity + 1
    ";

    $stmt = $conn->prepare($sql7);
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();

    echo "<script>alert('Product added to cart');</script>";
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch cart again (IMPORTANT)
$sql = "
SELECT cart.quantity, products.name, products.price
FROM cart
JOIN products ON cart.product_id = products.id
WHERE cart.user_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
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
            <a href="#" class="text-lg font-semibold tracking-tighter uppercase z-50">
                SSSK <span class="text-zinc-400">E-Commerce</span>
            </a>

            <!-- Desktop Links -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-zinc-500">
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
                <?php if (isset($_SESSION['user_id'])) { ?>
                    <a href="cart.php">
                    <?php } else { ?>
                        <a href="#" onclick="toggleAuthModal();">
                        <?php } ?>

                        <button class="p-2 text-zinc-500 hover:text-zinc-900 transition-colors relative">
                            <span class="iconify" data-icon="lucide:shopping-bag" data-width="20"></span>
                            <span class="absolute top-1.5 right-1 h-2 w-2 bg-zinc-900 rounded-full"></span>
                        </button>
                    </a>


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
                                <img onclick="toggleAuthModal()"
                                    src="./uploads/<?= htmlspecialchars($row['profile_pic']) ?>"
                                    class="h-full w-full object-cover" alt="User Avatar">
                            <?php } ?>

                        </div>
                    </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16 min-h-screen">
        <div class="flex min-h-screen flex-col lg:flex-row pt-16">

            <!-- Left Column: Forms -->
            <div class="flex-1 px-4 py-8 sm:px-6 lg:px-8 lg:py-12 xl:px-16 order-2 lg:order-1">
                <div class="mx-auto max-w-lg lg:mx-0 lg:max-w-none">

                    <!-- Header / Logo -->
                    <div class="mb-10 flex items-center justify-between">
                        <!-- Brand -->
                        <a href="#" class="text-lg font-semibold tracking-tighter uppercase z-50">
                            SSSK <span class="text-zinc-400">E-Commerce</span>
                        </a>
                        <a href="#"
                            class="flex items-center gap-2 text-xs font-medium text-neutral-500 hover:text-neutral-900 transition-colors">
                            <span class="iconify" data-icon="lucide:arrow-left" data-width="14"></span>
                            Back to Cart
                        </a>
                    </div>

                    <!-- Breadcrumbs -->
                    <nav class="mb-8 flex items-center text-xs font-medium text-neutral-500">
                        <span class="text-neutral-900">Information</span>
                        <span class="iconify mx-2" data-icon="lucide:chevron-right" data-width="12"></span>
                        <span>Shipping</span>
                        <span class="iconify mx-2" data-icon="lucide:chevron-right" data-width="12"></span>
                        <span>Payment</span>
                    </nav>

                    <form class="space-y-10" method="POST">

                        <!-- Contact Section -->
                        <section aria-labelledby="contact-heading">
                            <h2 id="contact-heading" class="text-lg font-medium tracking-tight text-neutral-900 mb-4">
                                Contact Information</h2>
                            <div class="space-y-4">
                                <div>
                                    <label for="email" class="sr-only">Email address</label>
                                    <input type="email" id="email" name="email"
                                        class="block w-full rounded-md border border-neutral-200 bg-transparent px-4 py-3 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900 sm:text-sm"
                                        placeholder="Email address">
                                </div>
                                <div class="flex items-center">
                                    <input id="newsletter" name="newsletter" type="checkbox" class="peer sr-only">
                                    <label for="newsletter"
                                        class="flex cursor-pointer items-center text-sm text-neutral-600 select-none">
                                        <div
                                            class="mr-3 flex h-4 w-4 items-center justify-center rounded border border-neutral-300 text-white transition-all peer-checked:bg-neutral-900 peer-checked:border-neutral-900">
                                            <span class="iconify opacity-0 peer-checked:opacity-100 transition-opacity"
                                                data-icon="lucide:check" data-width="10" data-stroke-width="3"></span>
                                        </div>
                                        Email me with news and offers
                                    </label>
                                </div>
                            </div>
                        </section>

                        <!-- Shipping Address -->
                        <section aria-labelledby="shipping-heading">
                            <h2 id="shipping-heading" class="text-lg font-medium tracking-tight text-neutral-900 mb-4">
                                Shipping Address</h2>
                            <div class="grid grid-cols-1 gap-y-4 gap-x-4 sm:grid-cols-2">
                                <div>
                                    <label for="first-name" class="sr-only">First name</label>
                                    <input type="text" id="first-name" name="first-name"
                                        class="block w-full rounded-md border border-neutral-200 bg-transparent px-4 py-3 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900"
                                        placeholder="First name">
                                </div>
                                <div>
                                    <label for="last-name" class="sr-only">Last name</label>
                                    <input type="text" id="last-name" name="last-name"
                                        class="block w-full rounded-md border border-neutral-200 bg-transparent px-4 py-3 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900"
                                        placeholder="Last name">
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="address" class="sr-only">Address</label>
                                    <input type="text" id="address" name="address"
                                        class="block w-full rounded-md border border-neutral-200 bg-transparent px-4 py-3 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900"
                                        placeholder="Address">
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="apartment" class="sr-only">Apartment, suite, etc.</label>
                                    <input type="text" id="apartment" name="apartment"
                                        class="block w-full rounded-md border border-neutral-200 bg-transparent px-4 py-3 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900"
                                        placeholder="Apartment, suite, etc. (optional)">
                                </div>
                                <div>
                                    <label for="city" class="sr-only">City</label>
                                    <input type="text" id="city" name="city"
                                        class="block w-full rounded-md border border-neutral-200 bg-transparent px-4 py-3 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900"
                                        placeholder="City">
                                </div>
                                <div>
                                    <label for="country" class="sr-only">Country</label>
                                    <div class="relative">
                                        <select id="country" name="country"
                                            class="block w-full appearance-none rounded-md border border-neutral-200 bg-transparent px-4 py-3 text-sm shadow-sm focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900">
                                            <option>United States</option>
                                            <option>Canada</option>
                                            <option>Mexico</option>
                                        </select>
                                        <div
                                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-neutral-500">
                                            <span class="iconify" data-icon="lucide:chevron-down"
                                                data-width="16"></span>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label for="state" class="sr-only">State / Province</label>
                                    <input type="text" id="state" name="state"
                                        class="block w-full rounded-md border border-neutral-200 bg-transparent px-4 py-3 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900"
                                        placeholder="State / Province">
                                </div>
                                <div>
                                    <label for="postal-code" class="sr-only">Postal code</label>
                                    <input type="text" id="postal-code" name="postal-code"
                                        class="block w-full rounded-md border border-neutral-200 bg-transparent px-4 py-3 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900"
                                        placeholder="Postal code">
                                </div>
                            </div>
                        </section>

                        <!-- Shipping Method -->
                        <section>
                            <h2 class="text-lg font-medium tracking-tight text-neutral-900 mb-4">Shipping Method</h2>
                            <div class="rounded-md border border-neutral-200 overflow-hidden">
                                <!-- Standard -->
                                <label
                                    class="relative flex cursor-pointer items-center justify-between border-b border-neutral-200 p-4 hover:bg-neutral-50 transition-colors">
                                    <input type="radio" name="shipping-method" class="peer sr-only" checked>
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="h-4 w-4 rounded-full border border-neutral-300 peer-checked:border-neutral-900 peer-checked:border-[5px] transition-all">
                                        </div>
                                        <div class="text-sm font-medium text-neutral-900">Standard Shipping</div>
                                    </div>
                                    <span class="text-sm font-medium text-neutral-900">Free</span>
                                    <div
                                        class="absolute inset-0 ring-2 ring-neutral-900 ring-opacity-0 peer-checked:ring-opacity-100 pointer-events-none transition-all z-10 rounded-none sm:rounded-t-md">
                                    </div>
                                </label>
                                <!-- Express -->
                                <label
                                    class="relative flex cursor-pointer items-center justify-between p-4 hover:bg-neutral-50 transition-colors">
                                    <input type="radio" name="shipping-method" class="peer sr-only">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="h-4 w-4 rounded-full border border-neutral-300 peer-checked:border-neutral-900 peer-checked:border-[5px] transition-all">
                                        </div>
                                        <div class="text-sm font-medium text-neutral-900">Express Shipping</div>
                                    </div>
                                    <span class="text-sm font-medium text-neutral-900">$15.00</span>
                                    <div
                                        class="absolute inset-0 ring-2 ring-neutral-900 ring-opacity-0 peer-checked:ring-opacity-100 pointer-events-none transition-all z-10 rounded-none sm:rounded-b-md">
                                    </div>
                                </label>
                            </div>
                        </section>

                        <!-- Payment -->
                        <section aria-labelledby="payment-heading">
                            <h2 id="payment-heading" class="text-lg font-medium tracking-tight text-neutral-900 mb-4">
                                Payment</h2>

                            <div class="rounded-md border border-neutral-200 bg-neutral-50/50 p-4 mb-4">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="text-xs font-semibold text-neutral-500 uppercase tracking-wider">Credit
                                        Card</span>
                                    <div class="flex gap-2 text-neutral-400">
                                        <span class="iconify" data-icon="lucide:credit-card" data-width="18"></span>
                                    </div>
                                </div>
                                <div class="space-y-3">
                                    <div class="relative">
                                        <input type="text"
                                            class="peer block w-full rounded-md border border-neutral-200 bg-white px-4 py-3 pl-10 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900"
                                            placeholder="Card number">
                                        <div
                                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center px-3 text-neutral-400 peer-focus:text-neutral-900">
                                            <span class="iconify" data-icon="lucide:credit-card" data-width="16"></span>
                                        </div>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="relative w-1/2">
                                            <input type="text"
                                                class="peer block w-full rounded-md border border-neutral-200 bg-white px-4 py-3 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900"
                                                placeholder="MM / YY">
                                        </div>
                                        <div class="relative w-1/2">
                                            <input type="text"
                                                class="peer block w-full rounded-md border border-neutral-200 bg-white px-4 py-3 pr-10 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900"
                                                placeholder="CVC">
                                            <div
                                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-neutral-400">
                                                <span class="iconify" data-icon="lucide:help-circle"
                                                    data-width="16"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="text"
                                        class="block w-full rounded-md border border-neutral-200 bg-white px-4 py-3 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900"
                                        placeholder="Name on card">
                                </div>
                            </div>
                        </section>

                        <button type="submit"
                            class="group flex w-full items-center justify-center rounded-md bg-neutral-900 px-4 py-4 text-sm font-medium text-white shadow-sm transition-all hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2">
                            <span>Pay $365.00</span>
                            <span class="ml-2 iconify transition-transform group-hover:translate-x-1"
                                data-icon="lucide:arrow-right" data-width="16"></span>
                        </button>

                        <p class="text-center text-xs text-neutral-400 mt-4">
                            Secure checkout powered by Stripe. Your data is protected.
                        </p>

                    </form>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div
                class="bg-neutral-50 px-4 py-8 sm:px-6 lg:w-[480px] lg:shrink-0 lg:border-l lg:border-neutral-200 lg:px-8 lg:py-12 xl:px-12 order-1 lg:order-2 pt-16 ">
                <div class="mx-auto max-w-lg lg:mx-0">
                    <h2 class="text-lg font-medium tracking-tight text-neutral-900 mb-6 hidden lg:block">Order Summary
                    </h2>

                    <!-- Mobile Summary Toggle (Visible only on small screens) -->
                    <details class="group lg:hidden mb-6">
                        <summary
                            class="flex cursor-pointer items-center justify-between py-2 text-sm font-medium text-neutral-900 marker:content-none">
                            <span class="flex items-center gap-2">
                                <span class="iconify text-neutral-500" data-icon="lucide:shopping-bag"
                                    data-width="16"></span>
                                Show order summary
                                <span class="iconify transition-transform group-open:rotate-180"
                                    data-icon="lucide:chevron-down" data-width="14"></span>
                            </span>
                            <span class="font-semibold">$365.00</span>
                        </summary>
                        <div class="mt-4 border-t border-neutral-200 pt-4">
                            <!-- Content duplicates below structure for mobile but kept simple here for brevity, practically would use same structure -->
                            <!-- Mobile items simplified -->
                            <ul class="space-y-4">
                                <li class="flex items-start space-x-4">
                                    <div
                                        class="h-16 w-16 flex-shrink-0 overflow-hidden rounded-md border border-neutral-200 bg-white">
                                        <img src="https://hoirqrkdgbmvpwutwuwj.supabase.co/storage/v1/object/public/assets/assets/917d6f93-fb36-439a-8c48-884b67b35381_1600w.jpg"
                                            alt="Merino Wool Coat" class="h-full w-full object-cover object-center">
                                    </div>
                                    <div class="flex flex-1 flex-col">
                                        <div class="flex justify-between text-sm font-medium text-neutral-900">
                                            <h3>Merino Wool Coat</h3>
                                            <p>$240.00</p>
                                        </div>
                                        <p class="mt-1 text-xs text-neutral-500">Charcoal / M</p>
                                    </div>
                                </li>
                                <li class="flex items-start space-x-4">
                                    <div
                                        class="h-16 w-16 flex-shrink-0 overflow-hidden rounded-md border border-neutral-200 bg-white">
                                        <img src="https://images.unsplash.com/photo-1618354691373-d851c5c3a990?q=80&w=200&auto=format&fit=crop"
                                            alt="Oxford Shirt" class="h-full w-full object-cover object-center">
                                    </div>
                                    <div class="flex flex-1 flex-col">
                                        <div class="flex justify-between text-sm font-medium text-neutral-900">
                                            <h3>Classic Oxford</h3>
                                            <p>$125.00</p>
                                        </div>
                                        <p class="mt-1 text-xs text-neutral-500">White / L</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </details>

                    <!-- Desktop/Tablet Product List -->
                    <ul role="list" class="hidden lg:block space-y-6">
                        <li class="flex items-start space-x-4">
                            <div
                                class="relative h-20 w-20 flex-shrink-0 overflow-hidden rounded-md border border-neutral-200 bg-white">
                                <img src="https://hoirqrkdgbmvpwutwuwj.supabase.co/storage/v1/object/public/assets/assets/4734259a-bad7-422f-981e-ce01e79184f2_1600w.jpg"
                                    alt="Merino Wool Coat" class="h-full w-full object-cover object-center">
                                <span
                                    class="absolute right-0 top-0 flex h-5 w-5 -translate-y-1/2 translate-x-1/2 items-center justify-center rounded-full bg-neutral-500 text-[10px] font-medium text-white">1</span>
                            </div>
                            <div class="flex flex-1 flex-col">
                                <div class="flex justify-between text-sm font-medium text-neutral-900">
                                    <h3 class="tracking-tight">Merino Wool Coat</h3>
                                    <p>$240.00</p>
                                </div>
                                <p class="mt-1 text-xs text-neutral-500">Charcoal / Medium</p>
                                <p class="mt-1 text-xs text-neutral-400">Pure merino wool blend</p>
                            </div>
                        </li>
                        <li class="flex items-start space-x-4">
                            <div
                                class="relative h-20 w-20 flex-shrink-0 overflow-hidden rounded-md border border-neutral-200 bg-white">
                                <img src="https://images.unsplash.com/photo-1618354691373-d851c5c3a990?q=80&w=300&auto=format&fit=crop"
                                    alt="Oxford Shirt" class="h-full w-full object-cover object-center">
                                <span
                                    class="absolute right-0 top-0 flex h-5 w-5 -translate-y-1/2 translate-x-1/2 items-center justify-center rounded-full bg-neutral-500 text-[10px] font-medium text-white">1</span>
                            </div>
                            <div class="flex flex-1 flex-col">
                                <div class="flex justify-between text-sm font-medium text-neutral-900">
                                    <h3 class="tracking-tight">Classic Oxford</h3>
                                    <p>$125.00</p>
                                </div>
                                <p class="mt-1 text-xs text-neutral-500">White / Large</p>
                                <p class="mt-1 text-xs text-neutral-400">100% Cotton</p>
                            </div>
                        </li>
                    </ul>

                    <!-- Discount Code -->
                    <form class="mt-8 hidden lg:block">
                        <div class="flex gap-3">
                            <div class="relative flex-grow">
                                <input type="text" id="discount-code" name="discount-code"
                                    class="block w-full rounded-md border border-neutral-200 bg-white px-4 py-3 text-sm shadow-sm placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-1 focus:ring-neutral-900"
                                    placeholder="Gift card or discount code">
                            </div>
                            <button type="submit"
                                class="rounded-md border border-neutral-200 bg-white px-4 py-3 text-sm font-medium text-neutral-900 shadow-sm hover:bg-neutral-50 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">Apply</button>
                        </div>
                    </form>

                    <!-- Pricing Breakdown -->
                    <dl class="mt-8 space-y-4 border-t border-neutral-200 pt-8 text-sm text-neutral-600">
                        <div class="flex items-center justify-between">
                            <dt>Subtotal</dt>
                            <dd class="font-medium text-neutral-900">$365.00</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="flex items-center">
                                Shipping
                                <span class="ml-2 rounded-full bg-neutral-200 p-0.5 text-neutral-600"
                                    title="Calculated at next step">
                                    <span class="iconify" data-icon="lucide:help-circle" data-width="12"></span>
                                </span>
                            </dt>
                            <dd class="font-medium text-neutral-900">Free</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt>Taxes</dt>
                            <dd class="font-medium text-neutral-900">$0.00</dd>
                        </div>
                        <div class="flex items-center justify-between border-t border-neutral-200 pt-4">
                            <dt class="text-base font-medium text-neutral-900">Total</dt>
                            <dd class="text-xl font-semibold tracking-tight text-neutral-900">$365.00</dd>
                        </div>
                    </dl>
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
    <script>
        const modal = document.getElementById("product-modal");
        const modalImg = document.getElementById("modal-img");
        const modalTitle = document.getElementById("modal-title");
        const modalPrice = document.getElementById("modal-price");
        const modalMrp = document.getElementById("modal-mrp");
        const modalCategory = document.getElementById("modal-category");
        const modalColors = document.getElementById("modal-colors");

        document.querySelectorAll(".product-card").forEach(card => {
            card.addEventListener("click", () => {

                const name = card.dataset.name;
                const price = Number(card.dataset.price);
                const category = card.dataset.category || "Apparel";
                const img = card.dataset.img;
                const colors = card.dataset.color;

                modalTitle.textContent = name;
                modalPrice.textContent = "₹" + price;
                modalMrp.textContent = "₹" + Math.round(price * 1.2);
                modalCategory.textContent = category;
                modalImg.src = img;
                document.getElementById("cart_product_id").value = card.dataset.id;


                modalColors.innerHTML = "";
                if (colors) {
                    colors.split(",").forEach(color => {
                        const btn = document.createElement("button");
                        btn.className =
                            "w-8 h-8 rounded-full ring-1 ring-zinc-300 hover:ring-zinc-900 transition";
                        btn.style.backgroundColor = color.trim();

                        btn.onclick = e => {
                            e.stopPropagation();
                            document
                                .querySelectorAll("#modal-colors button")
                                .forEach(b => b.classList.remove("ring-2", "ring-zinc-900"));
                            btn.classList.add("ring-2", "ring-zinc-900");
                        };

                        modalColors.appendChild(btn);
                    });
                }

                modal.classList.remove("hidden");
                document.body.classList.add("overflow-hidden");
            });
        });

        function closeModal() {
            modal.classList.add("hidden");
            document.body.classList.remove("overflow-hidden");
        }

        document.addEventListener("keydown", e => {
            if (e.key === "Escape") closeModal();
        });
    </script>

</body>
<?php if (!empty($msg)) { ?>
    <div style="padding:10px; background:#fee; color:#900; text-align:center;">
        <?= htmlspecialchars($msg) ?>
    </div>
<?php } ?>


</html>