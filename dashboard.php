<?php
// dashboard.php - only reachable with an active session.
session_start();

// Session protection: no username in the session means not logged in.
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <section class="card">
            <h1>Dashboard</h1>
            <p class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
            <p class="subtitle">You are logged in. Your session keeps this page protected.</p>
            <a class="primary" href="logout.php">Logout</a>
        </section>
    </main>
</body>
</html>
