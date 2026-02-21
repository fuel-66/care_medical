<?php
session_start();
// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../pages/common/login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions/admin_functions.php';
$admin = new AdminFunctions();

// Delete Patient Logic
if (isset($_GET['delete_id'])) {
    if ($admin->deletePatient($_GET['delete_id'])) {
        $message = "Patient deleted successfully!";
    } else {
        $error = "Failed to delete patient!";
    }
}

$patients = $admin->getAllPatients();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patients - CARE Admin</title>
    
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

        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-header h1 { font-family: 'Poppins', sans-serif; font-size: 1.8rem; color: var(--text-dark); }

        /* Search Bar */
        .search-box {
            background: white;
            padding: 10px 20px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            width: 300px;
        }
        .search-box input { border: none; outline: none; width: 100%; margin-left: 10px; font-size: 0.9rem; }
        .search-box i { color: var(--text-light); }

        /* --- Card & Table --- */
        .card { background: var(--white); border-radius: 12px; box-shadow: var(--shadow); padding: 0; overflow: hidden; }
        
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        
        th { 
            background: #f8fafc; 
            color: var(--text-dark); 
            font-weight: 600; 
            text-align: left; 
            padding: 18px 25px; 
            border-bottom: 2px solid var(--border); 
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
        }
        
        td { 
            padding: 18px 25px; 
            border-bottom: 1px solid var(--border); 
            color: var(--text-light); 
            font-size: 0.95rem; 
            vertical-align: middle;
        }
        
        tr:hover { background-color: #f8fafc; }
        
        /* Badges */
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: inline-block; }
        .badge-male { background: #e0f2fe; color: #0284c7; }
        .badge-female { background: #fce7f3; color: #db2777; }
        .badge-other { background: #f1f5f9; color: #64748b; }

        /* User Avatar in Table */
        .patient-info { display: flex; align-items: center; gap: 12px; }
        .avatar-circle {
            width: 40px; height: 40px; 
            background: var(--light); 
            color: var(--primary);
            border-radius: 50%; 
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 1.1rem;
        }

        .btn-danger { 
            background: #fee2e2; color: var(--danger); 
            width: 35px; height: 35px; 
            border-radius: 8px; 
            display: inline-flex; align-items: center; justify-content: center;
            text-decoration: none; transition: 0.3s;
        }
        .btn-danger:hover { background: var(--danger); color: white; }

        /* Alerts */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        @media (max-width: 900px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span { display: none; }
            .nav-links a { justify-content: center; }
            .main-content { margin-left: 70px; padding: 20px; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 15px; }
            .search-box { width: 100%; }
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
            <a href="manage_patients.php" class="active">
                <i class="fas fa-user-injured"></i> <span>Patients</span>
            </a>
            <a href="manage_cities.php">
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
            <h1>Manage Patients</h1>
            
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Search patients..." onkeyup="filterTable()">
            </div>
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
            <div class="table-responsive">
                <table id="patientsTable">
                    <thead>
                        <tr>
                            <th>Patient Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>Date of Birth</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($patients)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-light);">
                                    <i class="fas fa-users-slash" style="font-size: 2rem; margin-bottom: 10px;"></i><br>
                                    No patients found.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($patients as $patient): ?>
                            <tr>
                                <td>
                                    <div class="patient-info">
                                        <div class="avatar-circle">
                                            <?php echo strtoupper(substr($patient['name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <strong><?php echo $patient['name']; ?></strong><br>
                                            <small>ID: #<?php echo $patient['id']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo $patient['email']; ?></td>
                                <td><?php echo $patient['phone']; ?></td>
                                <td>
                                    <?php 
                                        $g = strtolower($patient['gender']);
                                        $badgeClass = ($g == 'male') ? 'badge-male' : (($g == 'female') ? 'badge-female' : 'badge-other');
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>">
                                        <?php echo ucfirst($patient['gender'] ?? 'Other'); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo $patient['date_of_birth'] ? date('d M, Y', strtotime($patient['date_of_birth'])) : 'N/A'; ?>
                                </td>
                                <td style="text-align: center;">
                                    <a href="?delete_id=<?php echo $patient['id']; ?>" 
                                       class="btn-danger"
                                       onclick="return confirm('Are you sure? This will delete the patient record permanently.')"
                                       title="Delete Patient">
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

    <script>
        function filterTable() {
            let input = document.getElementById("searchInput");
            let filter = input.value.toUpperCase();
            let table = document.getElementById("patientsTable");
            let tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let td = tr[i].getElementsByTagName("td")[0]; // Search by Name
                if (td) {
                    let txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>

</body>
</html>