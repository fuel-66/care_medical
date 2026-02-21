<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: ../../pages/common/patient_login.php");
    exit;
}

// Mock Data (Replace with database fetch later)
$patient_name = $_SESSION['username'];
$email = "patient@example.com";
$phone = "+92 300 1234567";
$dob = "1995-08-15";
$gender = "Male";
$address = "Flat 404, Clifton Block 2, Karachi";
$blood_group = "O+";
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

        /* --- Profile Layout --- */
        .profile-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }

        .card { background: var(--white); border-radius: 12px; box-shadow: var(--shadow); padding: 25px; height: 100%; }
        .card-header { border-bottom: 1px solid var(--border); padding-bottom: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .card-header h3 { font-size: 1.2rem; color: var(--text-dark); font-weight: 600; }

        /* Form Styles */
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 15px; }
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; font-size: 0.9rem; color: var(--text-light); margin-bottom: 8px; font-weight: 600; }
        
        .form-control {
            width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;
            font-family: 'Open Sans', sans-serif; font-size: 0.95rem; outline: none;
            background: #f8fafc; color: var(--text-dark);
        }
        
        /* Readonly styling */
        .form-control[readonly] { cursor: not-allowed; background: #f1f5f9; }

        .btn { padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: 0.3s; text-decoration: none; display: inline-block; font-size: 0.9rem; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #1565c0; }
        .btn-outline { border: 1px solid var(--primary); color: var(--primary); background: transparent; }
        .btn-outline:hover { background: var(--primary); color: white; }

        /* Medical Info List */
        .info-list { list-style: none; padding: 0; }
        .info-list li { 
            padding: 15px 0; border-bottom: 1px solid var(--border); 
            display: flex; justify-content: space-between; align-items: center;
        }
        .info-list li:last-child { border-bottom: none; }
        .info-label { color: var(--text-light); font-size: 0.9rem; }
        .info-value { font-weight: 600; color: var(--text-dark); }

        @media (max-width: 900px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span, .user-profile span { display: none; }
            .nav-links a { justify-content: center; }
            .main-content { margin-left: 70px; padding: 20px; }
            .profile-grid { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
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
            <a href="profile.php" class="active">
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
                <small style="color: #94a3b8;">Patient</small>
            </span>
        </div>
    </aside>

    <div class="main-content">
        <div class="page-header">
            <h1>My Profile</h1>
        </div>

        <div class="profile-grid">
            
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-id-card"></i> Personal Details</h3>
                    <button class="btn btn-outline" onclick="alert('Edit feature coming soon!')">
                        <i class="fas fa-edit"></i> Edit Profile
                    </button>
                </div>
                
                <form>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="John Doe" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($patient_name); ?>" readonly>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" value="<?php echo $email; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" value="<?php echo $phone; ?>" readonly>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" value="<?php echo $dob; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Gender</label>
                            <input type="text" class="form-control" value="<?php echo $gender; ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Residential Address</label>
                        <textarea class="form-control" rows="3" readonly><?php echo $address; ?></textarea>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-file-medical"></i> Medical Info</h3>
                </div>
                
                <ul class="info-list">
                    <li>
                        <span class="info-label">Blood Group</span>
                        <span class="info-value" style="color: var(--primary);"><?php echo $blood_group; ?></span>
                    </li>
                    <li>
                        <span class="info-label">Allergies</span>
                        <span class="info-value">None</span>
                    </li>
                    <li>
                        <span class="info-label">Current Medication</span>
                        <span class="info-value">None</span>
                    </li>
                    <li>
                        <span class="info-label">Diabetic</span>
                        <span class="info-value">No</span>
                    </li>
                    <li>
                        <span class="info-label">Emergency Contact</span>
                        <span class="info-value">+92 321 0000000</span>
                    </li>
                </ul>

                <div style="margin-top: 20px; text-align: center;">
                    <button class="btn btn-primary" style="width: 100%;" onclick="alert('Medical history update coming soon!')">
                        Update Medical Record
                    </button>
                </div>
            </div>

        </div>
    </div>

</body>
</html>