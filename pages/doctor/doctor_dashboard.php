<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: ../../pages/common/admin_login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions/doctor_functions.php';

// Mocking DoctorFunctions class if missing (Remove in production)
if (!class_exists('DoctorFunctions')) {
    class DoctorFunctions {
        public function getDoctorProfile($id) { 
            return ['id' => 1, 'name' => 'Sarah Smith', 'specialization' => 'Cardiologist', 'experience_years' => 10, 'fees' => 2000, 'city_name' => 'New York', 'phone' => '1234567890', 'qualifications' => 'MBBS, MD']; 
        }
        public function getAppointmentStats($id) { 
            return ['today_appointments' => 5, 'pending_appointments' => 2, 'total_patients' => 120, 'month_appointments' => 45]; 
        }
        public function getTodaysAppointments($id) { return []; }
    }
}

$doctor_func = new DoctorFunctions();

// Get doctor profile and stats
$doctor_profile = $doctor_func->getDoctorProfile($_SESSION['user_id']);
$doctor_id = $doctor_profile['id'] ?? 0;
$doctor_name = $doctor_profile['name'] ?? $_SESSION['username'];

// Get statistics
$stats = $doctor_func->getAppointmentStats($doctor_id);
$todays_appointments = $doctor_func->getTodaysAppointments($doctor_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - CARE Medical</title>
    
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
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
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

        /* Welcome Banner */
        .welcome-card {
            background: linear-gradient(135deg, var(--primary) 0%, #0284c7 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }
        .welcome-text h1 { font-family: 'Poppins', sans-serif; font-size: 1.8rem; margin-bottom: 5px; }
        .welcome-text p { opacity: 0.9; font-size: 0.95rem; margin-bottom: 5px; }
        
        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        
        .stat-card { background: var(--white); padding: 20px; border-radius: 12px; box-shadow: var(--shadow); display: flex; align-items: center; gap: 15px; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        
        .stat-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .icon-blue { background: #e0f2fe; color: var(--primary); }
        .icon-green { background: #dcfce7; color: var(--success); }
        .icon-orange { background: #ffedd5; color: var(--warning); }
        .icon-purple { background: #f3e8ff; color: #8b5cf6; }

        .stat-info h3 { font-size: 1.8rem; font-weight: 700; color: var(--text-dark); margin: 0; }
        .stat-info p { font-size: 0.85rem; color: var(--text-light); margin: 0; }

        /* --- Table Section --- */
        .card { background: var(--white); border-radius: 12px; box-shadow: var(--shadow); padding: 25px; margin-bottom: 30px; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9; }
        .card-header h3 { font-size: 1.2rem; color: var(--text-dark); font-weight: 600; }

        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px 15px; color: var(--text-light); font-size: 0.85rem; font-weight: 600; border-bottom: 1px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: var(--text-dark); font-size: 0.9rem; vertical-align: middle; }
        
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .status-scheduled { background: #dcfce7; color: var(--success); }
        .status-pending { background: #ffedd5; color: var(--warning); }
        .status-completed { background: #f1f5f9; color: #475569; }

        /* Action Buttons */
        .btn { padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; border: none; cursor: pointer; transition: 0.3s; text-decoration: none; display: inline-block; }
        .btn-success { background: #dcfce7; color: var(--success); }
        .btn-success:hover { background: var(--success); color: white; }
        .btn-warning { background: #ffedd5; color: #b45309; }
        .btn-warning:hover { background: var(--warning); color: white; }
        .btn-view { background: #e0f2fe; color: var(--primary); }
        .btn-view:hover { background: var(--primary); color: white; }

        /* Quick Actions */
        .quick-actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .action-card { background: white; padding: 15px; border-radius: 10px; border: 1px solid #e2e8f0; text-align: center; transition: 0.3s; text-decoration: none; color: var(--text-dark); }
        .action-card:hover { border-color: var(--primary); transform: translateY(-3px); box-shadow: var(--shadow); }
        .action-card i { font-size: 1.5rem; margin-bottom: 10px; color: var(--primary); }
        .action-card span { display: block; font-weight: 500; font-size: 0.9rem; }

        @media (max-width: 900px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span, .user-profile span { display: none; }
            .nav-links a { justify-content: center; }
            .main-content { margin-left: 70px; padding: 20px; }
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
            <a href="doctor_dashboard.php" class="active">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            <a href="appointments.php">
                <i class="fas fa-calendar-check"></i> <span>Appointments</span>
            </a>
            <a href="patients.php">
                <i class="fas fa-user-injured"></i> <span>My Patients</span>
            </a>
            <a href="availability.php">
                <i class="fas fa-clock"></i> <span>Set Availability</span>
            </a>
            <a href="profile.php">
                <i class="fas fa-user-circle"></i> <span>My Profile</span>
            </a>
            <a href="../common/logout.php">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </nav>
        
        <div class="user-profile">
            <div class="user-avatar">Dr</div>
            <span>
                <div style="font-size: 0.9rem; font-weight: 600;">Dr. <?php echo htmlspecialchars(explode(' ', $doctor_name)[0]); ?></div>
                <small style="color: #94a3b8;">Doctor</small>
            </span>
        </div>
    </aside>

    <div class="main-content">
        
        <div class="welcome-card">
            <div class="welcome-text">
                <h1>Hello, Dr. <?php echo htmlspecialchars($doctor_name); ?>! 👋</h1>
                <p><strong><?php echo htmlspecialchars($doctor_profile['specialization']); ?></strong> | <?php echo htmlspecialchars($doctor_profile['experience_years']); ?> Years Experience</p>
                <p style="font-size: 0.85rem; opacity: 0.8;">You have <strong><?php echo $stats['today_appointments']; ?></strong> appointments scheduled for today.</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fas fa-calendar-day"></i></div>
                <div class="stat-info">
                    <h3><?php echo $stats['today_appointments']; ?></h3>
                    <p>Today's Appointments</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-orange"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <h3><?php echo $stats['pending_appointments']; ?></h3>
                    <p>Pending Requests</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <h3><?php echo $stats['total_patients']; ?></h3>
                    <p>Total Patients</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-purple"><i class="fas fa-chart-line"></i></div>
                <div class="stat-info">
                    <h3><?php echo $stats['month_appointments']; ?></h3>
                    <p>This Month</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Today's Schedule (<?php echo date('F j, Y'); ?>)</h3>
                <a href="appointments.php" style="color: var(--primary); text-decoration: none; font-size: 0.9rem;">View All</a>
            </div>
            <div class="table-responsive">
                <?php if(empty($todays_appointments)): ?>
                    <div style="text-align: center; padding: 40px; color: var(--text-light);">
                        <i class="fas fa-calendar-check" style="font-size: 2rem; margin-bottom: 10px;"></i>
                        <p>No appointments scheduled for today.</p>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Patient Name</th>
                                <th>Contact</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($todays_appointments as $appointment): ?>
                            <tr>
                                <td><strong><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></strong></td>
                                <td><?php echo htmlspecialchars($appointment['patient_name'] ?? 'Unknown'); ?></td>
                                <td><?php echo htmlspecialchars($appointment['patient_phone'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($appointment['symptoms'] ?? 'Consultation'); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($appointment['status']); ?>">
                                        <?php echo $appointment['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($appointment['status'] == 'Scheduled'): ?>
                                        <button class="btn btn-success" onclick="alert('Starting consultation...')">Start</button>
                                        <button class="btn btn-warning" onclick="alert('Marking complete...')">Complete</button>
                                    <?php else: ?>
                                        <button class="btn btn-view" onclick="alert('Viewing details...')">View</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Quick Actions</h3>
            </div>
            <div class="quick-actions">
                <a href="appointments.php" class="action-card">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Manage Appointments</span>
                </a>
                <a href="patients.php" class="action-card">
                    <i class="fas fa-user-injured"></i>
                    <span>Patient Records</span>
                </a>
                <a href="availability.php" class="action-card">
                    <i class="fas fa-clock"></i>
                    <span>Update Availability</span>
                </a>
                <a href="profile.php" class="action-card">
                    <i class="fas fa-user-edit"></i>
                    <span>Update Profile</span>
                </a>
            </div>
        </div>

    </div>

</body>
</html>