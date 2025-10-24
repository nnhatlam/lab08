<?php
session_start();
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
if ($username === 'lamlam' && $password === 'user123') {
    $_SESSION['username'] = $username;
    header('Location: welcome.php');
} else {
    echo "Invalid credentials. Please <a href='login.html'>try again.</a>";
}
