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
    <title>Admin Panel - Bookings Record</title>
    <?php require('inc/link.php'); ?>
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10 ms-auto overflow-hidden" id="main-content">
            <h3 class="mb-4">BOOKING RECORDS</h3>
            
            <!-- message box -->
            <div id="msgBox"></div>
            
            <div class="card border-0 shadow mb-4">
                <div class="card-body">
                    <!-- search box -->
                    <div class="text-end mb-4">
                        <input type="text"  
                               id="search_input" 
                               oninput="search_user(this.value)" 
                               class="form-control shadow-none w-25 ms-auto" 
                               placeholder="Type to search..." 
                               style="border:1px solid #ccc;">
                    </div>
                    
                    <!-- bookings table -->
                    <div class="table-responsive">
                        <table class="table table-hover border" style="min-width: 1200px;">
                            <thead>
                                <tr class="bg-dark text-light">
                                    <th>#</th>
                                    <th>User Details</th>
                                    <th>Room Details</th>
                                    <th>Booking Details</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="table-data"></tbody>
                        </table>
                    </div>

                    <!-- pagination -->
                    <nav>
                        <ul class="pagination mt-3" id="table-pagination"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="scripts/bookings_record.js"></script>
</body>
</html>