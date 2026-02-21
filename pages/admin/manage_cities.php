<?php
session_start();
// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../pages/common/login.php");
    exit;
}

require_once '../../config.php';
require_once '../../functions/admin_functions.php';
$admin = new AdminFunctions();

// Add City Logic
if ($_POST && isset($_POST['add_city'])) {
    $city_name = sanitizeInput($_POST['city_name']);
    if ($admin->addCity($city_name)) {
        $message = "City added successfully!";
    } else {
        $error = "Failed to add city!";
    }
}

// Delete City Logic
if (isset($_GET['delete_id'])) {
    if ($admin->deleteCity($_GET['delete_id'])) {
        $message = "City deleted successfully!";
    } else {
        $error = "Failed to delete city!";
    }
}

$cities = $admin->getAllCities();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Cities - CARE Admin</title>
    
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
            --danger: #ef4444;
            --success: #10b981;
            --border: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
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
            z-index: 100;
        }

        .sidebar-header { padding: 25px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 10px; }
        .sidebar-header span { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.4rem; }
        .nav-links { padding: 20px 0; flex: 1; }
        .nav-links a { display: flex; align-items: center; padding: 15px 25px; color: #94a3b8; text-decoration: none; font-weight: 500; transition: 0.3s; border-left: 4px solid transparent; }
        .nav-links a:hover, .nav-links a.active { background: rgba(255,255,255,0.05); color: var(--white); border-left-color: var(--primary); }
        .nav-links a i { width: 25px; margin-right: 10px; font-size: 1.1rem; }

        /* --- Main Content --- */
        .main-content { margin-left: 260px; flex: 1; padding: 30px; }

        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-family: 'Poppins', sans-serif; font-size: 1.8rem; color: var(--text-dark); }

        /* --- Cards --- */
        .card { background: var(--white); border-radius: 12px; box-shadow: var(--shadow); padding: 25px; margin-bottom: 30px; }
        .card-header { border-bottom: 1px solid var(--border); padding-bottom: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .card-header h3 { font-size: 1.2rem; color: var(--text-dark); font-weight: 600; }

        /* --- Form Styles --- */
        .form-group { display: flex; gap: 10px; align-items: center; }
        
        .form-control {
            flex: 1; padding: 12px; border: 1px solid var(--border); border-radius: 8px;
            font-family: 'Open Sans', sans-serif; font-size: 0.95rem; outline: none; transition: 0.3s;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26, 118, 209, 0.1); }

        .btn { padding: 12px 25px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #1565c0; }
        
        .btn-danger { 
            background: #fee2e2; color: var(--danger); 
            width: 35px; height: 35px; 
            border-radius: 8px; 
            display: inline-flex; align-items: center; justify-content: center;
            text-decoration: none; transition: 0.3s;
        }
        .btn-danger:hover { background: var(--danger); color: white; }

        /* --- Table Styles --- */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: var(--text-dark); font-weight: 600; text-align: left; padding: 15px; border-bottom: 2px solid var(--border); }
        td { padding: 15px; border-bottom: 1px solid var(--border); color: var(--text-light); font-size: 0.95rem; }
        tr:hover { background-color: #f8fafc; }

        /* Alerts */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        @media (max-width: 900px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span { display: none; }
            .nav-links a { justify-content: center; }
            .main-content { margin-left: 70px; }
            .form-group { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-heartbeat" style="color: var(--primary); font-size: 1.5rem;"></i>
            <span>CARE Admin</span>
        </div>
        <nav class="nav-links">
            <a href="admin_dashboard.php">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            <a href="manage_doctors.php">
                <i class="fas fa-user-md"></i> <span>Doctors</span>
            </a>
            <a href="manage_patients.php">
                <i class="fas fa-user-injured"></i> <span>Patients</span>
            </a>
            <a href="manage_cities.php" class="active">
                <i class="fas fa-map-marker-alt"></i> <span>Cities</span>
            </a>
            <a href="manage_users.php">
                <i class="fas fa-users-cog"></i> <span>Users</span>
            </a>
            <a href="website_content.php">
                <i class="fas fa-globe"></i> <span>Website</span>
            </a>
            <a href="../common/logout.php">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </nav>
    </aside>

    <div class="main-content">
        <div class="page-header">
            <h1>Manage Cities</h1>
        </div>

        <?php if(isset($message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-building"></i> Add New City</h3>
            </div>
            <form method="POST">
                <div class="form-group">
                    <input type="text" name="city_name" class="form-control" placeholder="Enter city name (e.g. Karachi)" required>
                    <button type="submit" name="add_city" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add City
                    </button>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-list"></i> Available Cities</h3>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th width="10%">ID</th>
                            <th width="50%">City Name</th>
                            <th width="30%">Date Added</th>
                            <th width="10%" style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($cities)): ?>
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 30px; color: var(--text-light);">
                                    <i class="fas fa-city" style="font-size: 2rem; margin-bottom: 10px;"></i><br>
                                    No cities added yet.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($cities as $city): ?>
                            <tr>
                                <td>#<?php echo $city['id']; ?></td>
                                <td><strong><?php echo $city['name']; ?></strong></td>
                                <td><?php echo isset($city['created_at']) ? date('d M, Y', strtotime($city['created_at'])) : 'N/A'; ?></td>
                                <td style="text-align: center;">
                                    <a href="?delete_id=<?php echo $city['id']; ?>" 
                                       class="btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this city?')"
                                       title="Delete City">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>