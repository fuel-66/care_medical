<?php
session_start();

// If already logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/admin_dashboard.php");
    } elseif ($_SESSION['role'] == 'doctor') {
        header("Location: ../doctor/doctor_dashboard.php");
    } elseif ($_SESSION['role'] == 'patient') {
        header("Location: ../patient/patient_dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CARE Medical</title>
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
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Open Sans', sans-serif;
            height: 100vh;
            display: flex;
            overflow: hidden;
            background: white;
        }

        /* --- Right Side: Login Form (Ab Right side pe hai) --- */
        .login-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 80px;
            background: white;
            position: relative;
            z-index: 2;
            box-shadow: -10px 0 30px rgba(0,0,0,0.05); /* Shadow left side pe dikhega */
        }

        .logo-area {
            margin-bottom: 40px;
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .welcome-text h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            color: var(--secondary);
            margin-bottom: 10px;
        }

        .welcome-text p {
            color: var(--grey);
            margin-bottom: 40px;
        }

        .choice-grid {
            display: grid;
            gap: 20px;
        }

        .choice-card {
            display: flex;
            align-items: center;
            padding: 20px;
            border: 2px solid #eee;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
            background: white;
        }

        .choice-icon {
            width: 50px;
            height: 50px;
            background: var(--light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary);
            margin-right: 20px;
            transition: 0.3s;
        }

        .choice-info h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
            color: var(--secondary);
            margin-bottom: 4px;
        }

        .choice-info p {
            font-size: 0.85rem;
            color: var(--grey);
        }

        /* Hover Effects */
        .choice-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(26, 118, 209, 0.1);
        }

        .choice-card:hover .choice-icon {
            background: var(--primary);
            color: white;
        }

        .bottom-links {
            margin-top: 30px;
            font-size: 0.9rem;
            color: var(--grey);
        }
        
        .bottom-links a {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        /* --- Left Side: Animation (Ab Left side pe hai) --- */
        .animation-wrapper {
            flex: 1.2;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%), url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80');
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

        .anim-content {
            position: relative;
            z-index: 2;
        }

        .anim-content h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 3.5rem;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .typewriter {
            font-size: 1.5rem;
            font-family: 'Open Sans', sans-serif;
            min-height: 30px;
            color: var(--accent);
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .animation-wrapper { display: none; }
            .login-wrapper { padding: 40px 20px; }
            .welcome-text h2 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

    <div class="animation-wrapper">
        <div class="anim-content">
            <h1>We Provide <br>Best Healthcare</h1>
            <div class="typewriter" id="typing-text"></div>
        </div>
    </div>

    <div class="login-wrapper">
        <div class="logo-area">
            <i class="fas fa-heartbeat"></i> CARE<span>Medical</span>
        </div>

        <div class="welcome-text">
            <h2>Welcome Back!</h2>
            <p>Please choose your login type to continue to your dashboard.</p>
        </div>

        <div class="choice-grid">
            <a href="patient_login.php" class="choice-card">
                <div class="choice-icon">
                    <i class="fas fa-user-injured"></i>
                </div>
                <div class="choice-info">
                    <h3>Patient Login</h3>
                    <p>Book appointments & view history</p>
                </div>
            </a>

            <a href="admin_login.php" class="choice-card">
                <div class="choice-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="choice-info">
                    <h3>Doctor / Admin Login</h3>
                    <p>Manage patients & hospital data</p>
                </div>
            </a>
        </div>

        <div class="bottom-links">
            New Patient? <a href="patient_register.php">Create an Account</a>
            <br>
            <a href="../index.php" style="font-size: 0.85rem; color: var(--grey); margin-top: 10px; display: inline-block;">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>

    <script>
        // Typing Animation Script
        const texts = ["Expert Doctors", "24/7 Support", "Modern Facilities", "Digital Reports"];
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
                setTimeout(type, 2000); // Wait 2 seconds before next word
            } else {
                setTimeout(type, 100); // Typing speed
            }
        })();
    </script>
</body>
</html>