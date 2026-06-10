<?php
session_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');

date_default_timezone_set("Asia/Kolkata");

if(isset($_POST['Check_availability']))
{
    $frm_data = filteration($_POST);
    $status = "";
    $result = "";
    
    // Check-in and out validation
    $today_date = new DateTime(date("Y-m-d"));
    $checkin_date = new DateTime($frm_data['Check_in']);
    $checkout_date = new DateTime($frm_data['Check_out']);
    
    if($checkin_date == $checkout_date){
        $status = 'check_in_out_equal';
        $result = json_encode(["status"=>$status]);
    }
    else if($checkout_date < $checkin_date){
        $status = 'check_out_earlier';
        $result = json_encode(["status"=>$status]);
    }
    else if($checkin_date < $today_date){
        $status = 'check_in_earlier';
        $result = json_encode(["status"=>$status]);
    }
    
    // Check booking availability if status is blank
    if($status == ''){
        // Check if room is already booked
        $room_id = $_SESSION['room']['id'];
        
        $tb_query = "SELECT COUNT(*) AS total_bookings FROM booking 
                    WHERE room_id = ? 
                    AND status = 'complete '
                    AND (checkin < ? AND checkout > ?)";
        
        $values = [$room_id, $frm_data['Check_out'], $frm_data['Check_in']];
        $tb_res = select($tb_query, $values, 'iss');
        $tb_data = mysqli_fetch_assoc($tb_res);
        
        if($tb_data['total_bookings'] > 0){
            $status = 'unavailable';
            $result = json_encode(["status"=>$status]);
        }
        else {
            $status = 'available';
            
            // Calculate days and total amount
            $days = date_diff($checkin_date, $checkout_date)->days;
            $payment = $_SESSION['room']['price'] * $days;
            
            // Store booking details in session
            $_SESSION['room']['checkin'] = $frm_data['Check_in'];
            $_SESSION['room']['checkout'] = $frm_data['Check_out'];
            $_SESSION['room']['days'] = $days;
            $_SESSION['room']['payment'] = $payment;
            $_SESSION['room']['available'] = true;
            
            $result = json_encode(["status"=>$status, "days"=>$days, "payment"=>$payment]);
        }
    }
    
    echo $result;
}
?>