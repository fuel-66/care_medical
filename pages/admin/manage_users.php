<?php
session_start();
// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../pages/common/login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions/admin_functions.php';

// DB Connection
$database = new Database();
$conn = $database->getConnection();

// --- DELETE LOGIC (UPDATED WITH FIX) ---
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    // 1. Prevent Self-Deletion
    if ($delete_id == $_SESSION['user_id']) {
        $error = "You cannot delete your own account!";
    } else {
        try {
            // Start Transaction (Safety Lock)
            $conn->beginTransaction();

            // 2. Check User Role
            $stmt = $conn->prepare("SELECT role FROM users WHERE id = :id");
            $stmt->bindParam(":id", $delete_id);
            $stmt->execute();
            $user_to_delete = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user_to_delete) {
                // 3. Delete from Child Tables first based on Role
                if ($user_to_delete['role'] == 'patient') {
                    // First delete associated appointments if necessary (Optional, depends on DB constraint)
                    // Then delete Patient profile
                    $stmt = $conn->prepare("DELETE FROM patients WHERE user_id = :id");
                    $stmt->bindParam(":id", $delete_id);
                    $stmt->execute();
                } 
                elseif ($user_to_delete['role'] == 'doctor') {
                    // Delete Doctor profile
                    $stmt = $conn->prepare("DELETE FROM doctors WHERE user_id = :id");
                    $stmt->bindParam(":id", $delete_id);
                    $stmt->execute();
                }

                // 4. Finally Delete from Users Table (Parent)
                $query = "DELETE FROM users WHERE id = :id";
                $stmt = $conn->prepare($query);
                $stmt->bindParam(":id", $delete_id);
                $stmt->execute();

                // Commit Changes
                $conn->commit();
                
                // Redirect to avoid resubmission
                header("Location: manage_users.php?msg=deleted");
                exit;
            } else {
                throw new Exception("User not found.");
            }

        } catch (Exception $e) {
            // Undo changes if something went wrong
            $conn->rollBack();
            $error = "Cannot delete user: This user has linked records (like appointments).";
        }
    }
}

// Success Message from Redirect
if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') {
    $message = "User and related data deleted successfully!";
}

// Fetch Users for List
$query = "SELECT * FROM users ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - CARE Admin</title>
    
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

        /* --- Cards --- */
        .card { background: var(--white); border-radius: 12px; box-shadow: var(--shadow); padding: 0; overflow: hidden; }
        .card-header { padding: 20px 25px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        .card-header h3 { font-size: 1.2rem; color: var(--text-dark); font-weight: 600; }

        /* --- Table Styles --- */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        
        th { 
            background: #f8fafc; 
            color: var(--text-dark); 
            font-weight: 600; 
            text-align: left; 
            padding: 18px 25px; 
            border-bottom: 2px solid var(--border); 
            font-size: 0.9rem;
        }
        
        td { 
            padding: 18px 25px; 
            border-bottom: 1px solid var(--border); 
            color: var(--text-light); 
            font-size: 0.95rem; 
            vertical-align: middle;
        }
        
        tr:hover { background-color: #f8fafc; }

        /* User Info with Avatar */
        .user-cell { display: flex; align-items: center; gap: 12px; }
        .user-avatar {
            width: 40px; height: 40px;
            background: #e2e8f0; color: var(--text-dark);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; text-transform: uppercase;
        }

        /* Role Badges */
        .role-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; }
        .role-admin { background: #fee2e2; color: #991b1b; }
        .role-doctor { background: #e0f2fe; color: #075985; }
        .role-patient { background: #dcfce7; color: #166534; }

        /* Action Buttons */
        .btn-icon { 
            width: 35px; height: 35px; border-radius: 8px; 
            display: inline-flex; align-items: center; justify-content: center;
            text-decoration: none; transition: 0.3s; border: none; cursor: pointer;
        }
        .btn-delete { background: #fee2e2; color: var(--danger); }
        .btn-delete:hover { background: var(--danger); color: white; }
        .btn-disabled { background: #f1f5f9; color: #94a3b8; cursor: not-allowed; }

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
            <a href="manage_users.php" class="active">
                <i class="fas fa-users-cog"></i> <span>Users</span>
            </a>
            <a href="website_content.php">
                <i class="fas fa-globe"></i> <span>Website</span>
            </a>
            <a href="../common/logout.php">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </nav>
    </aside>

    <div class="main-content">
        <div class="page-header">
            <h1>Manage System Users</h1>
        </div>

        <?php if(isset($message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-users"></i> All Users</h3>
                <span style="color: var(--text-light); font-size: 0.9rem;">Total: <?php echo count($users); ?></span>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined Date</th>
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($users)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 40px;">No users found in the system.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar">
                                            <?php echo substr($user['username'], 0, 1); ?>
                                        </div>
                                        <div>
                                            <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($user['username']); ?></strong><br>
                                            <small>ID: #<?php echo $user['id']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span class="role-badge role-<?php echo $user['role']; ?>">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo date('d M, Y', strtotime($user['created_at'])); ?>
                                </td>
                                <td style="text-align: center;">
                                    <?php if($user['id'] == $_SESSION['user_id']): ?>
                                        <button class="btn-icon btn-disabled" title="You cannot delete yourself">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    <?php else: ?>
                                        <a href="?delete_id=<?php echo $user['id']; ?>" 
                                           class="btn-icon btn-delete"
                                           onclick="return confirm('Are you sure? This will permanently delete the user and their profile data.')"
                                           title="Delete User">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>