<?php
session_start();
// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../pages/common/login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';

$database = new Database();
$conn = $database->getConnection();

// Handle Medical News Form
if ($_POST && isset($_POST['add_news'])) {
    $title = sanitizeInput($_POST['title']);
    $content = sanitizeInput($_POST['content']);
    $created_by = $_SESSION['user_id'];
    
    $query = "INSERT INTO medical_news (title, content, created_by) VALUES (:title, :content, :created_by)";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":title", $title);
    $stmt->bindParam(":content", $content);
    $stmt->bindParam(":created_by", $created_by);
    
    if ($stmt->execute()) {
        $message = "Medical news added successfully!";
    } else {
        $error = "Failed to add medical news!";
    }
}

// Handle Diseases Form
if ($_POST && isset($_POST['add_disease'])) {
    $name = sanitizeInput($_POST['name']);
    $symptoms = sanitizeInput($_POST['symptoms']);
    $prevention = sanitizeInput($_POST['prevention']);
    $cure = sanitizeInput($_POST['cure']);
    
    $query = "INSERT INTO diseases (name, symptoms, prevention, cure) VALUES (:name, :symptoms, :prevention, :cure)";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":symptoms", $symptoms);
    $stmt->bindParam(":prevention", $prevention);
    $stmt->bindParam(":cure", $cure);
    
    if ($stmt->execute()) {
        $message2 = "Disease information added successfully!";
    } else {
        $error2 = "Failed to add disease information!";
    }
}

// Get existing data
$news_query = "SELECT * FROM medical_news ORDER BY created_at DESC LIMIT 5";
$news_stmt = $conn->prepare($news_query);
$news_stmt->execute();
$recent_news = $news_stmt->fetchAll(PDO::FETCH_ASSOC);

$diseases_query = "SELECT * FROM diseases ORDER BY name";
$diseases_stmt = $conn->prepare($diseases_query);
$diseases_stmt->execute();
$diseases = $diseases_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Content - CARE Admin</title>
    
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
            --danger: #ef4444;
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

        /* --- Main Content --- */
        .main-content { margin-left: 260px; flex: 1; padding: 30px; }

        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-family: 'Poppins', sans-serif; font-size: 1.8rem; color: var(--text-dark); }

        /* --- Content Sections --- */
        .content-section { margin-bottom: 40px; }
        .section-title { font-size: 1.4rem; font-weight: 600; color: var(--text-dark); margin-bottom: 20px; border-left: 5px solid var(--primary); padding-left: 15px; }

        /* --- Cards --- */
        .card { background: var(--white); border-radius: 12px; box-shadow: var(--shadow); padding: 25px; margin-bottom: 30px; }
        .card-header { border-bottom: 1px solid var(--border); padding-bottom: 15px; margin-bottom: 20px; }
        .card-header h3 { font-size: 1.2rem; color: var(--text-dark); font-weight: 600; }

        /* --- Form Styles --- */
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; font-size: 0.9rem; color: var(--text-dark); margin-bottom: 8px; font-weight: 600; }
        
        .form-control {
            width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;
            font-family: 'Open Sans', sans-serif; font-size: 0.95rem; outline: none; transition: 0.3s;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26, 118, 209, 0.1); }
        textarea.form-control { resize: vertical; min-height: 100px; }

        .btn { padding: 12px 25px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #1565c0; }

        /* --- Table Styles --- */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: var(--text-dark); font-weight: 600; text-align: left; padding: 15px; border-bottom: 2px solid var(--border); font-size: 0.9rem; }
        td { padding: 15px; border-bottom: 1px solid var(--border); color: var(--text-light); font-size: 0.95rem; vertical-align: top; }
        tr:hover { background-color: #f8fafc; }

        /* Alerts */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        @media (max-width: 900px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-header span, .nav-links a span { display: none; }
            .nav-links a { justify-content: center; }
            .main-content { margin-left: 70px; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-heartbeat" style="color: var(--primary); font-size: 1.5rem;"></i>
            <span>CARE Admin</span>
        </div>
        <nav class="nav-links">
            <a href="admin_dashboard.php">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            <a href="manage_doctors.php">
                <i class="fas fa-user-md"></i> <span>Doctors</span>
            </a>
            <a href="manage_patients.php">
                <i class="fas fa-user-injured"></i> <span>Patients</span>
            </a>
            <a href="manage_cities.php">
                <i class="fas fa-map-marker-alt"></i> <span>Cities</span>
            </a>
            <a href="manage_users.php">
                <i class="fas fa-users-cog"></i> <span>Users</span>
            </a>
            <a href="website_content.php" class="active">
                <i class="fas fa-globe"></i> <span>Website</span>
            </a>
            <a href="../common/logout.php">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </nav>
    </aside>

    <div class="main-content">
        <div class="page-header">
            <h1>Website Content Manager</h1>
        </div>

        <div class="content-section">
            <h2 class="section-title">Medical News Updates</h2>
            
            <?php if(isset($message)): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-plus-circle"></i> Publish New Article</h3>
                </div>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">News Headline *</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. New Vaccination Drive Starts Today">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Article Content *</label>
                        <textarea name="content" class="form-control" required placeholder="Write the full news content here..."></textarea>
                    </div>
                    <button type="submit" name="add_news" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Publish News
                    </button>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-newspaper"></i> Recent Articles</h3>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th width="20%">Title</th>
                                <th width="60%">Excerpt</th>
                                <th width="20%">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($recent_news)): ?>
                                <tr><td colspan="3" style="text-align: center;">No news published yet.</td></tr>
                            <?php else: ?>
                                <?php foreach($recent_news as $news): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($news['title']); ?></strong></td>
                                    <td><?php echo htmlspecialchars(substr($news['content'], 0, 100)) . '...'; ?></td>
                                    <td><?php echo date('d M, Y', strtotime($news['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="content-section">
            <h2 class="section-title">Disease Information Database</h2>
            
            <?php if(isset($message2)): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message2; ?></div>
            <?php endif; ?>
            
            <?php if(isset($error2)): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error2; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-book-medical"></i> Add Disease Info</h3>
                </div>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Disease Name *</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Dengue Fever">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Symptoms *</label>
                        <textarea name="symptoms" class="form-control" required placeholder="High fever, joint pain..."></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prevention *</label>
                        <textarea name="prevention" class="form-control" required placeholder="Use mosquito repellent..."></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Treatment/Cure *</label>
                        <textarea name="cure" class="form-control" required placeholder="Hydration, Paracetamol..."></textarea>
                    </div>
                    <button type="submit" name="add_disease" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Information
                    </button>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-database"></i> Disease Registry</h3>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th width="15%">Name</th>
                                <th width="25%">Symptoms</th>
                                <th width="25%">Prevention</th>
                                <th width="25%">Treatment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($diseases)): ?>
                                <tr><td colspan="4" style="text-align: center;">No disease info added yet.</td></tr>
                            <?php else: ?>
                                <?php foreach($diseases as $disease): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($disease['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars(substr($disease['symptoms'], 0, 50)) . '...'; ?></td>
                                    <td><?php echo htmlspecialchars(substr($disease['prevention'], 0, 50)) . '...'; ?></td>
                                    <td><?php echo htmlspecialchars(substr($disease['cure'], 0, 50)) . '...'; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</body>
</html>