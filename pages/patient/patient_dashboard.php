<?php
session_start();
// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: ../../pages/common/patient_login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions/patient_functions.php';

// Mocking PatientFunctions class if missing (Remove this block in production)
if (!class_exists('PatientFunctions')) {
    class PatientFunctions {
        public function getPatientProfile($id) { 
            return ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '1234567890', 'gender' => 'Male', 'created_at' => '2023-01-01']; 
        }
        public function getPatientAppointments($id) { return []; }
    }
}

$patient_func = new PatientFunctions();

// Get Profile & Appointments
$patient_profile = $patient_func->getPatientProfile($_SESSION['user_id']);
$patient_id = $patient_profile['id'];
$appointments = $patient_func->getPatientAppointments($patient_id);

// Calculate Stats
$total_appointments = count($appointments);
$upcoming_appointments = 0;
$completed_appointments = 0;
$pending_appointments = 0;

foreach($appointments as $appointment) {
    if($appointment['status'] == 'Confirmed') $upcoming_appointments++;
    elseif($appointment['status'] == 'Completed') $completed_appointments++;
    elseif($appointment['status'] == 'Pending') $pending_appointments++;
}

$patient_name = $patient_profile['name'] ?? $_SESSION['username'];
$recent_appointments = array_slice($appointments, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - CARE Medical</title>
    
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

        .welcome-card {
            background: linear-gradient(135deg, var(--primary) 0%, #2980b9 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .welcome-text h1 { font-family: 'Poppins', sans-serif; font-size: 1.8rem; margin-bottom: 5px; }
        .welcome-text p { opacity: 0.9; font-size: 0.95rem; }
        
        .btn-light { 
            background: rgba(255,255,255,0.2); color: white; 
            padding: 10px 20px; border-radius: 50px; text-decoration: none; 
            font-weight: 600; transition: 0.3s; border: 1px solid rgba(255,255,255,0.4);
        }
        .btn-light:hover { background: white; color: var(--primary); }

        /* --- Stats Grid --- */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        
        .stat-card { background: var(--white); padding: 20px; border-radius: 12px; box-shadow: var(--shadow); display: flex; align-items: center; gap: 15px; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        
        .stat-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .icon-blue { background: #e0f2fe; color: var(--accent-blue); }
        .icon-green { background: #dcfce7; color: var(--accent-green); }
        .icon-orange { background: #ffedd5; color: var(--accent-orange); }
        .icon-purple { background: #f3e8ff; color: var(--accent-purple); }

        .stat-info h3 { font-size: 1.5rem; font-weight: 700; color: var(--text-dark); margin: 0; }
        .stat-info p { font-size: 0.85rem; color: var(--text-light); margin: 0; }

        /* --- Appointments Section --- */
        .grid-layout { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
        
        .card { background: var(--white); border-radius: 12px; box-shadow: var(--shadow); padding: 25px; height: 100%; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9; }
        .card-header h3 { font-size: 1.2rem; color: var(--text-dark); font-weight: 600; }

        /* Table */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px 15px; color: var(--text-light); font-size: 0.85rem; font-weight: 600; border-bottom: 1px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: var(--text-dark); font-size: 0.9rem; }
        
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .status-confirmed { background: #dcfce7; color: #166534; }
        .status-pending { background: #ffedd5; color: #9a3412; }
        .status-completed { background: #f1f5f9; color: #475569; }

        /* Quick Links */
        .quick-links a {
            display: flex; align-items: center; gap: 15px;
            padding: 15px; margin-bottom: 10px;
            background: #f8fafc; border-radius: 10px;
            text-decoration: none; color: var(--text-dark);
            font-weight: 500; transition: 0.3s;
        }
        .quick-links a:hover { background: white; box-shadow: var(--shadow); color: var(--primary); }
        .quick-links i { font-size: 1.2rem; color: var(--primary); }

        @media (max-width: 900px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span, .user-profile span { display: none; }
            .nav-links a { justify-content: center; }
            .main-content { margin-left: 70px; padding: 20px; }
            .grid-layout { grid-template-columns: 1fr; }
            .welcome-card { flex-direction: column; text-align: center; gap: 15px; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-heartbeat" style="color: var(--primary); font-size: 1.5rem;"></i>
            <span>CARE Patient</span>
        </div>
        <nav class="nav-links">
            <a href="patient_dashboard.php" class="active">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>
            <a href="profile.php">
                <i class="fas fa-user-circle"></i> <span>My Profile</span>
            </a>
            <a href="book_appointment.php">
                <i class="fas fa-calendar-plus"></i> <span>Book Appointment</span>
            </a>
            <a href="my_appointments.php">
                <i class="fas fa-history"></i> <span>My Appointments</span>
            </a>
            <a href="search_doctors.php">
                <i class="fas fa-user-md"></i> <span>Find Doctors</span>
            </a>
            <a href="../common/logout.php">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </nav>
        
        <div class="user-profile">
            <div class="user-avatar"><?php echo substr($patient_name, 0, 1); ?></div>
            <span>
                <div style="font-size: 0.9rem; font-weight: 600;"><?php echo htmlspecialchars($patient_name); ?></div>
                <small style="color: #94a3b8;">Patient Account</small>
            </span>
        </div>
    </aside>

    <div class="main-content">
        
        <div class="welcome-card">
            <div class="welcome-text">
                <h1>Hello, <?php echo htmlspecialchars($patient_name); ?>! 👋</h1>
                <p>Welcome back to your health dashboard. How are you feeling today?</p>
            </div>
            <a href="book_appointment.php" class="btn-light">
                <i class="fas fa-plus"></i> Book Appointment
            </a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-info">
                    <h3><?php echo $total_appointments; ?></h3>
                    <p>Total Appointments</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <h3><?php echo $upcoming_appointments; ?></h3>
                    <p>Upcoming Visits</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-orange"><i class="fas fa-hourglass-half"></i></div>
                <div class="stat-info">
                    <h3><?php echo $pending_appointments; ?></h3>
                    <p>Pending Approval</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-purple"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <h3><?php echo $completed_appointments; ?></h3>
                    <p>Completed</p>
                </div>
            </div>
        </div>

        <div class="grid-layout">
            <div class="card">
                <div class="card-header">
                    <h3>Recent Appointments</h3>
                    <a href="my_appointments.php" style="color: var(--primary); text-decoration: none; font-size: 0.9rem;">View All</a>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($recent_appointments)): ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 30px; color: var(--text-light);">
                                        <i class="fas fa-calendar-times" style="font-size: 1.5rem; margin-bottom: 10px;"></i><br>
                                        No recent appointments found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($recent_appointments as $apt): ?>
                                <tr>
                                    <td>
                                        <strong>Dr. <?php echo htmlspecialchars($apt['doctor_name']); ?></strong><br>
                                        <small style="color: var(--text-light);"><?php echo htmlspecialchars($apt['specialization']); ?></small>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($apt['appointment_date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($apt['status']); ?>">
                                            <?php echo $apt['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3>Quick Actions</h3>
                </div>
                <div class="quick-links">
                    <a href="search_doctors.php">
                        <i class="fas fa-search"></i>
                        <span>Find a Specialist</span>
                    </a>
                    <a href="profile.php">
                        <i class="fas fa-user-edit"></i>
                        <span>Update Profile</span>
                    </a>
                    <a href="my_appointments.php">
                        <i class="fas fa-history"></i>
                        <span>Appointment History</span>
                    </a>
                </div>

                <div style="margin-top: 30px;">
                    <h4 style="color: var(--text-dark); margin-bottom: 10px;">Need Help?</h4>
                    <p style="color: var(--text-light); font-size: 0.9rem;">
                        Contact our support team at<br>
                        <strong style="color: var(--primary);">support@caremedical.com</strong>
                    </p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>