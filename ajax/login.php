<?php
session_start();
require('../admin/inc/db_config.php');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

ini_set('display_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', '../php_error.log');

// 1. Check required input
if (!isset($_POST['email_mob'], $_POST['pass'])) {
    exit("missing_input");
}

$email_mob = trim($_POST['email_mob']);
$pass = trim($_POST['pass']);

if ($email_mob === '' || $pass === '') {
    exit("missing_input");
}

// 2. Find user by email or phone
$query = "SELECT * FROM users WHERE email = ? OR phone = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("ss", $email_mob, $email_mob);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    exit("not_registered");
}

// 3. Get user data
$u_fetch = $result->fetch_assoc();
$stored_hash = $u_fetch['password'];

// 4. Check if user is active
if ($u_fetch['status'] != 1) {
    exit("account_inactive");
}

// 5. Verify password
if (crypt($pass, $stored_hash) === $stored_hash) {
    $_SESSION['login'] = true;
    $_SESSION['uId'] = $u_fetch['id'];
    $_SESSION['uName'] = $u_fetch['name'];
    $_SESSION['uPic'] = $u_fetch['profile'];
    $_SESSION['uPhone'] = $u_fetch['phone'];
    
    echo "login_success";
} else {
    echo "incorrect_pass";
}
?>