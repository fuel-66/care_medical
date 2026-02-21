<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../../config.php';

// Redirect based on role
if ($_SESSION['role'] == 'admin') {
    header("Location: ../admin/admin_dashboard.php");
    exit;
} elseif ($_SESSION['role'] == 'doctor') {
    header("Location: ../doctor/doctor_dashboard.php");
    exit;
} elseif ($_SESSION['role'] == 'patient') {
    header("Location: ../patient/patient_dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - CARE Medical</title>
</head>
<body>
    <p>Redirecting to your dashboard...</p>
</body>
</html>