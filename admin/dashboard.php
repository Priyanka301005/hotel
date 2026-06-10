<?php
require('inc/essentials.php');
require('inc/db_config.php');
adminLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Dashboard</title>
    <?php require('inc/link.php'); ?>
</head>
<body class="bg-light">

<?php 
require('inc/header.php');

$is_shutdown = mysqli_fetch_assoc(mysqli_query($con,"SELECT shutdown FROM settings"));

$current_booking_q = mysqli_query($con,"
    SELECT
        COUNT(CASE WHEN status = 'confirmed' THEN 1 END) AS new_bookings,
        COUNT(CASE WHEN status = 'cancelled' AND refund = 0 THEN 1 END) AS refund_bookings
    FROM booking
") or die(mysqli_error($con));

$current_booking = mysqli_fetch_assoc($current_booking_q);

$unread_queries = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(sr_no) AS count FROM user_queries WHERE seen = 0"));
$unread_reviews = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(id) AS count FROM rating_review WHERE seen = 0"));

$current_user_q = mysqli_query($con,"
    SELECT
        COUNT(id) as total,
        SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS active,
        SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) AS inactive
    FROM users
") or die(mysqli_error($con));

$current_user = mysqli_fetch_assoc($current_user_q);
?>

<div class="container-fluid">
  <div class="row">
    <div class="col-lg-10 ms-auto overflow-hidden" id="main-content">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <h3>DASHBOARD</h3>
        <?php if($is_shutdown['shutdown']) { ?>
          <h6 class='badge bg-danger py-2 px-3 rounded'>Shutdown Mode is Active !</h6>
        <?php } ?>
      </div>

      <div class="row mb-4">
        <div class="col-md-3 mb-4">
          <a href="new_bookings.php" class="text-decoration-none">
            <div class="card text-center p-3 text-success">
              <h6>New Bookings</h6>
              <h1 class="mt-2 mb-0"><?php echo $current_booking['new_bookings']; ?></h1>
            </div>
          </a>
        </div>

        <div class="col-md-3 mb-4">
          <a href="refund_bookings.php" class="text-decoration-none">
            <div class="card text-center p-3 text-warning">
              <h6>Refund Bookings</h6>
              <h1 class="mt-2 mb-0"><?php echo $current_booking['refund_bookings']; ?></h1>
            </div>
          </a>
        </div>

        <div class="col-md-3 mb-4">
          <a href="user_queries.php" class="text-decoration-none">
            <div class="card text-center p-3 text-info">
              <h6>User Queries</h6>
              <h1 class="mt-2 mb-0"><?php echo $unread_queries['count']; ?></h1>
            </div>
          </a>
        </div>

        <div class="col-md-3 mb-4">
          <a href="rate_review.php" class="text-decoration-none">
            <div class="card text-center p-3 text-info">
              <h6>Rating & Review</h6>
              <h1 class="mt-2 mb-0"><?php echo $unread_reviews['count']; ?></h1>
            </div>
          </a>
        </div>
      </div>

      <!-- Booking Analytics -->
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h5>Booking Analytics</h5>
        <select class="form-select shadow-none bg-light w-auto" onchange="booking_analytics(this.value)">
          <option value="1">Past 30 days</option>
          <option value="2">Past 90 days</option>
          <option value="3">Past 1 Year</option>
          <option value="4">All time</option>
        </select>
      </div>

      <div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-center p-3 text-primary">
            <h6>Total Bookings</h6>
            <h1 class="mt-2 mb-0" id="total_booking">0</h1>
            <h4 class="mt-2 mb-0" id="total_pri">₹0</h4>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center p-3 text-success">
            <h6>Active Booking</h6>
            <h1 class="mt-2 mb-0" id="active_bookings">0</h1>
            <h4 class="mt-2 mb-0" id="active_price">₹0</h4>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center p-3 text-danger">
            <h6>Cancelled Bookings</h6>
            <h1 class="mt-2 mb-0" id="cancelled_bookings">0</h1>
            <h4 class="mt-2 mb-0" id="cancelled_price">₹0</h4>
        </div>
    </div>
</div>

      <!-- User Analytics -->
     <div class="d-flex align-items-center justify-content-between mb-3">
        <h5>User, Queries, Review Analytics</h5>
         <select class="form-select shadow-none bg-light w-auto" onchange="user_analytics(this.value)">
          <option value="1">Past 30 days</option>
          <option value="2">Past 90 days</option>
          <option value="3">Past 1 Year</option>
          <option value="4">All time</option>
        </select>
     </div>

   <div class="row mb-4">
       <div class="col-md-3 mb-3">
          <div class="card text-center p-3 text-success">
              <h6>New Registration</h6>
              <h1 class="mt-2 mb-0" id="total_new_reg">0</h1>
          </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center p-3 text-primary">
               <h6>Queries</h6>
               <h1 class="mt-2 mb-0" id="total_queries">0</h1>
            </div>
       </div>
       <div class="col-md-3 mb-3">
          <div class="card text-center p-3 text-primary">
              <h6>Reviews</h6>
              <h1 class="mt-2 mb-0" id="total_reviews">0</h1>
        </div>
    </div>
</div>

      <!-- Users -->
      <h5>Users</h5>
    <div class="row mb-4">
       <div class="col-md-3 mb-3">
           <div class="card text-center p-3 text-info">
             <h6>Total</h6>
             <h1 class="mt-2 mb-0"><?php echo $current_user['total']; ?></h1>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center p-3 text-success">
               <h6>Active</h6>
               <h1 class="mt-2 mb-0"><?php echo $current_user['active']; ?></h1>
            </div>
         </div>
         <div class="col-md-3 mb-3">
            <div class="card text-center p-3 text-warning">
              <h6>Inactive</h6>
              <h1 class="mt-2 mb-0"><?php echo $current_user['inactive']; ?></h1>
         </div>
     </div>
    </div>


    </div>
  </div>
</div>

<?php require('inc/script.php'); ?>
<script src="scripts/dashboard.js"></script>

</body>
</html>