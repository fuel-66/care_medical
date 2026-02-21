<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'patient') {
    header("Location: ../patient/patient_dashboard.php");
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../auth.php';

$auth = new Auth();
$message = '';
$error = '';

if($_POST && isset($_POST['register'])) {
    $username = sanitizeInput($_POST['username']);
    $password = sanitizeInput($_POST['password']);
    $email = sanitizeInput($_POST['email']);
    $name = sanitizeInput($_POST['name']);
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);
    $dob = sanitizeInput($_POST['dob']);
    $gender = sanitizeInput($_POST['gender']);
    
    $user_data = [
        'name' => $name,
        'phone' => $phone,
        'address' => $address,
        'dob' => $dob,
        'gender' => $gender
    ];
    
    $result = $auth->register($username, $password, $email, 'patient', $user_data);
    
    if ($result == "Registration successful!") {
        // CHANGE: Auto-login removed. Redirect to Login page with success flag.
        header("Location: patient_login.php?success=1");
        exit;
    } else {
        $error = $result;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration - CARE Medical</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1a76d1;
            --primary-dark: #125496;
            --secondary: #2c2d3f;
            --accent: #10bc83;
            --light: #f8f9fa;
            --grey: #7d879c;
            --error: #e74c3c;
            --success: #27ae60;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Open Sans', sans-serif;
            min-height: 100vh; 
            display: flex;
            background: white;
        }

        /* --- Left Side: Sticky Animation --- */
        .animation-wrapper {
            width: 45%; 
            height: 100vh; 
            position: sticky; 
            top: 0;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            padding: 40px;
            overflow: hidden;
        }

        .circle { position: absolute; border-radius: 50%; background: rgba(255, 255, 255, 0.1); }
        .c1 { width: 300px; height: 300px; top: -50px; left: -50px; }
        .c2 { width: 200px; height: 200px; bottom: 50px; right: -50px; }
        .c3 { width: 100px; height: 100px; bottom: 50%; left: 20%; }

        .anim-content { position: relative; z-index: 2; }
        .anim-content h1 { font-family: 'Poppins', sans-serif; font-size: 3rem; margin-bottom: 20px; line-height: 1.2; font-weight: 700; }
        .typewriter { font-size: 1.3rem; font-family: 'Open Sans', sans-serif; min-height: 30px; color: var(--accent); font-weight: 600; background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 20px; display: inline-block;}

        /* --- Right Side: Registration Form --- */
        .register-wrapper {
            flex: 1; 
            padding: 60px;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo-area {
            margin-bottom: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .welcome-text h2 { font-family: 'Poppins', sans-serif; font-size: 2rem; color: var(--secondary); margin-bottom: 5px; }
        .welcome-text p { color: var(--grey); margin-bottom: 30px; font-size: 1rem; }

        /* Form Grid */
        .form-grid { display: grid; gap: 20px; }
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        .form-label { display: block; font-size: 0.9rem; color: var(--secondary); margin-bottom: 8px; font-weight: 600; }
        
        .form-control {
            width: 100%;
            padding: 14px 16px; 
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Open Sans', sans-serif;
            font-size: 1rem;
            transition: all 0.3s;
            outline: none;
            background: var(--light);
        }

        .form-control:focus { border-color: var(--primary); background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        textarea.form-control { resize: none; }

        .btn-register {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-register:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(26, 118, 209, 0.3); }

        .alert { padding: 15px; border-radius: 8px; margin-bottom: 25px; text-align: center; font-size: 0.95rem; }
        .alert-error { background: #ffeaea; color: var(--error); border: 1px solid #ffcaca; }
        .alert-success { background: #eaffea; color: var(--success); border: 1px solid #c3e6cb; }

        .bottom-links { margin-top: 30px; text-align: center; font-size: 0.95rem; color: var(--grey); border-top: 1px solid #eee; padding-top: 25px; }
        .bottom-links a { color: var(--primary); font-weight: 600; text-decoration: none; }

        /* Responsive Fix */
        @media (max-width: 900px) {
            body { flex-direction: column; }
            .animation-wrapper { 
                width: 100%; 
                height: 200px; 
                position: relative; 
                padding: 20px;
            }
            .animation-wrapper h1 { font-size: 2rem; margin-bottom: 10px; }
            .c1, .c2, .c3 { display: none; } 
            .register-wrapper { padding: 30px 20px; }
            .row-2 { grid-template-columns: 1fr; gap: 15px; }
        }
    </style>
</head>
<body>

    <div class="animation-wrapper">
        <div class="circle c1"></div>
        <div class="circle c2"></div>
        <div class="circle c3"></div>
        
        <div class="anim-content">
            <h1>Join Our <br>Community</h1>
            <div class="typewriter" id="typing-text"></div>
        </div>
    </div>

    <div class="register-wrapper">
        <div class="logo-area">
            <i class="fas fa-heartbeat"></i> CARE<span>Medical</span>
        </div>

        <div class="welcome-text">
            <h2>Create Patient Account</h2>
            <p>Register yourself to book appointments and track your health.</p>
        </div>

        <?php if($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-grid">
                <div class="row-2">
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Choose username" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Create password" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                </div>

                <div class="row-2">
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" placeholder="0300-1234567" required>
                    </div>
                </div>

                <div class="row-2">
                    <div class="form-group">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-control" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="3" placeholder="Your full residential address" required></textarea>
                </div>

                <button type="submit" name="register" class="btn-register">
                    Register Now <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </form>

        <div class="bottom-links">
            Already have an account? <a href="patient_login.php">Login here</a>
            <br><br>
            <a href="../index.php" style="color: var(--grey); font-size: 0.9rem;">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>

    <script>
        const texts = ["Start Your Journey", "Prioritize Health", "Easy Appointments", "Secure Records"];
        let count = 0;
        let index = 0;
        let currentText = "";
        let letter = "";
        
        (function type() {
            if (count === texts.length) { count = 0; }
            currentText = texts[count];
            letter = currentText.slice(0, ++index);
            
            document.getElementById("typing-text").textContent = letter;
            
            if (letter.length === currentText.length) {
                count++;
                index = 0;
                setTimeout(type, 2000);
            } else {
                setTimeout(type, 100);
            }
        })();
    </script>
</body>
</html>