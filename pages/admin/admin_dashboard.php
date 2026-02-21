<?php
session_start();

// Security Check: Only Admin Allowed
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../common/login.php");
    exit;
}

require_once '../../config.php';
require_once '../../functions/admin_functions.php'; 

$admin = new AdminFunctions();

// Fetch Data
$total_doctors = count($admin->getAllDoctors());
$total_patients = count($admin->getAllPatients());
$total_cities = count($admin->getAllCities());

// FIX: Safety Check for Total Users (Taaki Fatal Error na aaye)
$total_users = 0;
if (method_exists($admin, 'getAllUsers')) {
    $total_users = count($admin->getAllUsers());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CARE Medical</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #1a76d1;
            --secondary: #2c2d3f;
            --light: #f1f5f9;
            --white: #ffffff;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --accent-blue: #3b82f6;
            --accent-green: #10b981;
            --accent-purple: #8b5cf6;
            --accent-orange: #f59e0b;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: var(--light);
            display: flex;
            min-height: 100vh;
        }

        /* --- Sidebar --- */
        .sidebar {
            width: 260px;
            background-color: var(--secondary);
            color: var(--white);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            transition: all 0.3s;
            z-index: 100;
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-header i { font-size: 1.8rem; color: var(--primary); }
        .sidebar-header span { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.4rem; }

        .nav-links { padding: 20px 0; flex: 1; }
        
        .nav-links a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #94a3b8;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .nav-links a:hover, .nav-links a.active {
            background: rgba(255,255,255,0.05);
            color: var(--white);
            border-left-color: var(--primary);
        }

        .nav-links a i { width: 25px; margin-right: 10px; font-size: 1.1rem; }

        .user-profile {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-avatar { width: 40px; height: 40px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }

        /* --- Main Content --- */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .top-header h1 { font-family: 'Poppins', sans-serif; font-size: 1.8rem; color: var(--text-dark); }
        .breadcrumb { color: var(--text-light); font-size: 0.9rem; }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.3s;
        }

        .stat-card:hover { transform: translateY(-5px); }

        .stat-info h3 { font-size: 2rem; font-weight: 700; color: var(--text-dark); margin-bottom: 5px; }
        .stat-info p { color: var(--text-light); font-size: 0.95rem; font-weight: 500; }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Colors for cards */
        .card-blue .stat-icon { background: #e0f2fe; color: var(--accent-blue); }
        .card-green .stat-icon { background: #dcfce7; color: var(--accent-green); }
        .card-purple .stat-icon { background: #f3e8ff; color: var(--accent-purple); }
        .card-orange .stat-icon { background: #ffedd5; color: var(--accent-orange); }

        /* Quick Actions Panel */
        .dashboard-panel {
            background: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
            padding: 25px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .panel-header h2 { font-size: 1.2rem; color: var(--text-dark); font-weight: 600; }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .action-btn {
            display: block;
            padding: 15px;
            background: var(--light);
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            text-align: center;
            transition: 0.3s;
        }

        .action-btn:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .action-btn i { display: block; font-size: 1.5rem; margin-bottom: 10px; }

        @media (max-width: 768px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span, .user-profile span { display: none; }
            .nav-links a { justify-content: center; padding: 15px; }
            .main-content { margin-left: 70px; }
            .user-profile { justify-content: center; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-heartbeat"></i>
            <span>CARE Admin</span>
        </div>
        
        <nav class="nav-links">
            <a href="admin_dashboard.php" class="active">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            <a href="manage_doctors.php">
                <i class="fas fa-user-md"></i> <span>Doctors</span>
            </a>
            <a href="manage_patients.php">
                <i class="fas fa-user-injured"></i> <span>Patients</span>
            </a>
            <a href="manage_cities.php">
                <i class="fas fa-map-marker-alt"></i> <span>Cities</span>
            </a>
            <a href="manage_users.php">
                <i class="fas fa-users-cog"></i> <span>System Users</span>
            </a>
            <a href="website_content.php">
                <i class="fas fa-globe"></i> <span>Website Content</span>
            </a>
        </nav>

        <div class="user-profile">
            <div class="user-avatar">A</div>
            <span>
                <div style="font-size: 0.9rem; font-weight: 600;">Administrator</div>
                <a href="../common/logout.php" style="color: #94a3b8; font-size: 0.8rem; text-decoration: none;">Logout</a>
            </span>
        </div>
    </aside>

    <div class="main-content">
        <div class="top-header">
            <div>
                <h1>Dashboard Overview</h1>
                <span class="breadcrumb">Welcome back, Admin! Here's what's happening today.</span>
            </div>
            <div>
                <span style="color: var(--text-light); font-size: 0.9rem;">
                    <i class="far fa-calendar-alt"></i> <?php echo date('l, F j, Y'); ?>
                </span>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card card-blue">
                <div class="stat-info">
                    <h3><?php echo $total_doctors; ?></h3>
                    <p>Total Doctors</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-user-md"></i>
                </div>
            </div>

            <div class="stat-card card-green">
                <div class="stat-info">
                    <h3><?php echo $total_patients; ?></h3>
                    <p>Total Patients</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-user-injured"></i>
                </div>
            </div>

            <div class="stat-card card-orange">
                <div class="stat-info">
                    <h3><?php echo $total_cities; ?></h3>
                    <p>Cities Covered</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
            </div>

            <div class="stat-card card-purple">
                <div class="stat-info">
                    <h3><?php echo $total_users; ?></h3>
                    <p>Total Users</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="dashboard-panel">
            <div class="panel-header">
                <h2>Quick Actions</h2>
            </div>
            <div class="quick-actions">
                <a href="manage_doctors.php" class="action-btn">
                    <i class="fas fa-plus-circle" style="color: var(--accent-blue);"></i>
                    Add New Doctor
                </a>
                <a href="manage_patients.php" class="action-btn">
                    <i class="fas fa-search" style="color: var(--accent-green);"></i>
                    Search Patient
                </a>
                <a href="manage_cities.php" class="action-btn">
                    <i class="fas fa-building" style="color: var(--accent-orange);"></i>
                    Add City
                </a>
                <a href="website_content.php" class="action-btn">
                    <i class="fas fa-edit" style="color: var(--accent-purple);"></i>
                    Update Content
                </a>
            </div>
        </div>

    </div>

</body>
</html>