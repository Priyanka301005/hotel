<?php
ob_start();
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// ---------------- FETCH BOOKINGS ----------------
if(isset($_POST['get_bookings'])){

    $search_sql = '';
    if(isset($_POST['search']) && !empty($_POST['search'])){
        $search = filteration($_POST)['search'];
        $search_sql = " AND (u.name LIKE '%$search%' OR r.name LIKE '%$search%' OR u.phone LIKE '%$search%')";
    }

    // ✅ Show only cancelled but not refunded
    $query = "SELECT b.*, 
                     r.name AS room_name, 
                     r.price AS room_price, 
                     u.name AS user_name, 
                     u.phone AS user_phone
              FROM booking b
              JOIN room r ON b.room_id = r.id
              JOIN users u ON b.user_id = u.id
              WHERE b.status='cancelled' AND b.refund=0 $search_sql
              ORDER BY b.id ASC";

    $res = mysqli_query($con, $query) or die("Query failed: ".mysqli_error($con));

    if(mysqli_num_rows($res) == 0){
        echo "<tr><td colspan='5'>No bookings found</td></tr>";
        exit;
    }

    $i = 0;
    while($row = mysqli_fetch_assoc($res)){
        $i++;
        $date     = date('d-m-Y', strtotime($row['created_at']));
        $checkin  = date('d-m-Y', strtotime($row['checkin']));
        $checkout = date('d-m-Y', strtotime($row['checkout']));

        echo "
        <tr>
            <td>".$i."</td>
            <td>
                <b>Booking ID:</b> <span class='badge bg-primary'>".$row['id']."</span><br>
                <b>Name:</b> ".$row['user_name']."<br>
                <b>Phone:</b> ".$row['user_phone']."
            </td>
            <td>
                <b>Room:</b> ".$row['room_name']."<br>
                <b>Check-in:</b> ".$checkin."<br>
                <b>Check-out:</b> ".$checkout."<br>
                <b>Date:</b> ".$date."
            </td>
            <td>
                <b>₹".$row['total_price']."</b> 
            </td>
            <td>
                <button onclick='refund_booking(".$row['id'].")' class='btn btn-success btn-sm'>
                   <i class='bi bi-cash'></i> Refund
                </button>
            </td>
        </tr>
        ";
    }
    exit;
}

// ---------------- UPDATE REFUND STATUS ----------------
if(isset($_POST['action']) && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    $action     = $_POST['action'];

    if($action == 'refund'){
        $update = mysqli_query($con, "UPDATE booking SET refund=1 WHERE id=".$booking_id);
        echo $update ? "Refund processed successfully!" : "Error: ".mysqli_error($con);
    }
    exit;
}
?>