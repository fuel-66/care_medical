<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: ../../pages/common/patient_login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions/admin_functions.php';
require_once __DIR__ . '/../../functions/patient_functions.php';

// Mocking classes if files are missing (Remove in production)
if (!class_exists('AdminFunctions')) { class AdminFunctions { public function getAllDoctors() { return []; } } }
if (!class_exists('PatientFunctions')) { class PatientFunctions { public function getPatientProfile($id) { return ['id'=>1, 'name'=>'User']; } public function bookAppointment() { return "Success"; } } }

$admin = new AdminFunctions();
$patient_func = new PatientFunctions();

// Get patient profile
$patient_profile = $patient_func->getPatientProfile($_SESSION['user_id']);
$patient_id = $patient_profile['id'];
$patient_name = $patient_profile['name'] ?? $_SESSION['username'];

$doctors = $admin->getAllDoctors();
$doctor_id = $_GET['doctor_id'] ?? '';

// Handle appointment booking
if ($_POST && isset($_POST['book_appointment'])) {
    $doctor_id = sanitizeInput($_POST['doctor_id']);
    $appointment_date = sanitizeInput($_POST['appointment_date']);
    $appointment_time = sanitizeInput($_POST['appointment_time']);
    $symptoms = sanitizeInput($_POST['symptoms']);
    $appointment_type = sanitizeInput($_POST['appointment_type']);
    $additional_notes = sanitizeInput($_POST['additional_notes']);
    
    $result = $patient_func->bookAppointment($patient_id, $doctor_id, $appointment_date, $appointment_time, $symptoms, $appointment_type, $additional_notes);
    
    if (strpos($result, 'successfully') !== false) {
        $message = $result;
        // header("Location: my_appointments.php?success=1"); // Uncomment in production
    } else {
        $error = $result;
    }
}

// Get selected doctor details
$selected_doctor = null;
if($doctor_id) {
    foreach($doctors as $doctor) {
        if($doctor['id'] == $doctor_id) {
            $selected_doctor = $doctor;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - CARE Medical</title>
    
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

        /* --- Layout --- */
        .booking-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }

        /* --- Cards --- */
        .card { background: var(--white); border-radius: 12px; box-shadow: var(--shadow); padding: 25px; height: 100%; }
        .card-header { border-bottom: 1px solid var(--border); padding-bottom: 15px; margin-bottom: 20px; }
        .card-header h3 { font-size: 1.2rem; color: var(--text-dark); font-weight: 600; }

        /* --- Form Styles --- */
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 15px; }
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; font-size: 0.9rem; color: var(--text-dark); margin-bottom: 8px; font-weight: 600; }
        
        .form-control {
            width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;
            font-family: 'Open Sans', sans-serif; font-size: 0.95rem; outline: none; transition: 0.3s;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26, 118, 209, 0.1); }
        textarea.form-control { resize: vertical; min-height: 100px; }

        /* Buttons */
        .btn { padding: 12px 25px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: 0.3s; text-decoration: none; display: inline-block; font-size: 0.95rem; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #1565c0; }
        .btn-secondary { background: #f1f5f9; color: var(--text-dark); }
        .btn-secondary:hover { background: #e2e8f0; }

        /* Doctor Info Card */
        .doctor-card-selected {
            background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 10px; padding: 15px;
            display: flex; gap: 15px; align-items: center; margin-bottom: 20px;
        }
        .doc-icon { width: 50px; height: 50px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }

        /* Steps */
        .steps-list { list-style: none; padding: 0; }
        .steps-list li { display: flex; gap: 15px; margin-bottom: 20px; }
        .step-number { 
            width: 30px; height: 30px; background: var(--primary); color: white; 
            border-radius: 50%; display: flex; align-items: center; justify-content: center; 
            font-weight: bold; font-size: 0.9rem; flex-shrink: 0;
        }
        .step-content h4 { margin: 0 0 5px; font-size: 1rem; color: var(--text-dark); }
        .step-content p { margin: 0; font-size: 0.85rem; color: var(--text-light); }

        /* Alerts */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        @media (max-width: 900px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span, .user-profile span { display: none; }
            .nav-links a { justify-content: center; }
            .main-content { margin-left: 70px; padding: 20px; }
            .booking-grid { grid-template-columns: 1fr; }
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
            <a href="profile.php">
                <i class="fas fa-user-circle"></i> <span>My Profile</span>
            </a>
            <a href="book_appointment.php" class="active">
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
            <h1>Book an Appointment</h1>
        </div>

        <?php if(isset($message)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="booking-grid">
            
            <div class="card">
                <div class="card-header">
                    <h3>Appointment Details</h3>
                </div>

                <form method="POST" id="appointmentForm">
                    <input type="hidden" name="doctor_id" value="<?php echo $selected_doctor ? $selected_doctor['id'] : ''; ?>">

                    <?php if($selected_doctor): ?>
                        <div class="doctor-card-selected">
                            <div class="doc-icon"><i class="fas fa-user-md"></i></div>
                            <div style="flex: 1;">
                                <h4 style="margin:0;">Dr. <?php echo $selected_doctor['name']; ?></h4>
                                <small style="color: #64748b;"><?php echo $selected_doctor['specialization']; ?></small>
                            </div>
                            <a href="search_doctors.php" style="color: var(--primary); font-size: 0.85rem; font-weight: 600;">Change</a>
                        </div>
                    <?php else: ?>
                        <div class="form-group">
                            <label class="form-label">Select Doctor *</label>
                            <select name="doctor_id" class="form-control" required>
                                <option value="">-- Choose a Specialist --</option>
                                <?php foreach($doctors as $doctor): ?>
                                    <option value="<?php echo $doctor['id']; ?>">
                                        Dr. <?php echo $doctor['name']; ?> (<?php echo $doctor['specialization']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small style="color: #64748b; display: block; margin-top: 5px;">
                                Don't see your doctor? <a href="search_doctors.php" style="color: var(--primary);">Search Here</a>
                            </small>
                        </div>
                    <?php endif; ?>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Preferred Date *</label>
                            <input type="date" name="appointment_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Preferred Time *</label>
                            <select name="appointment_time" class="form-control" required>
                                <option value="">Select Time Slot</option>
                                <option value="09:00:00">09:00 AM - 10:00 AM</option>
                                <option value="10:00:00">10:00 AM - 11:00 AM</option>
                                <option value="11:00:00">11:00 AM - 12:00 PM</option>
                                <option value="14:00:00">02:00 PM - 03:00 PM</option>
                                <option value="15:00:00">03:00 PM - 04:00 PM</option>
                                <option value="16:00:00">04:00 PM - 05:00 PM</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Type of Visit</label>
                        <select name="appointment_type" class="form-control">
                            <option value="consultation">General Consultation</option>
                            <option value="followup">Follow-up Visit</option>
                            <option value="checkup">Routine Checkup</option>
                            <option value="emergency">Urgent / Emergency</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Symptoms / Reason *</label>
                        <textarea name="symptoms" class="form-control" rows="3" placeholder="Describe how you are feeling..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Additional Notes (Optional)</label>
                        <textarea name="additional_notes" class="form-control" rows="2" placeholder="Any allergies or past history?"></textarea>
                    </div>

                    <div style="margin-top: 20px;">
                        <button type="submit" name="book_appointment" class="btn btn-primary">
                            Confirm Booking <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="card" style="background: #f8fafc; border: none; box-shadow: none;">
                <div class="card-header" style="background: transparent;">
                    <h3>How it Works</h3>
                </div>
                
                <ul class="steps-list">
                    <li>
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h4>Submit Request</h4>
                            <p>Fill in the details and choose your preferred doctor and time.</p>
                        </div>
                    </li>
                    <li>
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h4>Doctor Confirmation</h4>
                            <p>The doctor will review your request and approve it based on availability.</p>
                        </div>
                    </li>
                    <li>
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h4>Visit Clinic</h4>
                            <p>Arrive 10 minutes early at the clinic with your appointment ID.</p>
                        </div>
                    </li>
                </ul>

                <div style="background: #e0f2fe; padding: 15px; border-radius: 8px; margin-top: 20px;">
                    <h4 style="color: #0284c7; margin: 0 0 5px; font-size: 0.95rem;"><i class="fas fa-info-circle"></i> Note</h4>
                    <p style="font-size: 0.85rem; color: #334155; margin: 0;">
                        Your appointment is <strong>pending</strong> until the doctor approves it. You can check the status in "My Appointments".
                    </p>
                </div>
            </div>

        </div>
    </div>

</body>
</html>