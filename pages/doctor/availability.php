<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: ../../pages/common/admin_login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions/doctor_functions.php';

// Mocking DoctorFunctions if missing (Remove in production)
if (!class_exists('DoctorFunctions')) { class DoctorFunctions { public function getDoctorProfile($id) { return ['id'=>1, 'name'=>'Dr. Sarah']; } public function setAvailability($id, $d, $s, $e) { return true; } } }

$doctor_func = new DoctorFunctions();
$doctor_profile = $doctor_func->getDoctorProfile($_SESSION['user_id']);
$doctor_id = $doctor_profile['id'];

$message = '';
$error = '';

// Handle availability setting
if ($_POST && isset($_POST['set_availability'])) {
    $day = $_POST['day'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    
    if ($doctor_func->setAvailability($doctor_id, $day, $start_time, $end_time)) {
        $message = "Availability for $day has been updated!";
    } else {
        $error = "Failed to set availability. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Availability - CARE Medical</title>
    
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

        /* --- Layout --- */
        .grid-container { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; }

        /* --- Cards --- */
        .card { background: var(--white); border-radius: 12px; box-shadow: var(--shadow); padding: 25px; height: 100%; }
        .card-header { border-bottom: 1px solid var(--border); padding-bottom: 15px; margin-bottom: 20px; }
        .card-header h3 { font-size: 1.2rem; color: var(--text-dark); font-weight: 600; }

        /* Form Styles */
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; font-size: 0.9rem; color: var(--text-dark); margin-bottom: 8px; font-weight: 600; }
        
        .form-control {
            width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;
            font-family: 'Open Sans', sans-serif; font-size: 0.95rem; outline: none; transition: 0.3s;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26, 118, 209, 0.1); }

        .btn { width: 100%; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: 0.3s; background: var(--primary); color: white; margin-top: 10px; }
        .btn:hover { background: #1565c0; }

        /* Availability Grid */
        .schedule-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; }
        
        .day-card { 
            background: #f8fafc; border: 1px solid var(--border); border-radius: 10px; padding: 15px; text-align: center; 
            transition: 0.3s; cursor: default;
        }
        .day-card:hover { border-color: var(--primary); transform: translateY(-3px); box-shadow: var(--shadow); }
        .day-card h4 { margin: 0 0 5px; color: var(--text-dark); font-size: 1rem; }
        .day-card span { font-size: 0.85rem; color: var(--success); font-weight: 600; display: block; }
        .day-card i { font-size: 1.5rem; color: var(--primary); margin-bottom: 10px; }

        .weekend-card { opacity: 0.6; }
        .weekend-card span { color: var(--text-light); }

        /* Alerts */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        @media (max-width: 900px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span, .user-profile span { display: none; }
            .nav-links a { justify-content: center; }
            .main-content { margin-left: 70px; padding: 20px; }
            .grid-container { grid-template-columns: 1fr; }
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
            <a href="appointments.php">
                <i class="fas fa-calendar-check"></i> <span>Appointments</span>
            </a>
            <a href="patients.php">
                <i class="fas fa-user-injured"></i> <span>My Patients</span>
            </a>
            <a href="availability.php" class="active">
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
                <div style="font-size: 0.9rem; font-weight: 600;">Dr. <?php echo htmlspecialchars(explode(' ', $doctor_profile['name'])[0]); ?></div>
                <small style="color: #94a3b8;">Doctor</small>
            </span>
        </div>
    </aside>

    <div class="main-content">
        <div class="page-header">
            <h1>Manage Schedule</h1>
        </div>

        <div class="grid-container">
            
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-edit"></i> Set Timing</h3>
                </div>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Select Day</label>
                        <select name="day" class="form-control" required>
                            <option value="">-- Choose Day --</option>
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday">Friday</option>
                            <option value="Saturday">Saturday</option>
                            <option value="Sunday">Sunday</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Start Time</label>
                        <input type="time" name="start_time" id="start_time" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">End Time</label>
                        <input type="time" name="end_time" id="end_time" class="form-control" required>
                    </div>

                    <button type="submit" name="set_availability" class="btn">
                        <i class="fas fa-save"></i> Save Schedule
                    </button>
                </form>

                <div style="margin-top: 20px; padding: 15px; background: #fff7ed; border-radius: 8px; font-size: 0.85rem; color: #9a3412;">
                    <i class="fas fa-info-circle"></i> <strong>Note:</strong> Patients can only book appointments within these hours.
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-calendar-alt"></i> Weekly Overview</h3>
                </div>
                <div class="schedule-list">
                    <?php 
                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                    foreach($days as $day): 
                    ?>
                    <div class="day-card">
                        <i class="fas fa-briefcase-medical"></i>
                        <h4><?php echo $day; ?></h4>
                        <span>09:00 AM - 05:00 PM</span>
                    </div>
                    <?php endforeach; ?>

                    <div class="day-card weekend-card">
                        <i class="fas fa-mug-hot" style="color: #94a3b8;"></i>
                        <h4>Saturday</h4>
                        <span>On Leave</span>
                    </div>
                    <div class="day-card weekend-card">
                        <i class="fas fa-mug-hot" style="color: #94a3b8;"></i>
                        <h4>Sunday</h4>
                        <span>On Leave</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Auto-calculate end time (8 hours shift)
        document.getElementById('start_time').addEventListener('change', function() {
            const startTime = this.value;
            if(startTime) {
                let [hours, minutes] = startTime.split(':');
                let endHours = parseInt(hours) + 8;
                if(endHours > 23) endHours = 23; // Cap at 11 PM
                document.getElementById('end_time').value = `${String(endHours).padStart(2, '0')}:${minutes}`;
            }
        });

        // Validate end time
        document.querySelector('form').addEventListener('submit', function(e) {
            const start = document.getElementById('start_time').value;
            const end = document.getElementById('end_time').value;
            if(start >= end) {
                e.preventDefault();
                alert('End time must be later than start time.');
            }
        });
    </script>

</body>
</html>