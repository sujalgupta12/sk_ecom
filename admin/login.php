<?php
session_start();
require("./config/db_connection.php");


if (isset($_SESSION['adminId'])) {
    header("Location: index.php");
    exit();
}


if (isset($_POST['login_admin'])) {
      $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email' AND password='$password'");


    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['adminName'] = $row['name'];
        $_SESSION['adminEmail'] = $row['email'];
        $_SESSION['adminId'] = $row['id'];
        header("Location: index.php");
    } else {
        echo "<script>alert('Invalid admin credentials');</script>";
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
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="antialiased selection:bg-white/10 selection:text-white">

    <!-- LOGIN VIEW -->
    <div id="login-view" class="flex min-h-screen flex-col items-center justify-center bg-background px-4">
        
        <div class="w-full max-w-[380px] space-y-6 fade-in">
            <!-- Header -->
            <div class="flex flex-col items-center text-center space-y-2">
                <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-white text-black shadow-[0_0_20px_rgba(255,255,255,0.3)]">
                    <span class="font-bold text-base tracking-tighter">NX</span>
                </div>
                <h1 class="text-2xl font-semibold tracking-tight text-white">Welcome back</h1>
                <p class="text-sm text-neutral-500">Enter your email to sign in to your account</p>
            </div>

            <!-- Form -->
            <div class="space-y-4">
                <form action="" method="post" >
                <div class="space-y-2">
                    <label class="text-xs font-medium text-neutral-300">Email</label>
                    <input name="email" type="email" placeholder="name@example.com" class="h-10 w-full rounded-md border border-border bg-surface px-3 py-2 text-sm text-white placeholder-neutral-600 focus:border-neutral-500 focus:outline-none focus:ring-1 focus:ring-neutral-500 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-medium text-neutral-300">Password</label>
                    <input type="password" name="password" placeholder="••••••••" class="h-10 w-full rounded-md border border-border bg-surface px-3 py-2 text-sm text-white placeholder-neutral-600 focus:border-neutral-500 focus:outline-none focus:ring-1 focus:ring-neutral-500 transition-all">
                </div>
                <button name="login_admin" class="inline-flex h-10 w-full items-center justify-center rounded-md bg-white px-8 text-sm font-medium text-black transition-colors hover:bg-neutral-200 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50">
                    Sign In with Email
                </button>
                </form>
            </div>

            <!-- Divider -->
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <span class="w-full border-t border-border"></span>
                </div>
                <div class="relative flex justify-center text-xs uppercase">
                    <span class="bg-background px-2 text-neutral-500">Or continue with</span>
                </div>
            </div>

            <!-- Social -->
            <button type="button" class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-md border border-border bg-surface px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-neutral-800 focus:outline-none">
                <iconify-icon icon="lucide:github" width="16"></iconify-icon>
                GitHub
            </button>

            <p class="px-8 text-center text-xs text-neutral-500">
                By clicking continue, you agree to our <a href="#" class="underline underline-offset-4 hover:text-white">Terms of Service</a> and <a href="#" class="underline underline-offset-4 hover:text-white">Privacy Policy</a>.
            </p>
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
        // Simple toggle for demo purposes
        function toggleView() {
            const loginView = document.getElementById('login-view');
            const dashboardView = document.getElementById('dashboard-view');
            
            if (loginView.classList.contains('hidden')) {
                loginView.classList.remove('hidden');
                dashboardView.classList.add('hidden');
            } else {
                loginView.classList.add('hidden');
                dashboardView.classList.remove('hidden');
                dashboardView.classList.add('flex');
            }
        }
    </script>
</body>
</html>