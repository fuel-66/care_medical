<?php
session_start();

// If already logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/admin_dashboard.php");
    } elseif ($_SESSION['role'] == 'doctor') {
        header("Location: ../doctor/doctor_dashboard.php");
    }
    exit;
}

// Database connection directly
$host = "localhost";
$db_name = "care_medical";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$error = '';

if($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    try {
        // Check user in database
        $query = "SELECT id, username, password, role FROM users WHERE username = :username AND role IN ('admin', 'doctor')";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verify password
            if(password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                if($user['role'] == 'admin') {
                    header("Location: ../admin/admin_dashboard.php");
                } elseif($user['role'] == 'doctor') {
                    header("Location: ../doctor/doctor_dashboard.php");
                }
                exit;
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "User not found or not authorized!";
        }
    } catch(PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin/Doctor Login - CARE Medical</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1a76d1;
            --primary-dark: #125496;
            --secondary: #2c2d3f;
            --accent: #10bc83;
            --light: #f1f7fd;
            --grey: #7d879c;
            --error: #e74c3c;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Open Sans', sans-serif;
            height: 100vh;
            display: flex;
            overflow: hidden;
            background: white;
        }

        /* --- Left Side: Sticky Animation --- */
        .animation-wrapper {
            flex: 1.2;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%), url('https://images.unsplash.com/photo-1516574187841-69301976e499?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80');
            background-blend-mode: multiply;
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            padding: 40px;
        }

        .anim-content { position: relative; z-index: 2; }
        .anim-content h1 { font-family: 'Poppins', sans-serif; font-size: 3.5rem; margin-bottom: 20px; line-height: 1.2; }
        .typewriter { font-size: 1.5rem; font-family: 'Open Sans', sans-serif; min-height: 30px; color: var(--accent); font-weight: 600; }

        /* --- Right Side: Login Form --- */
        .login-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 80px;
            background: white;
            position: relative;
            z-index: 2;
            box-shadow: -10px 0 30px rgba(0,0,0,0.05);
        }

        .logo-area {
            margin-bottom: 30px;
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .welcome-text h2 { font-family: 'Poppins', sans-serif; font-size: 2rem; color: var(--secondary); margin-bottom: 5px; }
        .welcome-text p { color: var(--grey); margin-bottom: 30px; }

        /* Form Styling */
        .form-group { margin-bottom: 20px; position: relative; }
        
        .form-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--grey);
        }

        .form-control {
            width: 100%;
            padding: 15px 15px 15px 45px; /* Extra padding left for icon */
            border: 2px solid #eee;
            border-radius: 50px;
            font-family: 'Open Sans', sans-serif;
            font-size: 1rem;
            transition: 0.3s;
            outline: none;
        }

        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 4px var(--light); }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-login:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(26, 118, 209, 0.3); }

        .error-msg {
            background: #ffeaea;
            color: var(--error);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 0.9rem;
            border-left: 4px solid var(--error);
        }

        .bottom-links { margin-top: 30px; text-align: center; font-size: 0.9rem; color: var(--grey); }
        .bottom-links a { color: var(--primary); font-weight: 600; text-decoration: none; }
        
        @media (max-width: 900px) {
            .animation-wrapper { display: none; }
            .login-wrapper { padding: 40px 20px; }
        }
    </style>
</head>
<body>

    <div class="animation-wrapper">
        <div class="anim-content">
            <h1>Hospital <br>Administration</h1>
            <div class="typewriter" id="typing-text"></div>
        </div>
    </div>

    <div class="login-wrapper">
        <div class="logo-area">
            <i class="fas fa-heartbeat"></i> CARE<span>Medical</span>
        </div>

        <div class="welcome-text">
            <h2>Staff Portal</h2>
            <p>Secure login for Doctors and Administrators.</p>
        </div>

        <?php if(!empty($error)): ?>
            <div class="error-msg">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <i class="fas fa-user-shield"></i>
                <input type="text" name="username" class="form-control" placeholder="Admin/Doctor Username" required>
            </div>
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" class="form-control" placeholder="Secure Password" required>
            </div>
            
            <button type="submit" class="btn-login">
                Access Dashboard <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <div class="bottom-links">
            <a href="patient_login.php" style="color: var(--grey); font-size: 0.85rem;">
                <i class="fas fa-user-injured"></i> Switch to Patient Login
            </a>
            <br><br>
            <a href="../index.php" style="color: var(--grey); font-size: 0.85rem;">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>

    <script>
        // Typing Animation specific for Staff
        const texts = ["Manage Patients", "View Appointments", "Hospital Records", "Doctor Portal"];
        let count = 0;
        let index = 0;
        let currentText = "";
        let letter = "";
        
        (function type() {
            if (count === texts.length) {
                count = 0;
            }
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