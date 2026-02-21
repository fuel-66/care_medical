<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: ../../pages/common/admin_login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions/doctor_functions.php';

// Function check (Safety)
if (!class_exists('DoctorFunctions')) {
    die("Error: DoctorFunctions class not found.");
}

$doctor_func = new DoctorFunctions();
$doctor_profile = $doctor_func->getDoctorProfile($_SESSION['user_id']);
$doctor_id = $doctor_profile['id'];

// --- REAL DATABASE LOGIC STARTS HERE ---
$database = new Database();
$conn = $database->getConnection();

// Query to fetch patients who have appointments with this doctor
// Also calculates total visits and last visit date
$query = "SELECT DISTINCT p.*, COUNT(a.id) as appointment_count, 
                 MAX(a.appointment_date) as last_visit
          FROM patients p 
          INNER JOIN appointments a ON p.id = a.patient_id 
          WHERE a.doctor_id = :doctor_id 
          GROUP BY p.id 
          ORDER BY last_visit DESC";

$stmt = $conn->prepare($query);
$stmt->bindParam(":doctor_id", $doctor_id);
$stmt->execute();
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
// --- DATABASE LOGIC ENDS ---

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Patients - CARE Medical</title>
    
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

        /* --- Stats Grid --- */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        
        .stat-card { background: var(--white); padding: 20px; border-radius: 12px; box-shadow: var(--shadow); text-align: center; }
        .stat-card h3 { font-size: 2rem; font-weight: 700; color: var(--primary); margin: 0; }
        .stat-card p { font-size: 0.9rem; color: var(--text-light); margin: 0; }

        /* --- Table Section --- */
        .card { background: var(--white); border-radius: 12px; box-shadow: var(--shadow); padding: 25px; margin-bottom: 30px; }
        .card-header { border-bottom: 1px solid var(--border); padding-bottom: 15px; margin-bottom: 20px; }
        .card-header h2 { font-size: 1.2rem; color: var(--text-dark); font-weight: 600; display: flex; align-items: center; gap: 10px; }

        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: var(--text-dark); font-weight: 600; text-align: left; padding: 15px; border-bottom: 2px solid var(--border); font-size: 0.9rem; }
        td { padding: 15px; border-bottom: 1px solid var(--border); color: var(--text-light); font-size: 0.9rem; vertical-align: middle; }
        tr:hover { background-color: #f8fafc; }

        /* Patient Info in Table */
        .patient-cell { display: flex; align-items: center; gap: 12px; }
        .patient-avatar-circle { 
            width: 40px; height: 40px; background: #e0f2fe; color: var(--primary); 
            border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;
        }

        /* Badges */
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fff7ed; color: #9a3412; }

        /* Empty State */
        .empty-state { text-align: center; padding: 40px; color: var(--text-light); }
        .empty-state i { font-size: 3rem; margin-bottom: 15px; color: #cbd5e1; }

        /* Insights List */
        .insights-list { list-style: none; padding: 0; }
        .insights-list li { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed var(--border); font-size: 0.9rem; }
        .insights-list li:last-child { border-bottom: none; }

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
            <a href="doctor_dashboard.php">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            <a href="appointments.php">
                <i class="fas fa-calendar-check"></i> <span>Appointments</span>
            </a>
            <a href="patients.php" class="active">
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
                <div style="font-size: 0.9rem; font-weight: 600;">Dr. <?php echo htmlspecialchars(explode(' ', $doctor_profile['name'])[0]); ?></div>
                <small style="color: #94a3b8;">Doctor</small>
            </span>
        </div>
    </aside>

    <div class="main-content">
        <div class="page-header">
            <h1>My Patients</h1>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo count($patients); ?></h3>
                <p>Total Patients</p>
            </div>
            <div class="stat-card">
                <h3>
                    <?php 
                        // Logic: Active if visited in last 30 days
                        $recentPatients = array_filter($patients, function($patient) {
                            if(isset($patient['last_visit'])) {
                                return strtotime($patient['last_visit']) >= strtotime('-30 days');
                            }
                            return false;
                        });
                        echo count($recentPatients);
                    ?>
                </h3>
                <p>Active (30 Days)</p>
            </div>
            <div class="stat-card">
                <h3>
                    <?php 
                        // Sum of all appointments count
                        $totalAppointments = array_sum(array_column($patients, 'appointment_count'));
                        echo $totalAppointments;
                    ?>
                </h3>
                <p>Total Visits</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-list"></i> Patient Directory</h2>
            </div>

            <?php if(empty($patients)): ?>
                <div class="empty-state">
                    <i class="fas fa-users-slash"></i>
                    <h3>No Patients Found</h3>
                    <p>You haven't treated any patients yet.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Patient Name</th>
                                <th>Contact Info</th>
                                <th>Gender</th>
                                <th>Visits</th>
                                <th>Last Visit</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($patients as $patient): ?>
                            <tr>
                                <td>
                                    <div class="patient-cell">
                                        <div class="patient-avatar-circle">
                                            <?php echo strtoupper(substr($patient['name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <strong><?php echo htmlspecialchars($patient['name']); ?></strong><br>
                                            <small>DOB: <?php echo $patient['date_of_birth'] ?? 'N/A'; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($patient['phone']); ?><br>
                                    <small><?php echo htmlspecialchars($patient['email'] ?? ''); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($patient['gender'] ?? 'N/A'); ?></td>
                                <td><span class="badge badge-success"><?php echo $patient['appointment_count']; ?> Visits</span></td>
                                <td>
                                    <?php echo $patient['last_visit'] ? date('d M, Y', strtotime($patient['last_visit'])) : 'N/A'; ?>
                                </td>
                                <td>
                                    <?php 
                                        $is_active = false;
                                        if(isset($patient['last_visit'])) {
                                            $is_active = strtotime($patient['last_visit']) >= strtotime('-30 days');
                                        }
                                        echo $is_active ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-warning">Inactive</span>';
                                    ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <?php if(!empty($patients)): ?>
        <div class="card" style="max-width: 600px;">
            <div class="card-header">
                <h2><i class="fas fa-chart-pie"></i> Gender Distribution</h2>
            </div>
            <div style="padding: 0 10px;">
                <ul class="insights-list">
                    <?php
                        $genderCount = array_count_values(array_column($patients, 'gender'));
                        foreach($genderCount as $gender => $count):
                            $genderName = $gender ?: 'Not Specified';
                            $percent = round(($count / count($patients)) * 100, 1);
                    ?>
                    <li>
                        <span><?php echo htmlspecialchars($genderName); ?></span>
                        <span><strong><?php echo $count; ?></strong> (<?php echo $percent; ?>%)</span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

    </div>

</body>
</html>