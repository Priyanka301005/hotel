<?php
require('../admin/inc/db_config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_mob = isset($_POST['email_mob_forgot']) ? trim($_POST['email_mob_forgot']) : '';
    $new_pass = isset($_POST['new_pass']) ? trim($_POST['new_pass']) : '';
    $confirm_pass = isset($_POST['confirm_pass']) ? trim($_POST['confirm_pass']) : '';

    if ($email_mob == '' || $new_pass == '' || $confirm_pass == '') {
        echo "missing_input";
        exit;
    }

    if ($new_pass !== $confirm_pass) {
        echo "mismatch";
        exit;
    }

    $query = $con->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
    if (!$query) {
        echo "prepare_failed";
        error_log("SELECT Prepare failed: " . $con->error);
        exit;
    }

    $query->bind_param("ss", $email_mob, $email_mob);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows == 0) {
        echo "not_registered";
        exit;
    }

    $user = $result->fetch_assoc();
    $salt = '$2y$10$' . substr(md5(uniqid(mt_rand(), true)), 0, 22);
   $hashed_pass = crypt($new_pass, $salt);

    $update = $con->prepare("UPDATE users SET password = ? WHERE id = ?");
    if (!$update) {
        echo "update_prepare_failed";
        error_log("UPDATE Prepare failed: " . $con->error);
        exit;
    }

    $update->bind_param("si", $hashed_pass, $user['id']);
    $update->execute();

    echo "password_changed";
}