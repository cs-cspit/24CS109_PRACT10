<?php
session_start();

$timeout_duration = 60; 

if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: index.html?timeout=1");
    exit();
}

$_SESSION['last_activity'] = time(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="dashboard">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h1>
    <p>You are now logged in to your protected dashboard.</p>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>
</body>
</html>
