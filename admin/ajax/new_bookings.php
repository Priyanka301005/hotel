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
        $search_sql = " AND (u.name LIKE '%$search%' OR r.name LIKE '%$search%' OR phone LIKE '%$search%')";
    }

    $query = "SELECT b.*, 
                     r.name AS room_name, 
                     r.price AS room_price, 
                     u.name AS user_name, 
                     u.phone AS user_phone
              FROM booking b
              JOIN room r ON b.room_id = r.id
              JOIN users u ON b.user_id = u.id
              WHERE b.status='confirmed' $search_sql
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
                <b>Price:</b> ₹".$row['room_price']."
            </td>
            <td>
                <b>Check-in:</b> ".$checkin."<br>
                <b>Check-out:</b> ".$checkout."<br>
                <b>Paid:</b> ₹".$row['total_price']."<br>
                <b>Date:</b> ".$date."
            </td>
            <td>
                <button onclick='assign_booking(".$row['id'].")' class='btn btn-success btn-sm me-1'><i class='bi bi-check2-square'> </i>Assign Room </button><br>

                <button onclick='cancel_booking(".$row['id'].")' class=' mt-2 btn btn-outline-danger btn-sm'><i class='bi bi-trash'> </i>Cancel Booking</button>
            </td>
        </tr>
        ";
    }
    exit;
}

// ---------------- UPDATE BOOKING STATUS ----------------
if(isset($_POST['action']) && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    $action     = $_POST['action'];

    if($action == 'cancel'){
        $update = mysqli_query($con, "UPDATE booking SET status='cancelled' WHERE id=".$booking_id);
        echo $update ? "Booking cancelled successfully!" : "Error: ".mysqli_error($con);
    }

   if($action == 'assign'){
    // Set rate_review = 0 when assigning
    $rate_review = 0;  

    $stmt = $con->prepare("UPDATE booking SET status='completed', rate_review=? WHERE id=?");
    $stmt->bind_param("ii", $rate_review, $booking_id); // both integers
    $success = $stmt->execute();
    
    echo $success ? "Booking assigned successfully!" : "Error: ".$stmt->error;
    $stmt->close();
}

    exit;
}
?>