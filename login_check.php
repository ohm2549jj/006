<?php
session_start();
require_once __DIR__ . "/connect.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {

    if (password_verify($password, $row['password']) || $password === $row['password']) {

        $_SESSION['mem_id']   = $row['id'];
$_SESSION['username'] = $row['username'];
$_SESSION['fullname'] = $row['fullname'];
$_SESSION['email']    = $row['email'];
$_SESSION['position'] = $row['role'];

        if ($row['role'] === 'admin') {
    header("Location: /6/index.php");
        } else {
    header("Location: /6/profile.php");
        }
        exit();

    } else {
        echo "<script>alert('รหัสผ่านไม่ถูกต้อง');history.back();</script>";
        exit();
    }

} else {
    echo "<script>alert('ไม่พบผู้ใช้นี้');history.back();</script>";
    exit();
}
