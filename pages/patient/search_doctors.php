<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: ../../pages/common/patient_login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions/patient_functions.php';
require_once __DIR__ . '/../../functions/admin_functions.php';

// Mocking if functions missing (Remove in production)
if (!class_exists('PatientFunctions')) { class PatientFunctions { public function searchDoctors($s, $c) { return []; } public function getPatientProfile($id) { return ['name' => 'User']; } } }
if (!class_exists('AdminFunctions')) { class AdminFunctions { public function getAllCities() { return []; } } }

$patient_func = new PatientFunctions();
$admin_func = new AdminFunctions();

$patient_name = $_SESSION['username']; 

$specialization = $_GET['specialization'] ?? '';
$city_id = $_GET['city_id'] ?? '';

$doctors = $patient_func->searchDoctors($specialization, $city_id);
$cities = $admin_func->getAllCities();

// Get unique specializations from results or pre-defined list
$specializations = ['Cardiology', 'Neurology', 'Pediatrics', 'Orthopedics', 'Dermatology', 'General Physician'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Doctors - CARE Medical</title>
    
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

        /* --- Search Filter Box --- */
        .search-card {
            background: var(--white); padding: 25px; border-radius: 12px; 
            box-shadow: var(--shadow); margin-bottom: 30px;
        }
        .search-card h3 { font-size: 1.1rem; color: var(--text-dark); margin-bottom: 15px; }
        
        .filter-form { display: grid; grid-template-columns: 1fr 1fr auto; gap: 20px; align-items: end; }
        
        .form-label { display: block; font-size: 0.9rem; color: var(--text-light); margin-bottom: 5px; font-weight: 600; }
        .form-select { 
            width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; 
            font-family: 'Open Sans', sans-serif; font-size: 0.95rem; outline: none; 
        }
        .btn-search { 
            background: var(--primary); color: white; padding: 12px 25px; 
            border-radius: 8px; font-weight: 600; border: none; cursor: pointer; transition: 0.3s;
        }
        .btn-search:hover { background: #1565c0; }

        /* --- Doctor Grid --- */
        .doctors-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }

        .doctor-card {
            background: var(--white); border-radius: 12px; box-shadow: var(--shadow); 
            padding: 20px; transition: transform 0.3s; display: flex; flex-direction: column;
        }
        .doctor-card:hover { transform: translateY(-5px); }

        .doc-header { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; }
        .doc-img { 
            width: 60px; height: 60px; background: #e0f2fe; color: var(--primary); 
            border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem;
        }
        .doc-info h3 { font-size: 1.1rem; color: var(--text-dark); margin: 0 0 3px; }
        .doc-info span { font-size: 0.85rem; color: var(--text-light); background: #f1f5f9; padding: 2px 8px; border-radius: 10px; }

        .doc-details { margin-bottom: 20px; flex: 1; }
        .detail-item { display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--text-light); margin-bottom: 8px; }
        .detail-item i { width: 20px; text-align: center; color: var(--primary); }

        .btn-book { 
            background: var(--white); color: var(--primary); border: 1px solid var(--primary); 
            padding: 10px; text-align: center; border-radius: 8px; text-decoration: none; 
            font-weight: 600; transition: 0.3s; display: block;
        }
        .btn-book:hover { background: var(--primary); color: white; }

        /* Empty State */
        .empty-state { text-align: center; padding: 50px; color: var(--text-light); grid-column: 1 / -1; }
        .empty-state i { font-size: 3rem; margin-bottom: 15px; color: #cbd5e1; }

        @media (max-width: 900px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span, .user-profile span { display: none; }
            .nav-links a { justify-content: center; }
            .main-content { margin-left: 70px; padding: 20px; }
            .filter-form { grid-template-columns: 1fr; }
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
            <a href="my_appointments.php">
                <i class="fas fa-history"></i> <span>My Appointments</span>
            </a>
            <a href="search_doctors.php" class="active">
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
            <h1>Find a Specialist</h1>
        </div>

        <div class="search-card">
            <h3><i class="fas fa-filter"></i> Filter Doctors</h3>
            <form method="GET" class="filter-form">
                <div>
                    <label class="form-label">Specialization</label>
                    <select name="specialization" class="form-select">
                        <option value="">All Specialists</option>
                        <?php foreach($specializations as $spec): ?>
                            <option value="<?php echo $spec; ?>" <?php echo $specialization == $spec ? 'selected' : ''; ?>>
                                <?php echo $spec; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="form-label">City</label>
                    <select name="city_id" class="form-select">
                        <option value="">All Cities</option>
                        <?php foreach($cities as $city): ?>
                            <option value="<?php echo $city['id']; ?>" <?php echo $city_id == $city['id'] ? 'selected' : ''; ?>>
                                <?php echo $city['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn-search">
                    <i class="fas fa-search"></i> Search
                </button>
            </form>
        </div>

        <div class="doctors-grid">
            <?php if(empty($doctors)): ?>
                <div class="empty-state">
                    <i class="fas fa-user-md-slash"></i>
                    <h3>No Doctors Found</h3>
                    <p>Try changing your filters or browse all doctors.</p>
                    <a href="search_doctors.php" style="color: var(--primary);">Clear Filters</a>
                </div>
            <?php else: ?>
                <?php foreach($doctors as $doctor): ?>
                <div class="doctor-card">
                    <div class="doc-header">
                        <div class="doc-img"><i class="fas fa-user-md"></i></div>
                        <div class="doc-info">
                            <h3>Dr. <?php echo htmlspecialchars($doctor['name']); ?></h3>
                            <span><?php echo htmlspecialchars($doctor['specialization']); ?></span>
                        </div>
                    </div>
                    
                    <div class="doc-details">
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <?php echo htmlspecialchars($doctor['city_name'] ?? 'Location N/A'); ?>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-briefcase"></i>
                            <?php echo htmlspecialchars($doctor['experience_years'] ?? 'N/A'); ?> Years Experience
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-graduation-cap"></i>
                            <?php echo htmlspecialchars($doctor['qualifications'] ?? 'MBBS'); ?>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-money-bill-wave"></i>
                            Rs. <?php echo htmlspecialchars($doctor['fees'] ?? '0'); ?> / Visit
                        </div>
                    </div>

                    <a href="book_appointment.php?doctor_id=<?php echo $doctor['id']; ?>" class="btn-book">
                        Book Appointment
                    </a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>