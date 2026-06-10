<?php
ob_start();
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// ---- Booking Analytics ----
if (isset($_POST['booking_analytics'])) {
    $frm_data = filteration($_POST);

    $condition = "";
    if ($frm_data['period'] == 1) {
        $condition = "WHERE created_at BETWEEN NOW() - INTERVAL 30 DAY AND NOW()";
    } else if ($frm_data['period'] == 2) {
        $condition = "WHERE created_at BETWEEN NOW() - INTERVAL 90 DAY AND NOW()";   
    } else if ($frm_data['period'] == 3) {
        $condition = "WHERE created_at BETWEEN NOW() - INTERVAL 1 YEAR AND NOW()";   
    } else if ($frm_data['period'] == 4) {
        $condition = ""; // All time
    }

    $result = mysqli_query($con, "
        SELECT
            COUNT(CASE WHEN status!='confirmed' THEN 1 END) AS total_booking,
            IFNULL(SUM(CASE WHEN status!='confirmed' THEN total_price END),0) AS total_pri,

            COUNT(CASE WHEN status='completed' THEN 1 END) AS active_bookings,
            IFNULL(SUM(CASE WHEN status='completed' THEN total_price END),0) AS active_price,

            COUNT(CASE WHEN status='cancelled' AND refund=1 THEN 1 END) AS cancelled_bookings,
            IFNULL(SUM(CASE WHEN status='cancelled' AND refund=1 THEN total_price END),0) AS cancelled_price
        FROM booking $condition
    ") or die(mysqli_error($con));

    $data = mysqli_fetch_assoc($result);
    echo json_encode($data);
    exit();
}

// ---- User, Queries, Reviews Analytics ----
if (isset($_POST['user_analytics'])) {

    $period = isset($_POST['period']) ? (int)$_POST['period'] : 1;

    // ---------------- Users ----------------
    $user_date_column = 'created_at';
    $test = mysqli_query($con, "SHOW COLUMNS FROM users LIKE 'created_at'");
    if(mysqli_num_rows($test) == 0){
        $user_date_column = 'id'; // fallback primary key
    }
    $user_condition = "";
    if($user_date_column != 'id'){
        if($period == 1) $user_condition = "WHERE $user_date_column BETWEEN NOW() - INTERVAL 30 DAY AND NOW()";
        else if($period == 2) $user_condition = "WHERE $user_date_column BETWEEN NOW() - INTERVAL 90 DAY AND NOW()";
        else if($period == 3) $user_condition = "WHERE $user_date_column BETWEEN NOW() - INTERVAL 1 YEAR AND NOW()";
    }
    $res_users = mysqli_query($con, "SELECT COUNT(id) AS count FROM users $user_condition") or die(mysqli_error($con));
    $total_new_reg = mysqli_fetch_assoc($res_users);

    // ---------------- User Queries ----------------
    $query_date_column = 'date';
    $test = mysqli_query($con, "SHOW COLUMNS FROM user_queries LIKE 'date'");
    if(mysqli_num_rows($test) == 0){
        $query_date_column = 'sr_no'; // fallback primary key
    }
    $query_condition = "";
    if($query_date_column != 'sr_no'){
        if($period == 1) $query_condition = "WHERE $query_date_column BETWEEN NOW() - INTERVAL 30 DAY AND NOW()";
        else if($period == 2) $query_condition = "WHERE $query_date_column BETWEEN NOW() - INTERVAL 90 DAY AND NOW()";
        else if($period == 3) $query_condition = "WHERE $query_date_column BETWEEN NOW() - INTERVAL 1 YEAR AND NOW()";
    }
    $res_queries = mysqli_query($con, "SELECT COUNT(sr_no) AS count FROM user_queries $query_condition") or die(mysqli_error($con));
    $total_queries = mysqli_fetch_assoc($res_queries);

    // ---------------- Reviews ----------------
    $review_date_column = 'created_at';
    $test = mysqli_query($con, "SHOW COLUMNS FROM rating_review LIKE 'created_at'");
    if(mysqli_num_rows($test) == 0){
        $review_date_column = 'id'; // fallback primary key
    }
    $review_condition = "";
    if($review_date_column != 'id'){
        if($period == 1) $review_condition = "WHERE $review_date_column BETWEEN NOW() - INTERVAL 30 DAY AND NOW()";
        else if($period == 2) $review_condition = "WHERE $review_date_column BETWEEN NOW() - INTERVAL 90 DAY AND NOW()";
        else if($period == 3) $review_condition = "WHERE $review_date_column BETWEEN NOW() - INTERVAL 1 YEAR AND NOW()";
    }
    $res_reviews = mysqli_query($con, "SELECT COUNT(id) AS count FROM rating_review $review_condition") or die(mysqli_error($con));
    $total_reviews = mysqli_fetch_assoc($res_reviews);

    // ---------------- Response ----------------
    $response = array(
        'total_new_reg' => isset($total_new_reg['count']) ? $total_new_reg['count'] : 0,
        'total_queries' => isset($total_queries['count']) ? $total_queries['count'] : 0,
        'total_reviews' => isset($total_reviews['count']) ? $total_reviews['count'] : 0
    );

    echo json_encode($response);
    exit();
}
?>