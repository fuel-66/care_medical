<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CARE Medical Center - Advanced Healthcare</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1a76d1; /* Professional Medical Blue */
            --primary-dark: #125496;
            --secondary: #2c2d3f; /* Dark Text */
            --accent: #10bc83; /* Success Green/Teal */
            --light: #f1f7fd;
            --white: #ffffff;
            --grey: #7d879c;
            --gradient: linear-gradient(135deg, #1a76d1 0%, #3098f3 100%);
            --shadow: 0 5px 30px rgba(0,0,0,0.08);
            --border-radius: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            line-height: 1.7;
            color: var(--secondary);
            background-color: #fff;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            color: var(--secondary);
            font-weight: 700;
        }

        a { text-decoration: none; transition: 0.3s; }
        ul { list-style: none; }

        /* Top Bar - Hospital Standard */
        .top-bar {
            background: var(--secondary);
            color: var(--white);
            padding: 10px 0;
            font-size: 0.85rem;
            display: block;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .top-bar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-info span { margin-right: 20px; }
        .top-info i { color: var(--accent); margin-right: 8px; }

        /* Navigation */
        .header {
            background: var(--white);
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i { font-size: 2rem; }
        .logo span { color: var(--secondary); }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            color: var(--secondary);
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            position: relative;
        }

        .nav-links a:hover, .nav-links a.active { color: var(--primary); }
        
        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background: var(--primary);
            transition: 0.3s;
        }
        
        .nav-links a:hover::after { width: 100%; }

        /* Buttons */
        .btn {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            border: none;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(26, 118, 209, 0.3);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-outline {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
        }

        /* Hero Section */
        .hero {
            background: url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center/cover;
            height: 85vh;
            position: relative;
            display: flex;
            align-items: center;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255, 255, 255, 0.85); /* Light overlay for clean look */
            background: linear-gradient(90deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.7) 100%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 600px;
        }

        .hero-tag {
            background: rgba(26, 118, 209, 0.1);
            color: var(--primary);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: inline-block;
        }

        .hero h1 {
            font-size: 3.5rem;
            line-height: 1.2;
            margin-bottom: 20px;
            color: #2c2d3f;
        }

        .hero p {
            font-size: 1.1rem;
            color: var(--grey);
            margin-bottom: 30px;
        }

        /* Quick Info Cards (Floating) */
        .quick-cards {
            margin-top: -80px;
            position: relative;
            z-index: 10;
            padding-bottom: 60px;
        }

        .cards-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 0;
            box-shadow: var(--shadow);
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .q-card {
            padding: 40px 30px;
            color: white;
            transition: 0.3s;
        }

        .q-card h3 { color: white; margin-bottom: 15px; font-size: 1.4rem; }
        .q-card p { opacity: 0.9; margin-bottom: 20px; font-size: 0.95rem; }

        .bg-blue { background: var(--primary); }
        .bg-dark-blue { background: var(--primary-dark); }
        .bg-teal { background: var(--accent); }

        .q-card:hover { transform: translateY(-5px); z-index: 2; }

        /* Section Commons */
        .section-padding { padding: 80px 0; }
        .section-header { text-align: center; margin-bottom: 60px; }
        .section-header h2 { font-size: 2.5rem; margin-bottom: 15px; position: relative; display: inline-block; }
        .section-header h2::after {
            content: '';
            position: absolute;
            width: 60px;
            height: 3px;
            background: var(--primary);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }
        .section-header p { color: var(--grey); max-width: 600px; margin: 0 auto; }

        /* About Section Styles */
        .about-wrapper {
            display: flex;
            align-items: center;
            gap: 50px;
        }

        .about-img {
            flex: 1;
            position: relative;
        }

        .about-img img {
            width: 100%;
            border-radius: 10px;
            box-shadow: var(--shadow);
        }

        .about-img::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border: 10px solid var(--primary);
            top: 20px;
            left: -20px;
            z-index: -1;
            border-radius: 10px;
        }

        .about-text {
            flex: 1;
        }

        .about-list { margin-top: 20px; }
        .about-list li {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }
        .about-list i { color: var(--accent); }

        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .service-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            border: 1px solid #eee;
            transition: 0.3s;
            text-align: center;
        }

        .service-box:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow);
            transform: translateY(-5px);
        }

        .service-icon {
            width: 70px;
            height: 70px;
            background: rgba(26, 118, 209, 0.1);
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
            transition: 0.3s;
        }

        .service-box:hover .service-icon {
            background: var(--primary);
            color: white;
        }

        /* Stats Parallax */
        .stats-section {
            background: linear-gradient(rgba(26, 118, 209, 0.9), rgba(26, 118, 209, 0.9)), url('https://images.unsplash.com/photo-1504813184591-01572f98c85f?ixlib=rb-4.0.3') fixed center center;
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .stat-item h3 { color: white; font-size: 3rem; margin-bottom: 5px; }
        .stat-item p { font-size: 1.1rem; opacity: 0.9; }

        /* Facilities */
        .facilities { background: var(--light); }
        .facility-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .facility-card:hover { transform: translateY(-5px); }
        .f-icon { font-size: 2.5rem; color: var(--accent); margin-bottom: 15px; }
        .f-content { padding: 30px; }
        .badge {
            background: #fff3cd;
            color: #856404;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* Contact Section */
        .contact-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            border-top: 5px solid var(--primary);
        }

        .form-group { margin-bottom: 20px; }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e1e1e1;
            border-radius: 5px;
            font-family: 'Open Sans', sans-serif;
            transition: 0.3s;
            font-size: 0.95rem;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 10px rgba(26, 118, 209, 0.1);
        }

        textarea.form-control { resize: none; height: 120px; }

        .map-container {
            width: 100%;
            height: 100%;
            min-height: 400px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        /* Footer */
        footer {
            background: #1f2235;
            color: #dbe1e6;
            padding-top: 80px;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            padding-bottom: 40px;
        }

        .footer h3 { color: white; margin-bottom: 25px; font-size: 1.2rem; }
        .footer ul li { margin-bottom: 12px; }
        .footer ul li a { color: #dbe1e6; font-size: 0.95rem; }
        .footer ul li a:hover { color: var(--primary); padding-left: 5px; }
        
        .contact-row { display: flex; gap: 15px; margin-bottom: 15px; }
        .contact-row i { color: var(--primary); margin-top: 5px; }

        .copyright {
            background: #191b2a;
            padding: 20px 0;
            text-align: center;
            font-size: 0.9rem;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        /* Animations */
        .fade-in { opacity: 0; transform: translateY(20px); transition: 0.6s ease-out; }
        .fade-in.visible { opacity: 1; transform: translateY(0); }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .top-bar { display: none; }
            .navbar { flex-direction: column; gap: 15px; padding: 15px; }
            .nav-links { flex-wrap: wrap; justify-content: center; gap: 15px; }
            .cards-wrapper { grid-template-columns: 1fr; }
            .hero { height: auto; padding: 100px 0; text-align: center; }
            .hero-content { margin: 0 auto; }
            
            /* New Sections Responsive */
            .about-wrapper, .contact-wrapper {
                flex-direction: column;
                grid-template-columns: 1fr;
            }
            .about-img { margin-bottom: 40px; padding-left: 20px; }
            .about-img::before { display: none; } /* Remove border effect on mobile for cleaner look */
            .contact-row-inputs { flex-direction: column; }
            .contact-row-inputs .form-group { width: 100% !important; }
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div class="container top-bar-content">
            <div class="top-info">
                <span><i class="fas fa-envelope"></i> info@caremedical.com</span>
                <span><i class="fas fa-map-marker-alt"></i> Karachi, Sindh, Pakistan</span>
            </div>
            <div class="top-info">
                <span><i class="fas fa-clock"></i> Emergency 24/7</span>
            </div>
        </div>
    </div>

    <header class="header" id="header">
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">
                    <i class="fas fa-heartbeat" style="color: var(--primary);"></i>
                    CARE<span>Medical</span>
                </a>
                <ul class="nav-links">
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Departments</a></li>
                    <li><a href="#facilities">Facilities</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <div class="auth-buttons">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="pages/common/dashboard.php" class="btn btn-outline">
                            <i class="fas fa-user-circle"></i> Dashboard
                        </a>
                    <?php else: ?>
                        <a href="pages/common/login.php" class="btn btn-outline">Login</a>
                        <a href="pages/common/patient_register.php" class="btn btn-primary">Book Appointment</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <div class="hero-content fade-in">
                <span class="hero-tag">Welcome to CARE Medical</span>
                <h1>We Care About Your <br><span style="color: var(--primary);">Health & Life</span></h1>
                <p>Experience world-class healthcare with state-of-the-art technology and expert doctors. Your health is our top priority.</p>
                <div style="display: flex; gap: 15px; flex-wrap: wrap; justify-content: center; md:justify-content: start;">
                    <a href="pages/common/patient_register.php" class="btn btn-primary">
                        Make an Appointment <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#services" class="btn btn-outline">View Departments</a>
                </div>
            </div>
        </div>
    </section>

    <section class="quick-cards">
        <div class="container">
            <div class="cards-wrapper fade-in">
                <div class="q-card bg-blue">
                    <h3>Top Doctors</h3>
                    <p>Qualified doctors available for emergency and regular checkups. Choose your specialist.</p>
                    <a href="#" style="color: white; font-weight: 600;">Find a Doctor <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="q-card bg-dark-blue">
                    <h3>24/7 Service</h3>
                    <p>Our clinic is open 24/7 for emergency cases. We are always here to help you.</p>
                    <a href="#" style="color: white; font-weight: 600;">Contact Us <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="q-card bg-teal">
                    <h3>Opening Hours</h3>
                    <p>Mon - Fri: 8:00am - 9:00pm<br>Sat - Sun: 9:00am - 5:00pm<br>Emergency: 24 Hours</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding" id="about">
        <div class="container">
            <div class="about-wrapper">
                <div class="about-img fade-in">
                    <img src="https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="About Care Medical">
                </div>
                <div class="about-text fade-in">
                    <span class="hero-tag">About CARE Medical</span>
                    <h2>Best Medical Care For <br>Your Family</h2>
                    <p>We provide the best medical services in the city with our highly qualified doctors and medical staff. We are committed to providing affordable and quality healthcare to all.</p>
                    
                    <ul class="about-list">
                        <li><i class="fas fa-check-circle"></i> Emergency Support 24/7</li>
                        <li><i class="fas fa-check-circle"></i> Highly Qualified Doctors Team</li>
                        <li><i class="fas fa-check-circle"></i> Modern Technology & Equipment</li>
                        <li><i class="fas fa-check-circle"></i> Friendly & Professional Staff</li>
                    </ul>

                    <br>
                    <a href="#services" class="btn btn-primary">Explore Services</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding" id="services" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="section-header fade-in">
                <h2>Clinical Departments</h2>
                <p>We provide specialized medical care through our various departments equipped with modern technology.</p>
            </div>
            <div class="services-grid">
                <div class="service-box fade-in">
                    <div class="service-icon"><i class="fas fa-heartbeat"></i></div>
                    <h3>Cardiology</h3>
                    <p>Comprehensive heart care including diagnostics, interventional procedures, and surgery.</p>
                </div>
                <div class="service-box fade-in">
                    <div class="service-icon"><i class="fas fa-brain"></i></div>
                    <h3>Neurology</h3>
                    <p>Expert care for disorders of the nervous system, brain, spinal cord, and nerves.</p>
                </div>
                <div class="service-box fade-in">
                    <div class="service-icon"><i class="fas fa-user-md"></i></div>
                    <h3>General Surgery</h3>
                    <p>Advanced surgical procedures with minimally invasive techniques for faster recovery.</p>
                </div>
                <div class="service-box fade-in">
                    <div class="service-icon"><i class="fas fa-tooth"></i></div>
                    <h3>Dental Care</h3>
                    <p>Complete dental services from routine checkups to cosmetic surgery.</p>
                </div>
                <div class="service-box fade-in">
                    <div class="service-icon"><i class="fas fa-baby"></i></div>
                    <h3>Pediatrics</h3>
                    <p>Specialized healthcare for infants, children, and adolescents in a friendly environment.</p>
                </div>
                <div class="service-box fade-in">
                    <div class="service-icon"><i class="fas fa-eye"></i></div>
                    <h3>Ophthalmology</h3>
                    <p>Advanced eye care services including vision correction and cataract surgeries.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="services-grid" style="grid-template-columns: repeat(4, 1fr);">
                <div class="stat-item">
                    <h3>120+</h3>
                    <p>Expert Doctors</p>
                </div>
                <div class="stat-item">
                    <h3>15k+</h3>
                    <p>Happy Patients</p>
                </div>
                <div class="stat-item">
                    <h3>45+</h3>
                    <p>Medical Rooms</p>
                </div>
                <div class="stat-item">
                    <h3>20+</h3>
                    <p>Years Experience</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding facilities" id="facilities">
        <div class="container">
            <div class="section-header fade-in">
                <h2>Advanced Facilities</h2>
                <p>We are constantly upgrading to provide you with the latest in healthcare technology.</p>
            </div>
            <div class="services-grid">
                <div class="facility-card fade-in">
                    <div class="f-content" style="text-align: center;">
                        <div class="f-icon">📱</div>
                        <h3>Tele-Medicine App</h3>
                        <p style="margin-bottom: 15px; color: #666;">Consult doctors from home via our upcoming mobile app.</p>
                        <span class="badge">Coming Soon</span>
                    </div>
                </div>
                <div class="facility-card fade-in">
                    <div class="f-content" style="text-align: center;">
                        <div class="f-icon">🔬</div>
                        <h3>Digital Lab Reports</h3>
                        <p style="margin-bottom: 15px; color: #666;">View and download your test results online instantly.</p>
                        <span class="badge">Beta Testing</span>
                    </div>
                </div>
                <div class="facility-card fade-in">
                    <div class="f-content" style="text-align: center;">
                        <div class="f-icon">🚑</div>
                        <h3>Smart Ambulance</h3>
                        <p style="margin-bottom: 15px; color: #666;">GPS-enabled ambulances for faster emergency response.</p>
                        <span class="badge">Planning</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding" id="contact" style="background-color: white;">
        <div class="container">
            <div class="section-header fade-in">
                <h2>Get in Touch</h2>
                <p>Have questions or need to book an appointment? Fill out the form below or visit us.</p>
            </div>

            <div class="contact-wrapper">
                <div class="contact-form fade-in">
                    <form action="#" method="POST">
                        <div class="contact-row-inputs" style="display: flex; gap: 15px;">
                            <div class="form-group" style="width: 50%;">
                                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="form-group" style="width: 50%;">
                                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="text" name="phone" class="form-control" placeholder="Phone Number">
                        </div>
                        <div class="form-group">
                            <select name="department" class="form-control">
                                <option value="">Select Department</option>
                                <option value="Cardiology">Cardiology</option>
                                <option value="Neurology">Neurology</option>
                                <option value="Dental">Dental Care</option>
                                <option value="General">General Surgery</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <textarea name="message" class="form-control" placeholder="Your Message or Problem"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                    </form>
                </div>

                <div class="map-container fade-in">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d924234.6302710465!2d66.5949955174106!3d25.193389469956624!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e06651d4bbf%3A0x9cf92f4455504035!2sKarachi%2C%20Karachi%20City%2C%20Sindh%2C%20Pakistan!5e0!3m2!1sen!2s!4v1700000000000!5m2!1sen!2s" 
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-widget">
                    <div class="logo" style="margin-bottom: 20px;">
                        <i class="fas fa-heartbeat" style="color: var(--primary);"></i>
                        <span style="color: white;">CARE Medical</span>
                    </div>
                    <p style="color: #a0a6b5; margin-bottom: 20px;">Leading the way in medical excellence. We provide comprehensive healthcare services with a focus on patient safety and comfort.</p>
                    <div style="display: flex; gap: 10px;">
                        <a href="#" style="color: white; background: rgba(255,255,255,0.1); width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="color: white; background: rgba(255,255,255,0.1); width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="color: white; background: rgba(255,255,255,0.1); width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%;"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="footer-widget">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#about"><i class="fas fa-angle-right"></i> About Us</a></li>
                        <li><a href="#"><i class="fas fa-angle-right"></i> Our Doctors</a></li>
                        <li><a href="#services"><i class="fas fa-angle-right"></i> Services</a></li>
                        <li><a href="pages/common/patient_register.php"><i class="fas fa-angle-right"></i> Appointment</a></li>
                        <li><a href="#contact"><i class="fas fa-angle-right"></i> Contact</a></li>
                    </ul>
                </div>

                <div class="footer-widget">
                    <h3>Contact Info</h3>
                    <div class="contact-row">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Healthcare Avenue, Karachi, Pakistan</span>
                    </div>
                    <div class="contact-row">
                        <i class="fas fa-phone-alt"></i>
                        <span>+92 300 1234567</span>
                    </div>
                    <div class="contact-row">
                        <i class="fas fa-envelope"></i>
                        <span>info@caremedical.com</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright">
            <div class="container">
                <p>&copy; 2024 CARE Medical Center. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 50) {
                header.style.boxShadow = "0 5px 20px rgba(0,0,0,0.1)";
                header.style.padding = "0.5rem 0";
            } else {
                header.style.boxShadow = "0 2px 20px rgba(0,0,0,0.05)";
                header.style.padding = "1rem 0";
            }
        });

        // Intersection Observer for Animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
    </script>
</body>
</html>