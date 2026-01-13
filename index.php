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
                                             <span onclick="toggleAuthModal()" class="iconify" data-icon="lucide:user" data-width="20" data-stroke-width="1.5"></span>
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
    <main class="pt-16 min-h-screen">

        <!-- Hero Section -->
        <section class="relative w-full h-[85vh] flex items-center justify-center overflow-hidden bg-zinc-50">
            <div class="absolute inset-0 z-0 opacity-90">
                <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?q=80&amp;w=2070&amp;auto=format&amp;fit=crop"
                    alt="Hero" class="w-full h-full object-cover grayscale brightness-110 contrast-[0.9]">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-white via-white/20 to-transparent z-10"></div>

            <div class="relative z-20 text-center max-w-3xl px-6 fade-enter-active">
                <span
                    class="inline-block py-1 px-3 border border-zinc-300 rounded-full text-xs font-medium uppercase tracking-wider bg-white/50 backdrop-blur-sm mb-6 text-zinc-800">
                    SS24 Collection
                </span>
                <h1 class="text-5xl md:text-7xl font-semibold tracking-tighter text-zinc-900 mb-6 leading-[0.95]">
                    Refined essentials for the modern silhouette.
                </h1>
                <p class="text-zinc-600 text-lg md:text-xl font-light tracking-tight mb-10 max-w-xl mx-auto">
                    Meticulously crafted garments designed for longevity and understated elegance.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button
                        class="bg-zinc-900 text-white px-8 py-3 rounded text-sm font-medium hover:bg-zinc-800 transition-all flex items-center justify-center gap-2">
                        Shop Collection
                        <span class="iconify" data-icon="lucide:arrow-right" data-width="16"
                            data-stroke-width="1.5"></span>
                    </button>
                    <button
                        class="bg-white border border-zinc-200 text-zinc-900 px-8 py-3 rounded text-sm font-medium hover:bg-zinc-50 transition-all">
                        View Lookbook
                    </button>
                </div>
            </div>
        </section>

        <!-- Categories / Filters -->
        <section class="max-w-7xl mx-auto px-6 py-12 border-b border-zinc-100">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-xl font-medium tracking-tight">Curated Categories</h2>
                <a href="#" class="text-sm text-zinc-500 hover:text-zinc-900 flex items-center gap-1">
                    View all <span class="iconify" data-icon="lucide:chevron-right" data-width="14"
                        data-stroke-width="1.5"></span>
                </a>
            </div>
            <div class="flex gap-4 overflow-x-auto no-scrollbar pb-4">
                <button class="whitespace-nowrap px-6 py-2 bg-zinc-900 text-white rounded text-sm font-medium">All
                    Items</button>
                <button
                    class="whitespace-nowrap px-6 py-2 bg-white border border-zinc-200 text-zinc-600 rounded text-sm font-medium hover:border-zinc-400 hover:text-zinc-900 transition-colors">Outerwear</button>
                <button
                    class="whitespace-nowrap px-6 py-2 bg-white border border-zinc-200 text-zinc-600 rounded text-sm font-medium hover:border-zinc-400 hover:text-zinc-900 transition-colors">Knitwear</button>
                <button
                    class="whitespace-nowrap px-6 py-2 bg-white border border-zinc-200 text-zinc-600 rounded text-sm font-medium hover:border-zinc-400 hover:text-zinc-900 transition-colors">Trousers</button>
                <button
                    class="whitespace-nowrap px-6 py-2 bg-white border border-zinc-200 text-zinc-600 rounded text-sm font-medium hover:border-zinc-400 hover:text-zinc-900 transition-colors">Accessories</button>
                <button
                    class="whitespace-nowrap px-6 py-2 bg-white border border-zinc-200 text-zinc-600 rounded text-sm font-medium hover:border-zinc-400 hover:text-zinc-900 transition-colors">Footwear</button>
            </div>
        </section>

        <!-- Product Grid -->
        <section class="max-w-7xl mx-auto px-6 py-16" id="products">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-12">

                <!-- Product Card 1 -->
                <div class="group cursor-pointer">
                    <div class="relative w-full aspect-[3/4] overflow-hidden bg-zinc-100 rounded mb-4">
                        <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?q=80&amp;w=1936&amp;auto=format&amp;fit=crop"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                            alt="Product">
                        <button
                            class="absolute bottom-4 right-4 bg-white p-2 rounded-full shadow-sm opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <span class="iconify text-zinc-900" data-icon="lucide:plus" data-width="20"
                                data-stroke-width="1.5"></span>
                        </button>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-sm font-medium text-zinc-900 tracking-tight">Structured Wool Coat</h3>
                            <p class="text-xs text-zinc-500 mt-1">Charcoal / Wool</p>
                        </div>
                        <span class="text-sm font-medium text-zinc-900">$320</span>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="group cursor-pointer">
                    <div class="relative w-full aspect-[3/4] overflow-hidden bg-zinc-100 rounded mb-4">
                        <img src="https://images.unsplash.com/photo-1576566588028-4147f3842f27?q=80&amp;w=1964&amp;auto=format&amp;fit=crop"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                            alt="Product">
                        <button
                            class="absolute bottom-4 right-4 bg-white p-2 rounded-full shadow-sm opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <span class="iconify text-zinc-900" data-icon="lucide:plus" data-width="20"
                                data-stroke-width="1.5"></span>
                        </button>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-sm font-medium text-zinc-900 tracking-tight">Cotton Oxford Shirt</h3>
                            <p class="text-xs text-zinc-500 mt-1">White / Cotton</p>
                        </div>
                        <span class="text-sm font-medium text-zinc-900">$120</span>
                    </div>
                </div>

                <!-- Product Card 3 -->
                <div class="group cursor-pointer">
                    <div class="relative w-full aspect-[3/4] overflow-hidden bg-zinc-100 rounded mb-4">
                        <img src="https://images.unsplash.com/photo-1550995694-03e0596b998b?q=80&amp;w=2070&amp;auto=format&amp;fit=crop"
                            class="w-full h-full object-cover grayscale transition-transform duration-700 group-hover:scale-105"
                            alt="Product">
                        <button
                            class="absolute bottom-4 right-4 bg-white p-2 rounded-full shadow-sm opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <span class="iconify text-zinc-900" data-icon="lucide:plus" data-width="20"
                                data-stroke-width="1.5"></span>
                        </button>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-sm font-medium text-zinc-900 tracking-tight">Pleated Trousers</h3>
                            <p class="text-xs text-zinc-500 mt-1">Black / Poly-blend</p>
                        </div>
                        <span class="text-sm font-medium text-zinc-900">$180</span>
                    </div>
                </div>

                <!-- Product Card 4 -->
                <div class="group cursor-pointer">
                    <div class="relative w-full aspect-[3/4] overflow-hidden bg-zinc-100 rounded mb-4">
                        <img src="https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?q=80&amp;w=2012&amp;auto=format&amp;fit=crop"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                            alt="Product">
                        <button
                            class="absolute bottom-4 right-4 bg-white p-2 rounded-full shadow-sm opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <span class="iconify text-zinc-900" data-icon="lucide:plus" data-width="20"
                                data-stroke-width="1.5"></span>
                        </button>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-sm font-medium text-zinc-900 tracking-tight">Leather Low-Tops</h3>
                            <p class="text-xs text-zinc-500 mt-1">Cream / Leather</p>
                        </div>
                        <span class="text-sm font-medium text-zinc-900">$240</span>
                    </div>
                </div>

                <!-- Product Card 5 -->
                <div class="group cursor-pointer">
                    <div class="relative w-full aspect-[3/4] overflow-hidden bg-zinc-100 rounded mb-4">
                        <img src="https://images.unsplash.com/photo-1434389677669-e08b4cac3105?q=80&amp;w=2010&amp;auto=format&amp;fit=crop"
                            class="w-full h-full object-cover grayscale transition-transform duration-700 group-hover:scale-105"
                            alt="Product">
                        <button
                            class="absolute bottom-4 right-4 bg-white p-2 rounded-full shadow-sm opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <span class="iconify text-zinc-900" data-icon="lucide:plus" data-width="20"
                                data-stroke-width="1.5"></span>
                        </button>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-sm font-medium text-zinc-900 tracking-tight">Merino Turtleneck</h3>
                            <p class="text-xs text-zinc-500 mt-1">Light Grey / Merino</p>
                        </div>
                        <span class="text-sm font-medium text-zinc-900">$140</span>
                    </div>
                </div>

                <!-- Product Card 6 -->
                <div class="group cursor-pointer">
                    <div class="relative w-full aspect-[3/4] overflow-hidden bg-zinc-100 rounded mb-4">
                        <img src="https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?q=80&amp;w=1887&amp;auto=format&amp;fit=crop"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                            alt="Product">
                        <button
                            class="absolute bottom-4 right-4 bg-white p-2 rounded-full shadow-sm opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <span class="iconify text-zinc-900" data-icon="lucide:plus" data-width="20"
                                data-stroke-width="1.5"></span>
                        </button>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-sm font-medium text-zinc-900 tracking-tight">Oversized Blazer</h3>
                            <p class="text-xs text-zinc-500 mt-1">Tan / Linen</p>
                        </div>
                        <span class="text-sm font-medium text-zinc-900">$290</span>
                    </div>
                </div>

                <!-- Product Card 7 -->
                <div class="group cursor-pointer">
                    <div class="relative w-full aspect-[3/4] overflow-hidden bg-zinc-100 rounded mb-4">
                        <img src="https://images.unsplash.com/photo-1584370848010-d7cc637703ef?q=80&amp;w=1887&amp;auto=format&amp;fit=crop"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                            alt="Product">
                        <button
                            class="absolute bottom-4 right-4 bg-white p-2 rounded-full shadow-sm opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <span class="iconify text-zinc-900" data-icon="lucide:plus" data-width="20"
                                data-stroke-width="1.5"></span>
                        </button>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-sm font-medium text-zinc-900 tracking-tight">Technical Parka</h3>
                            <p class="text-xs text-zinc-500 mt-1">Olive / Nylon</p>
                        </div>
                        <span class="text-sm font-medium text-zinc-900">$450</span>
                    </div>
                </div>

                <!-- Product Card 8 -->
                <div class="group cursor-pointer">
                    <div class="relative w-full aspect-[3/4] overflow-hidden bg-zinc-100 rounded mb-4">
                        <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&amp;w=2070&amp;auto=format&amp;fit=crop"
                            class="w-full h-full object-cover grayscale transition-transform duration-700 group-hover:scale-105"
                            alt="Product">
                        <button
                            class="absolute bottom-4 right-4 bg-white p-2 rounded-full shadow-sm opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <span class="iconify text-zinc-900" data-icon="lucide:plus" data-width="20"
                                data-stroke-width="1.5"></span>
                        </button>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-sm font-medium text-zinc-900 tracking-tight">Silk Scarf</h3>
                            <p class="text-xs text-zinc-500 mt-1">Patterned / Silk</p>
                        </div>
                        <span class="text-sm font-medium text-zinc-900">$95</span>
                    </div>
                </div>
            </div>

            <div class="mt-20 text-center">
                <button
                    class="border-b border-zinc-900 pb-1 text-sm font-medium text-zinc-900 hover:text-zinc-600 hover:border-zinc-600 transition-colors">
                    Load more products
                </button>
            </div>
        </section>

        <!-- Newsletter -->
        <section class="bg-zinc-50 py-24 border-t border-zinc-200">
            <div class="max-w-xl mx-auto px-6 text-center">
                <h2 class="text-2xl font-medium tracking-tight mb-2">Join the inner circle</h2>
                <p class="text-zinc-500 text-sm mb-6">Receive early access to new drops and exclusive editorial content.
                </p>
                <form class="flex gap-2">
                    <input type="email" placeholder="email@address.com"
                        class="flex-1 bg-white border border-zinc-200 px-4 py-2 rounded text-sm outline-none focus:border-zinc-900 transition-colors placeholder:text-zinc-400">
                    <button type="submit"
                        class="bg-zinc-900 text-white px-4 py-2 rounded text-sm font-medium hover:bg-zinc-800 transition-colors">Subscribe</button>
                </form>
            </div>
        </section>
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

</body>
<?php if (!empty($msg)) { ?>
    <div style="padding:10px; background:#fee; color:#900; text-align:center;">
        <?= htmlspecialchars($msg) ?>
    </div>
<?php } ?>


</html>