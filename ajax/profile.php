<?php
require('../admin/inc/db_config.php');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

ini_set('display_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', '../php_error.log');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Update Info Form
if (isset($_POST['info_form'])) {
    $frm_data = array_map('trim', $_POST);

    // Validate fields
    if(!isset($frm_data['name'],$frm_data['phonenum'],$frm_data['dob'],$frm_data['pincode'],$frm_data['address'])){
        exit("missing_fields");
    }

    // Check if phone already exists for another user
    $stmt = $con->prepare("SELECT id FROM users WHERE phone = ? AND id != ? LIMIT 1");
    $stmt->bind_param("si", $frm_data['phonenum'], $_SESSION['uId']);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        exit("phone_already");
    }
    $stmt->close();

    // Update query
    $query = $con->prepare("UPDATE users 
        SET name=?, phone=?, dob=?, pincode=?, address=? 
        WHERE id=?"
    );
    $query->bind_param(
        "sssssi",
        $frm_data['name'],
        $frm_data['phonenum'],
        $frm_data['dob'],
        $frm_data['pincode'],
        $frm_data['address'],
        $_SESSION['uId']
    );

    if ($query->execute()) {
        if ($query->affected_rows > 0) {
            $_SESSION['uName'] = $frm_data['name'];
            echo 1; // success
        } else {
            echo 0; // no change
        }
    } else {
        error_log("Profile update failed: ".$con->error);
        echo 0;
    }
    $query->close();
}
?>