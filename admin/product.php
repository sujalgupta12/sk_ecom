<?php
session_start();
require("./config/db_connection.php");

if (!isset($_SESSION['adminId'])) {
  header("Location: login.php");
  exit();
}

$sql1 = "SELECT * FROM `admin`";
$result1 = mysqli_query($conn, $sql1);
$row1 = mysqli_fetch_assoc($result1);


if (isset($_POST['save_product'])) {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $category = $_POST['category'];
  $material = $_POST['material'];
  $color = $_POST['color'];
  $size_xs = $_POST['size_xs'] ?? 0;
  $size_s = $_POST['size_s'] ?? 0;
  $size_m = $_POST['size_m'] ?? 0;
  $size_l = $_POST['size_l'] ?? 0;
  $size_xl = $_POST['size_xl'] ?? 0;
  $stock_xs = $_POST['stock_xs'] ?? 0;
  $stock_s = $_POST['stock_s'] ?? 0;
  $stock_m = $_POST['stock_m'] ?? 0;
  $stock_l = $_POST['stock_l'] ?? 0;
  $stock_xl = $_POST['stock_xl'] ?? 0;

  $image = '';
  if (!empty($_FILES['profile_pic']['name'])) {
    $image = $_FILES['profile_pic']['name'];
    $tempname = $_FILES['profile_pic']['tmp_name'];
    $folder = "./uploads/" . $image;
  }



  $sql2 = "INSERT INTO products (
        name, price, category, material, color,
        size_xs, size_s, size_m, size_l, size_xl,
        stock_xs, stock_s, stock_m, stock_l, stock_xl,
        product_img
    ) VALUES (
        '$name', '$price', '$category', '$material', '$color',
        '$size_xs', '$size_s', '$size_m', '$size_l', '$size_xl',
        '$stock_xs', '$stock_s', '$stock_m', '$stock_l', '$stock_xl',
        '$image'
    )";

  $result2 = mysqli_query($conn, $sql2);

  if ($result2) {
    if ($result2 && $image !== '') {
      move_uploaded_file($tempname, $folder);
    }

    echo "<script>alert('Products added successfully');</script>";
  } else {
    die("MySQL Error: " . mysqli_error($conn));
  }
}


$sql = "SELECT * FROM products ORDER BY updated_at DESC";
$result = mysqli_query($conn, $sql);





if (isset($_POST["dlt_btn"])) {
  $id = $_POST['products_id'];
  $sql3 = "DELETE FROM products WHERE id = '$id'";
  $result3 = mysqli_query($conn, $sql3);
  if ($result3) {
    echo "<script>
      alert('Product deleted successfully');
      window.location.href = 'product.php';
    </script>";
  } else {
    echo "<script>alert('Products not deleted successfully');</script>";
  }
}

?>



<!DOCTYPE html>
<html lang="en" class="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nexus Admin - Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            background: '#0a0a0a',
            surface: '#171717',
            border: '#262626',
            accent: '#ededed',
            muted: '#a3a3a3',
          }
        }
      }
    }
  </script>
  <style>
    body {
      background-color: #050505;
      color: #d4d4d4;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    ::-webkit-scrollbar-track {
      background: transparent;
    }

    ::-webkit-scrollbar-thumb {
      background: #262626;
      border-radius: 3px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: #404040;
    }

    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    /* Fade animation */
    .fade-in {
      animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(5px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Custom scrollbar for dark theme */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    ::-webkit-scrollbar-track {
      background: transparent;
    }

    ::-webkit-scrollbar-thumb {
      background: #3F3F46;
      border-radius: 3px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: #52525B;
    }

    /* Custom Checkbox Logic - Dark Mode */
    .custom-checkbox input:checked+div {
      background-color: #FAFAFA;
      /* Zinc-50 */
      border-color: #FAFAFA;
      color: #09090B;
      /* Zinc-950 */
    }

    .custom-checkbox input:checked+div svg {
      display: block;
    }
  </style>
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #050505;
      color: #e5e5e5;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    ::-webkit-scrollbar-track {
      background: transparent;
    }

    ::-webkit-scrollbar-thumb {
      background: #333;
      border-radius: 3px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: #444;
    }

    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }

    .no-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    /* Checkbox Styles */
    .custom-checkbox input:checked+div {
      background-color: white;
      border-color: white;
      color: black;
    }

    /* Input Focus Transition */
    input,
    select,
    textarea,
    button {
      transition: all 0.2s ease;
    }
  </style>
  <style>
    /* Disabled stock input */
    .size-input:disabled {
      opacity: 0.4;
      cursor: not-allowed;
    }

    /* Invalid stock input */
    .size-input.error {
      border-color: #ef4444;
      /* red-500 */
      box-shadow: 0 0 0 1px rgba(239, 68, 68, 0.6);
      animation: shake 0.25s ease-in-out;
    }

    /* Valid stock input */
    .size-input.valid {
      border-color: #22c55e;
      /* green-500 */
      box-shadow: 0 0 0 1px rgba(34, 197, 94, 0.6);
    }

    /* Shake animation */
    @keyframes shake {
      0% {
        transform: translateX(0);
      }

      25% {
        transform: translateX(-4px);
      }

      50% {
        transform: translateX(4px);
      }

      75% {
        transform: translateX(-4px);
      }

      100% {
        transform: translateX(0);
      }
    }

    /* Checkbox hover glow */
    .size-checkbox+div:hover {
      box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.3);
    }

    /* Checked size glow */
    .size-checkbox:checked+div {
      box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.4);
    }
  </style>

</head>

<body class="antialiased selection:bg-white/10 selection:text-white">

  <!-- LOGIN VIEW -->

  <!-- DASHBOARD VIEW (Hidden by default) -->
  <div id="dashboard-view" class="flex h-screen w-full overflow-hidden fade-in">

    <!-- Sidebar -->
    <aside class="hidden w-64 flex-col border-r border-border bg-background md:flex">
      <!-- Logo -->
      <div class="flex h-16 items-center border-b border-border px-6">
        <div class="flex items-center gap-2 text-white">
          <div class="flex h-6 w-6 items-center justify-center rounded bg-white text-black">
            <span class="font-bold text-xs tracking-tighter">NX</span>
          </div>
          <span class="font-medium tracking-tight text-sm">NEXUS ADMIN</span>
        </div>
      </div>

      <!-- Nav -->
      <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
        <p class="mb-2 px-3 text-xs font-medium text-neutral-500">Platform</p>
        <a href="index.php"
          class="group flex items-center rounded-md bg-surface px-3 py-2 text-sm font-medium text-white ring-1 ring-inset ring-border transition-all hover:bg-neutral-800">
          <iconify-icon icon="lucide:layout-dashboard" width="18" height="18" stroke-width="1.5"
            class="mr-3 text-neutral-400 group-hover:text-white"></iconify-icon>
          Dashboard
        </a>
        <a href="#"
          class="group flex items-center rounded-md px-3 py-2 text-sm font-medium text-muted hover:bg-neutral-900 hover:text-white transition-colors">
          <iconify-icon icon="lucide:shopping-bag" width="18" height="18" stroke-width="1.5"
            class="mr-3 text-neutral-500 group-hover:text-white"></iconify-icon>
          Orders
          <span class="ml-auto rounded-full bg-neutral-800 px-2 py-0.5 text-xs text-white">12</span>
        </a>
        <a href="product.php"
          class="group flex items-center rounded-md px-3 py-2 text-sm font-medium text-muted hover:bg-neutral-900 hover:text-white transition-colors">
          <iconify-icon icon="lucide:package" width="18" height="18" stroke-width="1.5"
            class="mr-3 text-neutral-500 group-hover:text-white"></iconify-icon>
          Products
        </a>
        <a href="#"
          class="group flex items-center rounded-md px-3 py-2 text-sm font-medium text-muted hover:bg-neutral-900 hover:text-white transition-colors">
          <iconify-icon icon="lucide:users" width="18" height="18" stroke-width="1.5"
            class="mr-3 text-neutral-500 group-hover:text-white"></iconify-icon>
          Customers
        </a>

        <p class="mb-2 mt-8 px-3 text-xs font-medium text-neutral-500">Settings</p>
        <a href="#"
          class="group flex items-center rounded-md px-3 py-2 text-sm font-medium text-muted hover:bg-neutral-900 hover:text-white transition-colors">
          <iconify-icon icon="lucide:shield" width="18" height="18" stroke-width="1.5"
            class="mr-3 text-neutral-500 group-hover:text-white"></iconify-icon>
          Roles & Permissions
        </a>
        <a href="#"
          class="group flex items-center rounded-md px-3 py-2 text-sm font-medium text-muted hover:bg-neutral-900 hover:text-white transition-colors">
          <iconify-icon icon="lucide:settings" width="18" height="18" stroke-width="1.5"
            class="mr-3 text-neutral-500 group-hover:text-white"></iconify-icon>
          General
        </a>
      </nav>

      <!-- User Profile Bottom -->
      <div class="border-t border-border p-4">
        <input type="hidden" name="adminId" value="<?= $_SESSION['adminId'] ?>">
        <div class="flex items-center gap-3">
          <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-neutral-700 to-neutral-600 ring-1 ring-white/10">
          </div>
          <div class="flex flex-col">
            <span class="text-sm font-medium text-white">
              <?= $_SESSION['adminName'] ?>
            </span>
            <span class="text-xs text-neutral-500">
              <?= $_SESSION['adminEmail'] ?>
            </span>
          </div>
          <a href="logout.php"
            class="ml-auto flex items-center justify-center rounded text-neutral-500 hover:text-white" title="Logout">
            <iconify-icon icon="lucide:log-out" width="16" height="16" stroke-width="1.5">
            </iconify-icon>
          </a>

        </div>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="flex flex-1 flex-col overflow-hidden bg-black">

      <!-- Header -->
      <header
        class="flex h-16 items-center justify-between border-b border-border bg-background/50 px-6 backdrop-blur-xl">
        <!-- Mobile Menu Button -->
        <button class="mr-4 text-neutral-400 md:hidden">
          <iconify-icon icon="lucide:menu" width="24" height="24" stroke-width="1.5"></iconify-icon>
        </button>

        <!-- Search -->
        <div class="relative w-full max-w-sm">
          <iconify-icon icon="lucide:search" class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-500"
            width="16" stroke-width="1.5"></iconify-icon>
          <input type="text" placeholder="Search orders, users..."
            class="h-9 w-full rounded-md border border-border bg-surface pl-10 pr-4 text-sm text-white placeholder-neutral-600 focus:border-neutral-500 focus:outline-none focus:ring-0 transition-colors">
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-4">
          <button class="relative text-neutral-400 hover:text-white transition-colors">
            <iconify-icon icon="lucide:bell" width="20" height="20" stroke-width="1.5"></iconify-icon>
            <span class="absolute right-0 top-0 h-2 w-2 rounded-full bg-red-500 ring-2 ring-black"></span>
          </button>
          <a href="#" class="hidden text-xs font-medium text-neutral-500 hover:text-white sm:block">Help & Support</a>
        </div>
      </header>

      <!-- Content Scroll Area -->
      <div class="flex-1 overflow-y-auto p-6">


        <!-- Main Content -->
        <main class="flex-1 flex flex-col h-full overflow-hidden bg-black relative">
          <!-- Mobile Header -->
          <div class="md:hidden h-14 border-b border-white/5 flex items-center justify-between px-4 bg-[#080808]">
            <div class="font-semibold text-white tracking-tight">ATELIER</div>
            <button class="text-neutral-400">
              <iconify-icon icon="lucide:menu" width="20" height="20" stroke-width="1.5"></iconify-icon>
            </button>
          </div>

          <!-- Scrollable Area -->
          <div class="flex-1 overflow-y-auto no-scrollbar p-6 lg:p-10">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
              <div>
                <h1 class="text-2xl font-medium tracking-tight text-white">
                  Inventory
                </h1>
                <p class="text-sm text-neutral-500 mt-1">
                  Manage your collection, stock levels, and product details.
                </p>
              </div>
              <div class="flex items-center gap-3">
                <button
                  class="flex items-center gap-2 px-3 py-1.5 rounded-md border border-white/10 bg-transparent text-xs font-medium text-neutral-300 hover:bg-neutral-900 hover:text-white transition-all">
                  <iconify-icon icon="lucide:arrow-down-to-line" width="14" height="14"></iconify-icon>
                  Export
                </button>
                <button onclick="openModal()"
                  class="flex items-center gap-2 px-3 py-1.5 rounded-md bg-white text-black border border-white text-xs font-medium hover:bg-neutral-200 transition-all shadow-[0_0_15px_rgba(255,255,255,0.1)]">
                  <iconify-icon icon="lucide:plus" width="14" height="14"></iconify-icon>
                  Add Product
                </button>
              </div>
            </div>

            <!-- Filters -->
            <div class="mb-6 flex flex-col sm:flex-row gap-4 items-center justify-between">
              <div class="relative w-full sm:w-72 group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <iconify-icon icon="lucide:search"
                    class="text-neutral-600 group-focus-within:text-white transition-colors" width="14"
                    height="14"></iconify-icon>
                </div>
                <input type="text"
                  class="block w-full pl-9 pr-3 py-2 bg-[#0A0A0A] border border-white/10 rounded-lg text-sm text-white placeholder-neutral-600 focus:outline-none focus:border-white/30 focus:ring-0 transition-all"
                  placeholder="Search by name, SKU, or category..." />
              </div>
              <div class="flex items-center gap-2 w-full sm:w-auto overflow-x-auto">
                <button
                  class="flex items-center gap-2 px-3 py-1.5 bg-[#0A0A0A] border border-white/10 rounded-lg text-xs font-medium text-neutral-400 hover:text-white hover:border-white/20 transition-all whitespace-nowrap">
                  <iconify-icon icon="lucide:list-filter" width="14" height="14"></iconify-icon>
                  Filter
                </button>
                <div class="w-px h-4 bg-white/10 mx-1"></div>
                <button class="text-xs font-medium text-neutral-400 hover:text-white px-2">
                  All
                </button>
                <button class="text-xs font-medium text-neutral-600 hover:text-white px-2">
                  Active
                </button>
                <button class="text-xs font-medium text-neutral-600 hover:text-white px-2">
                  Drafts
                </button>
                <button class="text-xs font-medium text-neutral-600 hover:text-white px-2">
                  Archived
                </button>
              </div>
            </div>

            <!-- Table Container -->
            <div class="overflow-auto flex-1">
              <table class="w-full text-left border-collapse">
                <thead class="bg-zinc-900/95 sticky top-0 z-10 backdrop-blur-sm">
                  <tr>
                    <th class="py-3 pl-8 pr-4 w-12 border-b border-zinc-800">
                      <label class="custom-checkbox cursor-pointer relative flex items-center">
                        <input type="checkbox" class="sr-only">
                        <div
                          class="w-4 h-4 border border-zinc-700 rounded-[4px] bg-zinc-950 transition-all flex items-center justify-center hover:border-zinc-500">
                          <svg class="w-2.5 h-2.5 text-black hidden pointer-events-none" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7">
                            </path>
                          </svg>
                        </div>
                      </label>
                    </th>
                    <th
                      class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800">
                      Product</th>
                    <th
                      class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800">
                      Price</th>
                    <th
                      class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800">
                      Inventory</th>
                    <th
                      class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800">
                      Details</th>
                    <th
                      class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800">
                      Available Sizes</th>
                    <th
                      class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800 text-right">
                      Last Updated</th>
                    <th
                      class="py-3 px-4 text-xs font-medium text-zinc-500 uppercase tracking-wider border-b border-zinc-800 w-16">
                    </th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">

                  <?php while ($row = mysqli_fetch_assoc($result)) {

                    $totalStock =
                      $row['stock_xs'] +
                      $row['stock_s'] +
                      $row['stock_m'] +
                      $row['stock_l'] +
                      $row['stock_xl'];

                    // Available sizes
                    $sizes = [];
                    if ($row['size_xs'])
                      $sizes[] = 'XS';
                    if ($row['size_s'])
                      $sizes[] = 'S';
                    if ($row['size_m'])
                      $sizes[] = 'M';
                    if ($row['size_l'])
                      $sizes[] = 'L';
                    if ($row['size_xl'])
                      $sizes[] = 'XL';

                    // Stock color
                    $stockColor = $totalStock > 20 ? 'emerald' : ($totalStock > 0 ? 'amber' : 'red');
                    ?>
                    <tr class="group hover:bg-zinc-800/40 transition-colors">

                      <!-- Checkbox -->
                      <td class="py-4 pl-8 pr-4">
                        <input type="checkbox">
                      </td>

                      <!-- Product -->
                      <td class="py-4 px-4">
                        <div class="flex items-center gap-4">
                          <div class="w-10 h-10 rounded-lg bg-zinc-800 border border-zinc-700 overflow-hidden">
                            <?php if ($row['product_img']) { ?>
                              <img src="uploads/<?= $row['product_img'] ?>"
                                class="w-full h-full object-cover opacity-80 group-hover:opacity-100">
                            <?php } else { ?>
                              <div class="w-full h-full flex items-center justify-center text-zinc-600">
                                <i data-lucide="image"></i>
                              </div>
                            <?php } ?>
                          </div>
                          <div>
                            <p class="text-sm font-medium text-zinc-200 group-hover:text-white">
                              <?= htmlspecialchars($row['name']) ?>
                            </p>
                            <p class="text-xs text-zinc-500"><?= $row['category'] ?></p>
                          </div>
                        </div>
                      </td>

                      <!-- Price -->
                      <td class="py-4 px-4 text-sm text-zinc-300 font-medium">
                        ₹<?= number_format($row['price'], 2) ?>
                      </td>

                      <!-- Inventory -->
                      <td class="py-4 px-4">
                        <div class="flex items-center gap-2">
                          <div class="w-2 h-2 rounded-full bg-<?= $stockColor ?>-500"></div>
                          <span class="text-sm text-zinc-400"><?= $totalStock ?> in stock</span>
                        </div>
                        <div class="w-full max-w-[100px] bg-zinc-800 h-1 mt-1.5 rounded-full overflow-hidden">
                          <div class="bg-<?= $stockColor ?>-500 h-full"
                            style="width: <?= min(100, ($totalStock * 5)) ?>%"></div>
                        </div>
                      </td>

                      <!-- Details -->
                      <td class="py-4 px-4">
                        <div class="flex flex-col gap-1">
                          <span class="text-xs text-zinc-400 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full border border-zinc-700"
                              style="background-color: <?= strtolower($row['color']) ?>;"></span>
                            <?= $row['color'] ?>
                          </span>
                          <span class="text-xs text-zinc-500"><?= $row['material'] ?></span>
                        </div>
                      </td>

                      <!-- Sizes -->
                      <td class="py-4 px-4">
                        <div class="flex gap-1">
                          <?php foreach ($sizes as $s) { ?>
                            <span
                              class="text-[10px] font-medium px-1.5 py-0.5 rounded border border-zinc-700 text-zinc-300 bg-zinc-900">
                              <?= $s ?>
                            </span>
                          <?php } ?>
                        </div>
                      </td>

                      <!-- Updated -->
                      <td class="py-4 px-4 text-right text-sm text-zinc-500 tabular-nums">
                        <?= date('M d, Y', strtotime($row['updated_at'])) ?>
                      </td>

                      <!-- Actions -->
                      <td class="py-4 px-4 text-right">
                        <button class="p-1.5 rounded-md text-zinc-500 hover:text-white hover:bg-zinc-800">
                          <i data-lucide="more-horizontal"></i>
                        </button>
                      </td>
                      <td class="py-4 px-4 text-right">
                        <form method="POST" action="">
                          <input type="hidden" name="products_id" value="<?= $row['id'] ?>">
                          <button type="submit" name="dlt_btn"
                            class="p-1.5 rounded-md text-red-500 hover:text-red-400 hover:bg-zinc-800">
                            <iconify-icon icon="mdi:delete" style="font-size:18px;"></iconify-icon>
                          </button>
                        </form>
                      </td>
                    </tr>
                  <?php } ?>


                </tbody>

              </table>
            </div>

          </div>
        </main>

        <!-- Add Product Modal -->
        <div id="modalBackdrop" onclick="closeModal()"
          class="fixed inset-0 bg-black/80 backdrop-blur-sm z-40 hidden opacity-0 transition-opacity duration-300">
        </div>

        <div id="productModal"
          class="fixed inset-y-0 right-0 z-50 w-full md:w-[600px] bg-[#0A0A0A] border-l border-white/10 shadow-2xl transform translate-x-full transition-transform duration-300 ease-out flex flex-col hidden">
          <!-- Modal Header -->
          <div class="flex items-center justify-between px-6 py-5 border-b border-white/10 bg-[#0A0A0A]">
            <div>
              <h2 class="text-lg font-medium text-white tracking-tight">
                Add New Product
              </h2>
              <p class="text-xs text-neutral-500 mt-0.5">
                Fill in the details for the new clothing item.
              </p>
            </div>
            <button onclick="closeModal()" class="text-neutral-500 hover:text-white transition-colors">
              <iconify-icon icon="lucide:x" width="20" height="20"></iconify-icon>
            </button>
          </div>

          <!-- Modal Body -->
          <div class="flex-1 overflow-y-auto p-6 space-y-6">
            <form id="addProductForm" method="POST" enctype="multipart/form-data">

              <input type="hidden" name="save_product" value="1">

              <!-- Image Upload -->
              <div class="space-y-2">
                <label class="block text-xs font-medium text-neutral-400 uppercase tracking-wider">
                  Product Photos
                </label>

                <!-- FILE INPUT -->
                <input type="file" name="profile_pic" id="profilePicInput" class="hidden" accept="image/*">

                <!-- UPLOAD BOX -->
                <div onclick="document.getElementById('profilePicInput').click()"
                  class="relative border border-dashed border-white/10 rounded-lg p-8 flex flex-col items-center justify-center text-center hover:bg-white/[0.02] transition-colors cursor-pointer group overflow-hidden">

                  <!-- PREVIEW IMAGE -->
                  <img id="imagePreview" class="absolute inset-0 w-full h-full object-cover hidden rounded-lg" />

                  <!-- PLACEHOLDER CONTENT -->
                  <div id="uploadPlaceholder" class="relative z-10 flex flex-col items-center">
                    <div
                      class="w-10 h-10 rounded-full bg-neutral-900 border border-white/10 flex items-center justify-center mb-3 group-hover:border-white/20">
                      <iconify-icon icon="lucide:upload-cloud" width="18" height="18"
                        class="text-neutral-500 group-hover:text-white"></iconify-icon>
                    </div>

                    <span class="text-sm text-neutral-300 font-medium">Click to upload</span>
                    <span class="text-xs text-neutral-600 mt-1">
                      SVG, PNG, JPG or GIF (max. 5MB)
                    </span>
                  </div>
                </div>
              </div>


              <div class="grid grid-cols-2 gap-5">
                <!-- Name -->
                <div class="col-span-2 space-y-1.5"> <label class="block text-xs font-medium text-neutral-400"> Product
                    Name </label>
                  <input type="text" id="pName" name="name" required="" placeholder="e.g. Oversized Cotton T-Shirt"
                    class="w-full bg-[#111] border border-white/10 rounded-md px-3 py-2 text-sm text-white placeholder-neutral-700 focus:border-white/30 focus:outline-none focus:ring-0" />
                </div>
                <!-- Price -->
                <div class="space-y-1.5"> <label class="block text-xs font-medium text-neutral-400"> Price </label>
                  <div class="relative"> <span class="absolute left-3 top-2 text-neutral-600 text-sm"> ₹ </span> <input
                      type="number" name="price" id="pPrice" step="0.01" required="" placeholder="0.00"
                      class="w-full bg-[#111] border border-white/10 rounded-md pl-6 pr-3 py-2 text-sm text-white placeholder-neutral-700 focus:border-white/30 focus:outline-none focus:ring-0" />
                  </div>
                </div>
                <!-- Stock -->
                <!-- Material -->
                <div class="space-y-1.5">
                  <label class="block text-xs font-medium text-neutral-400"> Category </label>
                  <select id="pCategory" name="category"
                    class="w-full bg-[#111] border border-white/10 rounded-md px-3 py-2 text-sm text-white focus:border-white/30 focus:outline-none focus:ring-0">
                    <option value="Outerwear">Outerwear</option>
                    <option value="Tops">Tops</option>
                    <option value="Bottoms">Bottoms</option>
                    <option value="Accessories">Accessories</option>
                    <option value="Footwear">Footwear</option>
                    <option value="Apparel">Apparel</option>
                  </select>
                </div>
                <div class="space-y-1.5 col-span-2"> <label class="block text-xs font-medium text-neutral-400"> Material
                    Composition </label>
                  <input type="text" id="pMaterial" name="material" placeholder="e.g. 100% Organic Cotton"
                    class="w-full bg-[#111] border border-white/10 rounded-md px-3 py-2 text-sm text-white placeholder-neutral-700 focus:border-white/30 focus:outline-none focus:ring-0" />
                </div>
                <!-- Colors -->
                <div class="col-span-2 space-y-2">
                  <label class="block text-xs font-medium text-neutral-400"> Color
                  </label>
                  <input type="text" id="pName" name="color" required="" placeholder="e.g. color"
                    class="w-full bg-[#111] border border-white/10 rounded-md px-3 py-2 text-sm text-white placeholder-neutral-700 focus:border-white/30 focus:outline-none focus:ring-0" />

                </div>
                <!-- Sizes -->
                <!-- Available Sizes -->
                <div class="col-span-2 space-y-2">
                  <label class="block text-xs font-medium text-neutral-400"> Available
                    Sizes </label>
                  <div class="flex flex-wrap gap-2">
                    <!-- XS -->
                    <label class="cursor-pointer">
                      <input type="checkbox" name="size_xs" value="1" data-size="XS" class="peer sr-only size-checkbox">
                      <div
                        class="px-3 py-1.5 rounded border border-white/10 text-xs font-medium text-neutral-400 peer-checked:bg-white peer-checked:text-black peer-checked:border-white transition-all hover:border-white/30">
                        XS </div>
                    </label>
                    <!-- S -->
                    <label class="cursor-pointer"> <input type="checkbox" name="size_s" value="1" data-size="S"
                        class="peer sr-only size-checkbox">
                      <div
                        class="px-3 py-1.5 rounded border border-white/10 text-xs font-medium text-neutral-400 peer-checked:bg-white peer-checked:text-black peer-checked:border-white transition-all hover:border-white/30">
                        S </div>
                    </label>
                    <!-- M -->
                    <label class="cursor-pointer"> <input type="checkbox" name="size_m" value="1" data-size="M"
                        class="peer sr-only size-checkbox">
                      <div
                        class="px-3 py-1.5 rounded border border-white/10 text-xs font-medium text-neutral-400 peer-checked:bg-white peer-checked:text-black peer-checked:border-white transition-all hover:border-white/30">
                        M </div>
                    </label>
                    <!-- L -->
                    <label class="cursor-pointer"> <input type="checkbox" name="size_l" value="1" data-size="L"
                        class="peer sr-only size-checkbox" 1>
                      <div
                        class="px-3 py-1.5 rounded border border-white/10 text-xs font-medium text-neutral-400 peer-checked:bg-white peer-checked:text-black peer-checked:border-white transition-all hover:border-white/30">
                        L </div>
                    </label>
                    <!-- XL -->
                    <label class="cursor-pointer"> <input type="checkbox" name="size_xl" value="1" data-size="XL"
                        class="peer sr-only size-checkbox">
                      <div
                        class="px-3 py-1.5 rounded border border-white/10 text-xs font-medium text-neutral-400 peer-checked:bg-white peer-checked:text-black peer-checked:border-white transition-all hover:border-white/30">
                        XL </div>
                    </label>
                  </div>
                </div>
                <!-- Size Inventory -->
                <div class="col-span-2 space-y-3"> <label class="block text-xs font-medium text-neutral-400"> Size
                    Inventory </label>
                  <div class="grid grid-cols-5 gap-3">
                    <!-- XS -->
                    <div class="space-y-1.5"> <label
                        class="block text-[10px] text-neutral-500 text-center font-medium">XS</label> <input
                        type="number" name="stock_xs" data-size="XS" placeholder="0" disabled
                        class="size-input w-full bg-[#111] border border-white/10 rounded-md py-2 text-center text-sm text-white placeholder-neutral-700 focus:border-white/30 focus:outline-none transition-all opacity-40">
                    </div> <!-- S -->
                    <div class="space-y-1.5"> <label
                        class="block text-[10px] text-neutral-500 text-center font-medium">S</label> <input
                        type="number" name="stock_s" data-size="S" placeholder="0"
                        class="size-input w-full bg-[#111] border border-white/10 rounded-md py-2 text-center text-sm text-white placeholder-neutral-700 focus:border-white/30 focus:outline-none transition-all">
                    </div> <!-- M -->
                    <div class="space-y-1.5"> <label
                        class="block text-[10px] text-neutral-500 text-center font-medium">M</label> <input
                        type="number" name="stock_m" data-size="M" placeholder="0"
                        class="size-input w-full bg-[#111] border border-white/10 rounded-md py-2 text-center text-sm text-white placeholder-neutral-700 focus:border-white/30 focus:outline-none transition-all">
                    </div> <!-- L -->
                    <div class="space-y-1.5"> <label
                        class="block text-[10px] text-neutral-500 text-center font-medium">L</label> <input
                        type="number" name="stock_l" data-size="L" placeholder="0"
                        class="size-input w-full bg-[#111] border border-white/10 rounded-md py-2 text-center text-sm text-white placeholder-neutral-700 focus:border-white/30 focus:outline-none transition-all">
                    </div> <!-- XL -->
                    <div class="space-y-1.5"> <label
                        class="block text-[10px] text-neutral-500 text-center font-medium">XL</label> <input
                        type="number" name="stock_xl" data-size="XL" placeholder="0" disabled
                        class="size-input w-full bg-[#111] border border-white/10 rounded-md py-2 text-center text-sm text-white placeholder-neutral-700 focus:border-white/30 focus:outline-none transition-all opacity-40">
                    </div>
                  </div>
                </div>
              </div>



              <!-- Modal Footer -->
              <div class="p-6 border-t border-white/10 bg-[#0A0A0A] flex gap-3">
                <button onclick="closeModal()"
                  class="flex-1 px-4 py-2.5 rounded-lg border border-white/10 text-sm font-medium text-white hover:bg-white/5 transition-all">
                  Cancel
                </button>
                <button name="save_product" type="submit"
                  class="flex-1 px-4 py-2.5 rounded-lg bg-white text-sm font-medium text-black hover:bg-neutral-200 transition-all shadow-[0_0_20px_rgba(255,255,255,0.15)]">
                  Save Product </button>

              </div>
            </form>
          </div>
        </div>







        <!-- Footer -->
        <footer class="mt-8 border-t border-border py-6 text-center text-xs text-neutral-600">
          <p>&copy; 2023 Nexus Admin Panel. All rights reserved.</p>
        </footer>

      </div>
    </main>
  </div>


  <script>
    const modal = document.getElementById('productModal');
    const backdrop = document.getElementById('modalBackdrop');
    const form = document.getElementById('addProductForm');

    function openModal() {
      backdrop.classList.remove('hidden');
      modal.classList.remove('hidden');
      // Trigger reflow
      void modal.offsetWidth;

      backdrop.classList.remove('opacity-0');
      modal.classList.remove('translate-x-full');
    }

    function closeModal() {
      backdrop.classList.add('opacity-0');
      modal.classList.add('translate-x-full');

      setTimeout(() => {
        backdrop.classList.add('hidden');
        modal.classList.add('hidden');
        form.reset();
      }, 300);
    }


  </script>
  <script>
    lucide.createIcons();
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const checkboxes = document.querySelectorAll('.size-checkbox');
      const inputs = document.querySelectorAll('.size-input');

      function syncSizes() {
        inputs.forEach(input => {
          const size = input.dataset.size;
          const checkbox = document.querySelector(`.size-checkbox[data-size="${size}"]`);

          if (checkbox && checkbox.checked) {
            input.disabled = false;
            input.classList.remove('opacity-40');
          } else {
            input.disabled = true;
            input.value = '';
            input.classList.add('opacity-40');
          }
        });
      }

      syncSizes();

      checkboxes.forEach(cb => cb.addEventListener('change', syncSizes));
    });
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const checkboxes = document.querySelectorAll('.size-checkbox');
      const inputs = document.querySelectorAll('.size-input');
      const form = document.getElementById('addProductForm');

      function syncSizes() {
        inputs.forEach(input => {
          const size = input.dataset.size;
          const checkbox = document.querySelector(`.size-checkbox[data-size="${size}"]`);

          if (checkbox && checkbox.checked) {
            input.disabled = false;
            input.required = true;
            input.classList.remove('opacity-40');
          } else {
            input.disabled = true;
            input.required = false;
            input.value = '';
            input.classList.add('opacity-40');
          }
        });
      }

      syncSizes();

      checkboxes.forEach(cb => cb.addEventListener('change', syncSizes));

      // 🔒 FINAL VALIDATION BEFORE SUBMIT
      form.addEventListener('submit', (e) => {
        let valid = true;
        let errorMessage = '';

        checkboxes.forEach(cb => {
          if (cb.checked) {
            const size = cb.dataset.size;
            const input = document.querySelector(`.size-input[data-size="${size}"]`);
            const value = parseInt(input.value || 0);

            if (value < 1) {
              valid = false;
              errorMessage = `Please add at least 1 stock for size ${size}`;
              input.focus();
            }
          }
        });

        if (!valid) {
          e.preventDefault();
          alert(errorMessage);
        }
      });
    });
  </script>
  <script>
    document.getElementById('profilePicInput').addEventListener('change', function () {
      const file = this.files[0];
      if (!file) return;

      const preview = document.getElementById('imagePreview');
      const placeholder = document.getElementById('uploadPlaceholder');

      const reader = new FileReader();
      reader.onload = function (e) {
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
      };

      reader.readAsDataURL(file);
    });
  </script>



</body>

</html>