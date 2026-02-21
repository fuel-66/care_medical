<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: ../../pages/common/admin_login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions/doctor_functions.php';

// Mocking DoctorFunctions if missing (Remove in production)
if (!class_exists('DoctorFunctions')) {
    class DoctorFunctions {
        public function getDoctorProfile($id) { return ['id' => 1, 'name' => 'Dr. Smith']; }
        public function getDoctorAppointments($id) { return []; }
        public function updateAppointmentStatus($id, $status) { return true; }
    }
}

$doctor_func = new DoctorFunctions();
$doctor_profile = $doctor_func->getDoctorProfile($_SESSION['user_id']);
$doctor_id = $doctor_profile['id'];
$doctor_name = $doctor_profile['name'] ?? $_SESSION['username'];

// Handle appointment actions
if ($_POST) {
    if (isset($_POST['approve_appointment'])) {
        $appointment_id = $_POST['appointment_id'];
        if ($doctor_func->updateAppointmentStatus($appointment_id, 'Confirmed')) {
            $message = "Appointment approved successfully!";
        } else {
            $error = "Failed to approve appointment!";
        }
    } elseif (isset($_POST['reject_appointment'])) {
        $appointment_id = $_POST['appointment_id'];
        $reject_reason = $_POST['reject_reason'] ?? 'No reason provided';
        if ($doctor_func->updateAppointmentStatus($appointment_id, 'Rejected')) {
            $message = "Appointment rejected successfully!";
        } else {
            $error = "Failed to reject appointment!";
        }
    } elseif (isset($_POST['complete_appointment'])) {
        $appointment_id = $_POST['appointment_id'];
        if ($doctor_func->updateAppointmentStatus($appointment_id, 'Completed')) {
            $message = "Appointment marked as completed!";
        } else {
            $error = "Failed to complete appointment!";
        }
    }
}

// Get all appointments
$appointments = $doctor_func->getDoctorAppointments($doctor_id);

// Filter appointments by status
$pending_appointments = array_filter($appointments, function($apt) { return $apt['status'] == 'Pending'; });
$confirmed_appointments = array_filter($appointments, function($apt) { return $apt['status'] == 'Confirmed'; });
$completed_appointments = array_filter($appointments, function($apt) { return $apt['status'] == 'Completed'; });
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments - CARE Medical</title>
    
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
        .count-badge { background: var(--primary); color: white; padding: 2px 10px; border-radius: 12px; font-size: 0.8rem; margin-left: 10px; }

        /* --- Appointment Card (For Pending) --- */
        .appointment-card {
            background: #fff7ed; border: 1px solid #ffedd5; border-radius: 10px; padding: 20px; margin-bottom: 20px;
            display: flex; flex-direction: column; gap: 15px;
        }
        .apt-info { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }
        .apt-details h4 { margin: 0 0 5px; font-size: 1.1rem; color: var(--text-dark); }
        .apt-details p { margin: 2px 0; color: var(--text-light); font-size: 0.9rem; }
        .apt-status { text-align: right; }

        .apt-actions { display: flex; gap: 10px; border-top: 1px solid #fed7aa; padding-top: 15px; align-items: center; }
        .reason-input { flex: 1; padding: 8px; border: 1px solid #fdba74; border-radius: 6px; font-size: 0.9rem; }

        /* --- Table Styles --- */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: var(--text-dark); font-weight: 600; text-align: left; padding: 15px; border-bottom: 2px solid var(--border); font-size: 0.9rem; }
        td { padding: 15px; border-bottom: 1px solid var(--border); color: var(--text-light); font-size: 0.95rem; vertical-align: middle; }
        tr:hover { background-color: #f8fafc; }

        /* Status Badges */
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
        .status-pending { background: #fff7ed; color: #c2410c; }
        .status-confirmed { background: #f0fdf4; color: #15803d; }
        .status-completed { background: #f1f5f9; color: #475569; }

        /* Buttons */
        .btn { padding: 8px 16px; border-radius: 6px; font-size: 0.9rem; border: none; cursor: pointer; transition: 0.3s; font-weight: 500; }
        .btn-success { background: var(--success); color: white; }
        .btn-success:hover { background: #15803d; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-info { background: #0ea5e9; color: white; }
        .btn-info:hover { background: #0284c7; }

        /* Alerts & Empty State */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        
        .empty-state { text-align: center; padding: 40px; color: var(--text-light); }
        .empty-state i { font-size: 2.5rem; margin-bottom: 10px; color: #cbd5e1; }

        @media (max-width: 900px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span, .user-profile span { display: none; }
            .nav-links a { justify-content: center; }
            .main-content { margin-left: 70px; padding: 20px; }
            .apt-info { grid-template-columns: 1fr; }
            .apt-status { text-align: left; margin-top: 10px; }
            .apt-actions { flex-direction: column; align-items: stretch; }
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
            <a href="appointments.php" class="active">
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
        <div class="page-header">
            <h1>Manage Appointments</h1>
        </div>

        <?php if(isset($message)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-hourglass-half" style="color: var(--warning);"></i> Pending Requests <span class="count-badge" style="background: var(--warning); color: #7c2d12;"><?php echo count($pending_appointments); ?></span></h3>
            </div>
            
            <?php if(empty($pending_appointments)): ?>
                <div class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    <h4>All Caught Up!</h4>
                    <p>No pending appointment requests at the moment.</p>
                </div>
            <?php else: ?>
                <?php foreach($pending_appointments as $appointment): ?>
                <div class="appointment-card">
                    <div class="apt-info">
                        <div class="apt-details">
                            <h4><i class="fas fa-user"></i> <?php echo htmlspecialchars($appointment['patient_name']); ?></h4>
                            <p><i class="fas fa-calendar"></i> <strong>Date:</strong> <?php echo date('d M, Y', strtotime($appointment['appointment_date'])); ?> at <?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></p>
                            <p><i class="fas fa-notes-medical"></i> <strong>Reason:</strong> <?php echo htmlspecialchars($appointment['symptoms']); ?></p>
                            <p><i class="fas fa-phone"></i> <strong>Contact:</strong> <?php echo htmlspecialchars($appointment['patient_phone']); ?></p>
                        </div>
                        <div class="apt-status">
                            <span class="status-badge status-pending">Pending Review</span>
                        </div>
                    </div>
                    
                    <div class="apt-actions">
                        <form method="POST" style="display: flex; gap: 10px; align-items: center; flex: 1;">
                            <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                            <button type="submit" name="approve_appointment" class="btn btn-success">
                                <i class="fas fa-check"></i> Approve
                            </button>
                        </form>
                        
                        <form method="POST" style="display: flex; gap: 10px; align-items: center; flex: 2;">
                            <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                            <input type="text" name="reject_reason" class="reason-input" placeholder="Reason for rejection (optional)">
                            <button type="submit" name="reject_appointment" class="btn btn-danger">
                                <i class="fas fa-times"></i> Reject
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-calendar-check" style="color: var(--success);"></i> Upcoming Schedule</h3>
            </div>
            <div class="table-responsive">
                <?php if(empty($confirmed_appointments)): ?>
                    <div class="empty-state">
                        <i class="far fa-calendar"></i>
                        <p>No confirmed appointments scheduled.</p>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Patient Name</th>
                                <th>Contact</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($confirmed_appointments as $apt): ?>
                            <tr>
                                <td>
                                    <strong><?php echo date('d M, Y', strtotime($apt['appointment_date'])); ?></strong><br>
                                    <small><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($apt['patient_name']); ?></td>
                                <td><?php echo htmlspecialchars($apt['patient_phone']); ?></td>
                                <td><?php echo htmlspecialchars($apt['symptoms']); ?></td>
                                <td><span class="status-badge status-confirmed">Confirmed</span></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="appointment_id" value="<?php echo $apt['id']; ?>">
                                        <button type="submit" name="complete_appointment" class="btn btn-info" onclick="return confirm('Mark this appointment as completed?')">
                                            <i class="fas fa-check-double"></i> Complete
                                        </button>
                                    </form>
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
                <h3><i class="fas fa-history" style="color: var(--text-light);"></i> Appointment History</h3>
            </div>
            <div class="table-responsive">
                <?php if(empty($completed_appointments)): ?>
                    <div class="empty-state"><p>No past appointments found.</p></div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Patient</th>
                                <th>Reason</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach(array_slice($completed_appointments, 0, 10) as $apt): ?>
                            <tr>
                                <td><?php echo date('d M, Y', strtotime($apt['appointment_date'])); ?></td>
                                <td><?php echo htmlspecialchars($apt['patient_name']); ?></td>
                                <td><?php echo htmlspecialchars($apt['symptoms']); ?></td>
                                <td><span class="status-badge status-completed">Completed</span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

    </div>

</body>
</html>