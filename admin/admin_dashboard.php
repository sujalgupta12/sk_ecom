
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>E-Shop Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body {
    background:#eef1f7;
    font-family:'Segoe UI', sans-serif;
}

.dashboard {
    display:flex;
}

.sidebar {
    width:240px;
    background:wheat;
    color:#fff;
    min-height:100vh;
    padding:20px;
}

.logo {
    margin-bottom:30px;
}

.sidebar ul {
    list-style:none;
    padding:0;
}

.sidebar ul li {
    padding:12px;
    cursor:pointer;
    border-radius:8px;
}

.sidebar ul li:hover, .active {
    background:rgba(255,255,255,0.2);
}

.logout {
    margin-top:30px;
}

.content {
    flex:1;
    padding:25px;
}

.topbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.topbar input {
    width:300px;
    padding:8px 15px;
    border-radius:20px;
    border:none;
}

.profile {
    display:flex;
    align-items:center;
    gap:10px;
}

.profile img {
    border-radius:50%;
}

.stat-card {
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

</style>
</head>

<body>

<div class="dashboard">

<!-- SIDEBAR -->
<aside class="sidebar">
    <h2 class="logo">Ashion</h2>
    <ul>
        <li class="active"><a href="admin_dashboard.php">Dashboard</a></li>
        <li><a href="product.php"><i class="fa fa-box"></i> Products</a></li>
        <li><a href="flash.php"><i class="fa fa-bolt"></i> Flash Sales</a></li>
        <li><a href="customers.php"><i class="fa fa-user"></i> Customers</a></li>
        <li><a href="order_list.php"><i class="fa fa-list-check"></i>Order List</a></li>
        <li><a href="reports.php"><i class="fa fa-file"></i>Report</a></li>
        <li><i class="fa fa-gear"></i> Setting</li>
        <li class="logout"><i class="fa fa-power-off"></i> Logout</li>
    </ul>
</aside>

<!-- MAIN -->
<main class="content">

<!-- TOP BAR -->
<div class="topbar">
    <input type="text" placeholder="Search here...">
    <div class="profile">
        <i class="fa fa-bell"></i>
        <img src="https://i.pravatar.cc/40" alt="">
        <span>Admin</span>
    </div>
</div>

<!-- CARDS -->
<div class="row g-4 mt-3">
    <div class="col-md-4">
        <div class="stat-card">
            <h3>$37,890.580</h3>
            <p>Total Sale</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <h3>$12,890.570</h3>
            <p>Total Revenue</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <h3>$15,190.590</h3>
            <p>Total Profit</p>
        </div>
    </div>
</div>

<!-- CHARTS -->
<div class="row g-4 mt-4">
    <div class="col-md-8">
        <div class="card p-3">
            <h5>Revenue</h5>
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center">
            <h5>Customer Rate</h5>
            <canvas id="donutChart"></canvas>
        </div>
    </div>
</div>

<!-- TABLE + GRAPH -->
<div class="row g-4 mt-4">
    <div class="col-md-8">
        <div class="card p-3">
            <h5>Top Selling Products</h5>
            <table class="table">
                <tr>
                    <th>#</th><th>Product</th><th>Price</th><th>Sales</th><th>Status</th>
                </tr>
                <tr>
                    <td>1</td><td>iPhone 12 Pro</td><td>$1200</td><td>$32,450</td>
                    <td><span class="badge bg-success">In Stock</span></td>
                </tr>
                <tr>
                    <td>2</td><td>Ray-Ban Glass</td><td>$155</td><td>$1,450</td>
                    <td><span class="badge bg-danger">Out</span></td>
                </tr>
                <tr>
                    <td>3</td><td>Analog Watch</td><td>$275</td><td>$3,950</td>
                    <td><span class="badge bg-success">In Stock</span></td>
                </tr>
            </table>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <h5>Satisfaction Rate</h5>
            <canvas id="satisfactionChart"></canvas>
        </div>
    </div>
</div>

</main>
</div>

<script src="script.js"></script>
</body>
</html>






