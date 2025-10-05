<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = htmlspecialchars(trim($_POST['username']));
    $password = htmlspecialchars(trim($_POST['password']));

    if (!empty($username) && !empty($password)) {
        $_SESSION['username'] = $username;         
        $_SESSION['last_activity'] = time();       

        header("Location: dashboard.php");         
        exit();
    } else {
        echo "Please enter both username and password. <a href='index.html'>Try Again</a>";
    }
} else {
    echo "Form not submitted properly. <a href='index.html'>Go Back</a>";
}
?>
