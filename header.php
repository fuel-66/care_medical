<?php
// header.php
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CARE Medical</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-brand">
                <h2><a href="index.php">CARE Medical</a></h2>
            </div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="includes/diseases.php">Diseases Info</a>
                <a href="includes/medical_news.php">Medical News</a>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="pages/common/dashboard.php">Dashboard</a>
                    <a href="pages/common/logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a>
                <?php else: ?>
                    <a href="pages/common/login.php">Login</a>
                    <a href="pages/common/register.php">Register</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
    <main>