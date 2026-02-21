<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: ../../pages/common/patient_login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions/patient_functions.php';

// Mocking PatientFunctions class if missing (Remove in production)
if (!class_exists('PatientFunctions')) {
    class PatientFunctions {
        public function getPatientProfile($id) { return ['id'=>1]; }
        public function getPatientAppointments($id) { return []; }
        public function cancelAppointment($aid, $pid) { return true; }
    }
}

$patient_func = new PatientFunctions();
$patient_profile = $patient_func->getPatientProfile($_SESSION['user_id']);
$patient_id = $patient_profile['id'];
$patient_name = $_SESSION['username']; // Assuming username is stored in session

// Handle appointment cancellation
if ($_POST && isset($_POST['cancel_appointment'])) {
    $appointment_id = $_POST['appointment_id'];
    if ($patient_func->cancelAppointment($appointment_id, $patient_id)) {
        $message = "Appointment cancelled successfully!";
    } else {
        $error = "Failed to cancel appointment!";
    }
}

$appointments = $patient_func->getPatientAppointments($patient_id);

// Filter appointments
$pending_appointments = array_filter($appointments, function($apt) { return $apt['status'] == 'Pending'; });
$confirmed_appointments = array_filter($appointments, function($apt) { return $apt['status'] == 'Confirmed'; });
$completed_appointments = array_filter($appointments, function($apt) { return $apt['status'] == 'Completed'; });
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - CARE Medical</title>
    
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

        /* --- Table Styles --- */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: var(--text-dark); font-weight: 600; text-align: left; padding: 15px; border-bottom: 2px solid var(--border); font-size: 0.9rem; }
        td { padding: 15px; border-bottom: 1px solid var(--border); color: var(--text-light); font-size: 0.95rem; vertical-align: middle; }
        tr:hover { background-color: #f8fafc; }

        /* Status Badges */
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
        .status-pending { background: #fff7ed; color: #c2410c; border: 1px solid #ffedd5; }
        .status-confirmed { background: #f0fdf4; color: #15803d; border: 1px solid #dcfce7; }
        .status-completed { background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; }

        /* Action Button */
        .btn-cancel { 
            background: #fee2e2; color: var(--danger); padding: 6px 12px; border-radius: 6px; 
            text-decoration: none; font-size: 0.85rem; border: none; cursor: pointer; transition: 0.3s;
        }
        .btn-cancel:hover { background: var(--danger); color: white; }

        /* Alerts */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* Empty State */
        .empty-state { text-align: center; padding: 40px 20px; color: var(--text-light); }
        .empty-state i { font-size: 3rem; color: #cbd5e1; margin-bottom: 15px; }
        .empty-state h4 { margin: 0 0 5px; color: var(--text-dark); }
        
        .btn-primary { 
            background: var(--primary); color: white; padding: 10px 20px; border-radius: 8px; 
            text-decoration: none; display: inline-block; margin-top: 15px; font-size: 0.9rem; 
        }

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
            <i class="fas fa-heartbeat" style="color: var(--primary); font-size: 1.5rem;"></i>
            <span>CARE Patient</span>
        </div>
        <nav class="nav-links">
            <a href="patient_dashboard.php">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>
            <a href="profile.php">
                <i class="fas fa-user-circle"></i> <span>My Profile</span>
            </a>
            <a href="book_appointment.php">
                <i class="fas fa-calendar-plus"></i> <span>Book Appointment</span>
            </a>
            <a href="my_appointments.php" class="active">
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
                <small style="color: #94a3b8;">Patient</small>
            </span>
        </div>
    </aside>

    <div class="main-content">
        <div class="page-header">
            <h1>My Appointments</h1>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> Appointment booked successfully! Waiting for doctor approval.</div>
        <?php endif; ?>
        <?php if(isset($message)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-clock" style="color: var(--warning);"></i> Pending Approval <span class="count-badge"><?php echo count($pending_appointments); ?></span></h3>
            </div>
            <div class="table-responsive">
                <?php if(empty($pending_appointments)): ?>
                    <div class="empty-state">
                        <i class="far fa-calendar-check"></i>
                        <h4>No pending requests</h4>
                        <p>You don't have any appointments waiting for approval.</p>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Doctor</th>
                                <th>Specialization</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($pending_appointments as $apt): ?>
                            <tr>
                                <td>
                                    <strong><?php echo date('d M, Y', strtotime($apt['appointment_date'])); ?></strong><br>
                                    <small><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></small>
                                </td>
                                <td>Dr. <?php echo htmlspecialchars($apt['doctor_name']); ?></td>
                                <td><?php echo htmlspecialchars($apt['specialization']); ?></td>
                                <td><?php echo htmlspecialchars($apt['symptoms']); ?></td>
                                <td><span class="status-badge status-pending">Pending</span></td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Are you sure you want to cancel?');">
                                        <input type="hidden" name="appointment_id" value="<?php echo $apt['id']; ?>">
                                        <button type="submit" name="cancel_appointment" class="btn-cancel">
                                            <i class="fas fa-times"></i> Cancel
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
                <h3><i class="fas fa-calendar-check" style="color: var(--success);"></i> Confirmed Appointments <span class="count-badge" style="background: var(--success);"><?php echo count($confirmed_appointments); ?></span></h3>
            </div>
            <div class="table-responsive">
                <?php if(empty($confirmed_appointments)): ?>
                    <div class="empty-state">
                        <i class="far fa-calendar"></i>
                        <h4>No confirmed appointments</h4>
                        <p>Book an appointment now to see a doctor.</p>
                        <a href="book_appointment.php" class="btn-primary">Book Now</a>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Doctor</th>
                                <th>Contact</th>
                                <th>Reason</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($confirmed_appointments as $apt): ?>
                            <tr>
                                <td>
                                    <strong><?php echo date('d M, Y', strtotime($apt['appointment_date'])); ?></strong><br>
                                    <small><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></small>
                                </td>
                                <td>
                                    <strong>Dr. <?php echo htmlspecialchars($apt['doctor_name']); ?></strong><br>
                                    <small><?php echo htmlspecialchars($apt['specialization']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($apt['doctor_phone']); ?></td>
                                <td><?php echo htmlspecialchars($apt['symptoms']); ?></td>
                                <td><span class="status-badge status-confirmed">Confirmed</span></td>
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
                    <div class="empty-state">
                        <p>No past appointments found.</p>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Doctor</th>
                                <th>Reason</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach(array_slice($completed_appointments, 0, 5) as $apt): ?>
                            <tr>
                                <td><?php echo date('d M, Y', strtotime($apt['appointment_date'])); ?></td>
                                <td>Dr. <?php echo htmlspecialchars($apt['doctor_name']); ?></td>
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