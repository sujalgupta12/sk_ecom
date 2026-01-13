<<<<<<< HEAD
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Account</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- SAME CSS AS INDEX -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/font-awesome.min.css">
<link rel="stylesheet" href="assets/css/style.css">

<style>
/* Dashboard specific tweaks aligned with Ashion */
.account-section {
    padding: 60px 0;
    background: #f5f5f5;
}

.account-sidebar {
    background: #fff;
    border: 1px solid #e5e5e5;
}

.account-sidebar a {
    display: block;
    padding: 12px 15px;
    font-size: 14px;
    color: #111;
    border-bottom: 1px solid #f0f0f0;
    text-decoration: none;
}

.account-sidebar a:hover,
.account-sidebar a.active {
    background: #f8f8f8;
    font-weight: 600;
}

.account-card {
    background: #fff;
    border: 1px solid #e5e5e5;
    padding: 25px;
}

.profile-photo {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e5e5e5;
}

.form-control {
    height: 45px;
    font-size: 14px;
}
</style>
</head>

<body>

<!-- INCLUDE YOUR HEADER HERE -->
<!-- <?php include 'header.php'; ?> -->

<section class="account-section">
    <div class="container">
        <div class="row">

            <!-- SIDEBAR -->
            <div class="col-lg-3">
                <div class="account-sidebar">
                    <a href="#" class="active">My Profile</a>
                    <a href="#">My Orders</a>
                    <a href="#">Addresses</a>
                    <a href="#">Wishlist</a>
                    <a href="#">Change Password</a>
                    <a href="logout.php" class="text-danger">Logout</a>
                </div>
            </div>

            <!-- CONTENT -->
            <div class="col-lg-9">
                <div class="account-card">

                    <h4 class="mb-4">Profile Information</h4>

                   <form method="POST" enctype="multipart/form-data">

<table class="table table-bordered align-middle">
    <tbody>

        <!-- PROFILE PHOTO -->
        <tr>
            <th width="25%">Profile Photo</th>
            <td>
                <img src="assets/img/user/default-user.png" class="profile-photo mb-2 d-block">
                <input type="file" class="form-control mt-2" name="profile_photo">
            </td>
        </tr>

        <!-- BASIC INFO -->
        <tr>
            <th>First Name</th>
            <td>
                <input type="text" class="form-control" name="first_name" placeholder="First Name">
            </td>
        </tr>

        <tr>
            <th>Last Name</th>
            <td>
                <input type="text" class="form-control" name="last_name" placeholder="Last Name">
            </td>
        </tr>

        <tr>
            <th>Email</th>
            <td>
                <input type="email" class="form-control" value="user@email.com" readonly>
            </td>
        </tr>

        <tr>
            <th>Phone Number</th>
            <td>
                <input type="text" class="form-control" name="phone" placeholder="Phone Number">
            </td>
        </tr>

        <!-- ADDRESS SECTION -->
        <tr class="table-light">
            <th colspan="2">Address</th>
        </tr>

        <tr>
            <th>Street Address</th>
            <td>
                <input type="text" class="form-control" name="street" placeholder="Street Address">
            </td>
        </tr>

        <tr>
            <th>City</th>
            <td>
                <input type="text" class="form-control" name="city" placeholder="City">
            </td>
        </tr>

        <tr>
            <th>State</th>
            <td>
                <input type="text" class="form-control" name="state" placeholder="State">
            </td>
        </tr>

        <tr>
            <th>Pincode</th>
            <td>
                <input type="text" class="form-control" name="pincode" placeholder="Pincode">
            </td>
        </tr>

        <!-- BUTTON -->
        <tr>
            <td colspan="2" class="text-end">
                <button type="submit" class="site-btn">
                    Save Changes
                </button>
            </td>
        </tr>

    </tbody>
</table>

</form>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- INCLUDE YOUR FOOTER HERE -->
<!-- <?php include 'footer.php'; ?> -->

<script src="assets/js/jquery-3.3.1.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
=======

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="user-dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6f9;
}

/* Layout */
.dashboard-container {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar {
    width: 240px;
    background: #1f2933;
    color: #fff;
    padding: 20px;
}

.logo {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar ul {
    list-style: none;
}

.sidebar ul li {
    padding: 12px;
    cursor: pointer;
    border-radius: 5px;
    margin-bottom: 8px;
}

.sidebar ul li i {
    margin-right: 10px;
}

.sidebar ul li:hover,
.sidebar ul li.active {
    background: #2563eb;
}

/* Main Content */
.main {
    flex: 1;
    padding: 20px 30px;
}

/* Topbar */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.user-img {
    border-radius: 50%;
}

/* Stats */
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
}

.stat-card p {
    font-size: 28px;
    font-weight: bold;
    margin-top: 8px;
}

.delivered {
    border-left: 5px solid #22c55e;
}

.pending {
    border-left: 5px solid #f59e0b;
}

.wallet {
    background: linear-gradient(135deg, #22c55e, #4ade80);
    color: #fff;
}

/* Orders */
.orders {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
}

.orders h3 {
    margin-bottom: 15px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 12px;
    text-align: left;
}

thead {
    background: #f1f5f9;
}

.status.delivered {
    color: #22c55e;
    font-weight: bold;
}

.status.pending {
    color: #f59e0b;
    font-weight: bold;
}

button {
    padding: 6px 12px;
    border: none;
    background: #2563eb;
    color: #fff;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #1e40af;
}

    </style>
</head>
<body>

<div class="dashboard-container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2 class="logo">ShopEase</h2>
        <ul>
            <li class="active"><i class="fa fa-home"></i> Dashboard</li>
            <li><i class="fa fa-box"></i> My Orders</li>
            <li><i class="fa fa-heart"></i> Wishlist</li>
            <li><i class="fa fa-wallet"></i> Wallet</li>
            <li><i class="fa fa-user"></i> Profile</li>
            <li><i class="fa fa-sign-out-alt"></i> Logout</li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main">

        <!-- Top Bar -->
        <header class="topbar">
            <h3>Welcome back, Rahul 👋</h3>
            <img src="https://via.placeholder.com/45" class="user-img">

          <ul>
            <a href="login.php"><button>Login</button></a>
             <a href="register.php"><button>Register</button></a>
          </ul>
            
        </header>
        <!-- Stats -->
        <section class="stats">
            <div class="stat-card">
                <h4>Total Orders</h4>
                <p>18</p>
            </div>

            <div class="stat-card delivered">
                <h4>Delivered</h4>
                <p>14</p>
            </div>

            <div class="stat-card pending">
                <h4>Pending</h4>
                <p>4</p>
            </div>

            <div class="stat-card wallet">
                <h4>Wallet Balance</h4>
                <p>₹1,250</p>
            </div>
        </section>

        <!-- Recent Orders -->
        <section class="orders">
            <h3>Recent Orders</h3>

            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>#ORD1052</td>
                        <td>06 Jan 2026</td>
                        <td class="status delivered">Delivered</td>
                        <td>₹2,199</td>
                        <td><button>View</button></td>
                    </tr>

                    <tr>
                        <td>#ORD1046</td>
                        <td>03 Jan 2026</td>
                        <td class="status pending">Processing</td>
                        <td>₹999</td>
                        <td><button>View</button></td>
                    </tr>
                </tbody>
            </table>
        </section>

    </main>

</div>

</body>
</html>

>>>>>>> 189bc6d5cbd522a4b0dd57b1f1d6d34c40e66971

</body>
</html>
