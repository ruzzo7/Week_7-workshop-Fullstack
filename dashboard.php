<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? 'light';
$bg = $theme === 'dark' ? '#000' : '#fff';
$color = $theme === 'dark' ? '#fff' : '#000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?= $bg ?>;
            color: <?= $color ?>;
            font-family: Arial;
        }
    </style>
</head>
<body>

<h2>Welcome, <?= $_SESSION['name'] ?></h2>

<a href="preference.php">Change Theme</a> |
<a href="logout.php">Logout</a>

</body>
</html>
