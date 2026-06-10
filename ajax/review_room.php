<?php
session_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    echo "Not logged in";
    exit;
}

if (isset($_POST['review_form'])) {

    $id      = isset($_POST['id']) ? (int)$_POST['id'] : 0; 
    $room_id = isset($_POST['room_id']) ? (int)$_POST['room_id'] : 0;
    $rating  = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $review  = isset($_POST['review']) ? trim($_POST['review']) : '';
    $user_id = $_SESSION['uId'];

    if ($id == 0 || $room_id == 0 || $rating == 0 || empty($review)) {
        echo "Missing required fields";
        exit;
    }

    // Start transaction
    mysqli_query($con, "START TRANSACTION");

    // 1️⃣ Update booking table (ignore user_id)
    $stmt = mysqli_prepare($con, "UPDATE booking SET rate_review = 1 WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $exec = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if (!$exec) {
        mysqli_query($con, "ROLLBACK");
        echo "Failed to update booking";
        exit;
    }

    // 2️⃣ Insert rating review
    $stmt = mysqli_prepare($con, "INSERT INTO rating_review (booking_id, room_id, user_id, rating, review) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiiis", $id, $room_id, $user_id, $rating, $review);
    $exec = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if (!$exec) {
        mysqli_query($con, "ROLLBACK");
        echo "Failed to insert review";
        exit;
    }

    // Commit transaction
    mysqli_query($con, "COMMIT");
    echo "1"; // success

} else {
    echo "Invalid request";
}
?>