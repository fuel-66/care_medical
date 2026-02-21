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

// 




// Handle Form Submission (Add Doctor)
if ($_POST && isset($_POST['add_doctor'])) {
    $doctor_data = [
        'username' => sanitizeInput($_POST['username']),
        'password' => sanitizeInput($_POST['password']),
        'email' => sanitizeInput($_POST['email']),
        'name' => sanitizeInput($_POST['name']),
        'specialization' => sanitizeInput($_POST['specialization']),
        'phone' => sanitizeInput($_POST['phone']),
        'address' => sanitizeInput($_POST['address']),
        'city_id' => sanitizeInput($_POST['city_id']),
        'experience' => sanitizeInput($_POST['experience']),
        'qualifications' => sanitizeInput($_POST['qualifications']),
        'fees' => sanitizeInput($_POST['fees'])
    ];
    
    $result = $admin->addDoctor($doctor_data);
    if ($result == "Registration successful!") {
        $message = "Doctor added successfully!";
    } else {
        $error = $result;
    }
}

// Handle Delete
if (isset($_GET['delete_id'])) {
    if ($admin->deleteDoctor($_GET['delete_id'])) {
        $message = "Doctor deleted successfully!";
    } else {
        $error = "Failed to delete doctor!";
    }
}

$doctors = $admin->getAllDoctors();
$cities = $admin->getAllCities();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors - CARE Admin</title>
    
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

        /* --- Sidebar (Consistent) --- */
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

        /* --- Cards --- */
        .card { background: var(--white); border-radius: 12px; box-shadow: var(--shadow); padding: 25px; margin-bottom: 30px; }
        .card-header { border-bottom: 1px solid var(--border); padding-bottom: 15px; margin-bottom: 20px; }
        .card-header h3 { font-size: 1.2rem; color: var(--text-dark); font-weight: 600; }

        /* --- Form Styles --- */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; font-size: 0.9rem; color: var(--text-dark); margin-bottom: 8px; font-weight: 600; }
        
        .form-control {
            width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;
            font-family: 'Open Sans', sans-serif; font-size: 0.95rem; outline: none; transition: 0.3s;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26, 118, 209, 0.1); }
        textarea.form-control { resize: none; height: 100px; }

        .btn { padding: 12px 25px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #1565c0; }
        .btn-danger { background: #fee2e2; color: var(--danger); padding: 8px 12px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; }
        .btn-danger:hover { background: var(--danger); color: white; }

        /* --- Table Styles --- */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: var(--text-dark); font-weight: 600; text-align: left; padding: 15px; border-bottom: 2px solid var(--border); }
        td { padding: 15px; border-bottom: 1px solid var(--border); color: var(--text-light); font-size: 0.95rem; }
        tr:hover { background-color: #f8fafc; }
        
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .badge-blue { background: #e0f2fe; color: #0284c7; }

        /* Alerts */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        @media (max-width: 900px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span { display: none; }
            .nav-links a { justify-content: center; }
            .main-content { margin-left: 70px; }
            .form-grid { grid-template-columns: 1fr; }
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
            <a href="manage_doctors.php" class="active">
                <i class="fas fa-user-md"></i> <span>Doctors</span>
            </a>
            <a href="manage_patients.php">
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
            <h1>Manage Doctors</h1>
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
                <h3><i class="fas fa-user-plus"></i> Add New Doctor</h3>
            </div>
            <form method="POST">
                <div class="form-grid">
                    <div>
                        <h4 style="margin-bottom: 15px; color: var(--primary);">Login Details</h4>
                        <div class="form-group">
                            <label class="form-label">Username *</label>
                            <input type="text" name="username" class="form-control" required placeholder="e.g. dr_sarah">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password *</label>
                            <input type="password" name="password" class="form-control" required placeholder="Secure Password">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" required placeholder="doctor@care.com">
                        </div>
                    </div>

                    <div>
                        <h4 style="margin-bottom: 15px; color: var(--primary);">Professional Info</h4>
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-control" required placeholder="Dr. Sarah Smith">
                        </div>
                        <div class="form-grid" style="gap: 10px;">
                            <div class="form-group">
                                <label class="form-label">Specialization *</label>
                                <input type="text" name="specialization" class="form-control" required placeholder="Cardiologist">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fees (PKR)</label>
                                <input type="number" name="fees" class="form-control" placeholder="2000">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">City</label>
                        <select name="city_id" class="form-control" required>
                            <option value="">Select City</option>
                            <?php foreach($cities as $city): ?>
                                <option value="<?php echo $city['id']; ?>"><?php echo $city['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Qualifications</label>
                        <input type="text" name="qualifications" class="form-control" placeholder="MBBS, FCPS">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Experience (Years)</label>
                        <input type="number" name="experience" class="form-control" placeholder="5">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Clinic Address</label>
                    <textarea name="address" class="form-control" required></textarea>
                </div>

                <div style="text-align: right;">
                    <button type="submit" name="add_doctor" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Doctor
                    </button>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-list"></i> Registered Doctors</h3>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Doctor Name</th>
                            <th>Specialization</th>
                            <th>Contact</th>
                            <th>City</th>
                            <th>Fees</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($doctors)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 30px;">No doctors found in database.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($doctors as $doctor): ?>
                            <tr>
                                <td>#<?php echo $doctor['id']; ?></td>
                                <td>
                                    <strong><?php echo $doctor['name']; ?></strong><br>
                                    <small style="color: #64748b;"><?php echo $doctor['email']; ?></small>
                                </td>
                                <td><span class="badge badge-blue"><?php echo $doctor['specialization']; ?></span></td>
                                <td><?php echo $doctor['phone']; ?></td>
                                <td><?php echo $doctor['city_name']; ?></td>
                                <td>Rs. <?php echo $doctor['fees']; ?></td>
                                <td style="text-align: center;">
                                    <a href="?delete_id=<?php echo $doctor['id']; ?>" 
                                       class="btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this doctor?')"
                                       title="Delete">
                                        <i class="fas fa-trash"></i>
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