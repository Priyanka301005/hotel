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
    <title>Admin Panel - Users </title>
    <!-- Bootstrap CSS -->
     <?php require('inc/link.php');?>
    
</head>
<body class="bg-light">

     <?php require('inc/header.php');?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10 ms-auto overflow-hidden" id="main-content">
            <h3 class="mb-4">USERS</h3>

            <div class="card border-0 shadow mb-4">
                <div class="card-body">
                    <div class="text-end mb-4">
                       <input type="text" oninput="search_user(this.value)" class="form-control shadow-none w-25 ms-auto" placeholder="Type to search..." style="border:1px solid #ccc;">

                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover border text-center" style="min-width:1300px;">
                            <thead>
                                <tr class="bg-dark text-light">
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Location</th>
                                    <th>DOB</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="users-data"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>





<?php require('inc/script.php');?>

 <script src= "scripts/users.js"></script>

    
 </body>
</html>