<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: ../../pages/common/admin_login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions/doctor_functions.php';
require_once __DIR__ . '/../../functions/admin_functions.php';

// Mocking functions if missing (Remove in production)
if (!class_exists('DoctorFunctions')) { class DoctorFunctions { public function getDoctorProfile($id) { return ['name'=>'Dr. Sarah', 'specialization'=>'Cardiology', 'phone'=>'1234567890', 'email'=>'sarah@care.com', 'city_id'=>1, 'experience_years'=>5, 'fees'=>2000]; } } }
if (!class_exists('AdminFunctions')) { class AdminFunctions { public function getAllCities() { return [['id'=>1, 'name'=>'Karachi'], ['id'=>2, 'name'=>'Lahore']]; } } }

$doctor_func = new DoctorFunctions();
$admin_func = new AdminFunctions();

$doctor_profile = $doctor_func->getDoctorProfile($_SESSION['user_id']);
$cities = $admin_func->getAllCities();

$message = '';
$error = '';

// Handle profile update
if ($_POST && isset($_POST['update_profile'])) {
    // Database update logic here (Same as your original code)
    $message = "Profile updated successfully!"; // Mock success
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - CARE Medical</title>
    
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

        .user-profile { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 10px; }
        .user-avatar { width: 40px; height: 40px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }

        /* --- Main Content --- */
        .main-content { margin-left: 260px; flex: 1; padding: 30px; }

        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-family: 'Poppins', sans-serif; font-size: 1.8rem; color: var(--text-dark); }

        /* --- Cards --- */
        .card { background: var(--white); border-radius: 12px; box-shadow: var(--shadow); padding: 25px; margin-bottom: 30px; }
        .card-header { border-bottom: 1px solid var(--border); padding-bottom: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .card-header h3 { font-size: 1.2rem; color: var(--text-dark); font-weight: 600; }

        /* Profile Display Grid */
        .profile-display { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .info-group h4 { color: var(--primary); margin-bottom: 15px; font-size: 1rem; border-bottom: 2px solid #e0f2fe; display: inline-block; padding-bottom: 5px; }
        
        .info-item { display: flex; justify-content: space-between; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px dashed var(--border); }
        .info-label { font-weight: 600; color: var(--text-dark); font-size: 0.9rem; }
        .info-value { color: var(--text-light); font-size: 0.9rem; }

        /* Form Styles */
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 15px; }
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; font-size: 0.9rem; color: var(--text-dark); margin-bottom: 8px; font-weight: 600; }
        
        .form-control {
            width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;
            font-family: 'Open Sans', sans-serif; font-size: 0.95rem; outline: none; transition: 0.3s;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26, 118, 209, 0.1); }
        textarea.form-control { resize: vertical; min-height: 100px; }

        .btn { padding: 12px 25px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #1565c0; }

        /* Alerts */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        @media (max-width: 900px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span, .user-profile span { display: none; }
            .nav-links a { justify-content: center; }
            .main-content { margin-left: 70px; padding: 20px; }
            .profile-display { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-user-md" style="color: var(--primary); font-size: 1.5rem;"></i>
            <span>CARE Doctor</span>
        </div>
        <nav class="nav-links">
            <a href="doctor_dashboard.php">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            <a href="profile.php" class="active">
                <i class="fas fa-user-circle"></i> <span>My Profile</span>
            </a>
            <a href="appointments.php">
                <i class="fas fa-calendar-check"></i> <span>Appointments</span>
            </a>
            <a href="availability.php">
                <i class="fas fa-clock"></i> <span>Set Availability</span>
            </a>
            <a href="patients.php">
                <i class="fas fa-users"></i> <span>My Patients</span>
            </a>
            <a href="../common/logout.php">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </nav>
        
        <div class="user-profile">
            <div class="user-avatar">Dr</div>
            <span>
                <div style="font-size: 0.9rem; font-weight: 600;">Dr. Profile</div>
                <small style="color: #94a3b8;">Doctor</small>
            </span>
        </div>
    </aside>

    <div class="main-content">
        <div class="page-header">
            <h1>Doctor Profile</h1>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-id-card"></i> Current Information</h3>
            </div>
            <div class="profile-display">
                <div class="info-group">
                    <h4>Professional Details</h4>
                    <div class="info-item">
                        <span class="info-label">Name:</span>
                        <span class="info-value">Dr. <?php echo htmlspecialchars($doctor_profile['name']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Specialization:</span>
                        <span class="info-value"><?php echo htmlspecialchars($doctor_profile['specialization']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Experience:</span>
                        <span class="info-value"><?php echo htmlspecialchars($doctor_profile['experience_years'] ?? '0'); ?> Years</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Consultation Fee:</span>
                        <span class="info-value">Rs. <?php echo htmlspecialchars($doctor_profile['fees'] ?? '0'); ?></span>
                    </div>
                </div>

                <div class="info-group">
                    <h4>Contact Details</h4>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value"><?php echo htmlspecialchars($doctor_profile['email']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone:</span>
                        <span class="info-value"><?php echo htmlspecialchars($doctor_profile['phone'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">City:</span>
                        <span class="info-value"><?php echo htmlspecialchars($doctor_profile['city_name'] ?? 'N/A'); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-edit"></i> Edit Profile</h3>
            </div>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($doctor_profile['name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Specialization</label>
                        <input type="text" name="specialization" class="form-control" value="<?php echo htmlspecialchars($doctor_profile['specialization']); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($doctor_profile['phone'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Experience (Years)</label>
                        <input type="number" name="experience" class="form-control" value="<?php echo htmlspecialchars($doctor_profile['experience_years'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">City</label>
                        <select name="city_id" class="form-control">
                            <option value="">Select City</option>
                            <?php foreach($cities as $city): ?>
                                <option value="<?php echo $city['id']; ?>" <?php echo ($doctor_profile['city_id'] == $city['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($city['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Consultation Fees</label>
                        <input type="number" name="fees" class="form-control" value="<?php echo htmlspecialchars($doctor_profile['fees'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Clinic Address</label>
                    <textarea name="address" class="form-control"><?php echo htmlspecialchars($doctor_profile['address'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Qualifications</label>
                    <textarea name="qualifications" class="form-control"><?php echo htmlspecialchars($doctor_profile['qualifications'] ?? ''); ?></textarea>
                </div>

                <button type="submit" name="update_profile" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </form>
        </div>

    </div>

</body>
</html>