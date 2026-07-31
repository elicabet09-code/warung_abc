<?php
//includes/cek_session.php
session_start();

if(!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('location: login.php');
    exit;
}
?>

<?php
//dashboard.php
include 'includes/cek_session.php';
?>
<!DOCTYPE html>
<html>
    <head>
        <title>dashboard - warung ABC</title>
</head>
<body>
    <h1>selamat datang, <?php echo $_SESSION['nama_lengkap']; ?></h1>
    <p>anda login sebagai: <?php echo $SESSION['role']; ?></p>
    <a href="logout.php">logout</a>
</body>
</html>