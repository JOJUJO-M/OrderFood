<?php
include '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

// Dashboard stats
$total_users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM users"))['total'];
$total_foods = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM foods"))['total'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM orders"))['total'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM orders WHERE status='Pending'"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <!-- INTERNAL CSS ONLY -->
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        /* Top bar */
        .topbar {
            background: #2c3e50;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar a {
            color: white;
            text-decoration: none;
            background: #e74c3c;
            padding: 8px 14px;
            border-radius: 4px;
        }

        /* Layout */
        .container {
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            background: #34495e;
            min-height: calc(100vh - 60px);
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #2c3e50;
        }

        /* Main content */
        .content {
            flex: 1;
            padding: 30px;
        }

        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card h3 {
            margin-bottom: 10px;
            color: #555;
        }

        .card p {
            font-size: 26px;
            font-weight: bold;
            color: #27ae60;
        }
    </style>
</head>

<body>

<!-- TOP BAR -->
<div class="topbar">
    <div>Admin Dashboard</div>
    <div>
        Welcome, <?php echo $_SESSION['name']; ?> |
        <a href="../logout.php">Logout</a>
    </div>
</div>

<!-- PAGE LAYOUT -->
<div class="container">

    <!-- LEFT SIDEBAR -->
    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="foods.php">Manage Foods</a>
        <a href="orders.php">Manage Orders</a>
        <a href="users.php">Manage Users</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">
        <h2>System Overview</h2>

        <div class="dashboard">
            <div class="card">
                <h3>Total Users</h3>
                <p><?php echo $total_users; ?></p>
            </div>

            <div class="card">
                <h3>Food Items</h3>
                <p><?php echo $total_foods; ?></p>
            </div>

            <div class="card">
                <h3>Total Orders</h3>
                <p><?php echo $total_orders; ?></p>
            </div>

            <div class="card">
                <h3>Pending Orders</h3>
                <p><?php echo $pending_orders; ?></p>
            </div>
        </div>
    </div>

</div>

</body>
</html>
<style type="text/css">
	/* =========================
   RESPONSIVE DESIGN
   ========================= */

/* Tablets */
@media (max-width: 900px) {
    .container {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        min-height: auto;
        display: flex;
        justify-content: space-around;
    }

    .sidebar a {
        padding: 15px;
        text-align: center;
        font-size: 14px;
    }
}

/* Smartphones */
@media (max-width: 600px) {
    .topbar {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .dashboard {
        grid-template-columns: 1fr;
    }

    .card {
        font-size: 14px;
    }

    .sidebar {
        flex-direction: column;
    }

    .sidebar a {
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }
}

</style>