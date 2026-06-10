<?php
session_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');

// Check if user is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    echo "0";
    exit;
}

if (isset($_POST['cancel_booking'])) {
    $frm_data = filteration($_POST);
   

    // Update booking status to cancelled
    $query = "UPDATE booking 
              SET status=?, refund=? 
              WHERE id=?";
    $values = ['cancelled', 0, $frm_data['id']];
    $result = update($query, $values, 'sii');

     echo $result;
}
?>