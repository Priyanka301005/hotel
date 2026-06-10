<?php
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');
session_start();

header('Content-Type: application/json');

$checkin   = isset($_POST['checkin']) ? mysqli_real_escape_string($con,$_POST['checkin']) : '';
$checkout  = isset($_POST['checkout']) ? mysqli_real_escape_string($con,$_POST['checkout']) : '';
$adults    = isset($_POST['adults']) ? intval($_POST['adults']) : 0;
$children  = isset($_POST['children']) ? intval($_POST['children']) : 0;
$facilities = isset($_POST['facilities']) ? array_filter(explode(',', $_POST['facilities'])) : array();

// Date validation
$today = date("Y-m-d");
if($checkin && $checkout){
    $c_in = date("Y-m-d", strtotime($checkin));
    $c_out = date("Y-m-d", strtotime($checkout));

    if($c_in >= $c_out){
        echo json_encode(['status'=>"Check-out must be after Check-in"]);
        exit;
    } elseif($c_in < $today){
        echo json_encode(['status'=>"Check-in date cannot be earlier than today"]);
        exit;
    }
}

// Base query
$query = "SELECT * FROM room WHERE status=1 AND removed=0";

// Guests filter
if($adults>0) $query .= " AND adult >= $adults";
if($children>0) $query .= " AND children >= $children";

// Facilities filter
if(!empty($facilities)){
    $facilities = array_map('intval', $facilities);
    $ids = implode(',', $facilities);
    $cnt = count($facilities);
    $query .= " AND id IN (
        SELECT room_id FROM room_facilities
        WHERE facilities_id IN ($ids)
        GROUP BY room_id HAVING COUNT(DISTINCT facilities_id) = $cnt
    )";
}

// Availability filter
if($checkin && $checkout){
    $query .= " AND id NOT IN (
        SELECT room_id FROM booking
        WHERE status='complete'
        AND (checkin <= '$checkout' AND checkout >= '$checkin')
    )";
}

$res = mysqli_query($con,$query);
if(!$res){
    echo json_encode(['status'=>"error","msg"=>mysqli_error($con)]);
    exit;
}

$html = '';
if(mysqli_num_rows($res)==0){
    $html = "<h6 class='text-center text-muted'>No rooms found matching your criteria!</h6>";
} else {
    while($room=mysqli_fetch_assoc($res)){
        $room_thumb = "image/rooms/thumbnail.jpeg";
        $thumb_q = mysqli_query($con,"SELECT image FROM room_images WHERE room_id='".$room['id']."' AND thumb='1'");
        if(mysqli_num_rows($thumb_q)>0){
            $t = mysqli_fetch_assoc($thumb_q);
            $room_thumb = "image/rooms/".$t['image'];
        }

        $features=''; $fea_q=mysqli_query($con,"SELECT f.name FROM features f INNER JOIN room_features rf ON f.id=rf.features_id WHERE rf.room_id='".$room['id']."'");
        while($f=mysqli_fetch_assoc($fea_q)) $features.="<span class='badge bg-light text-dark me-1 mb-1'>".$f['name']."</span>";

        $fac_html=''; $fac_q=mysqli_query($con,"SELECT f.name FROM facilities f INNER JOIN room_facilities rf ON f.id=rf.facilities_id WHERE rf.room_id='".$room['id']."'");
        while($f=mysqli_fetch_assoc($fac_q)) $fac_html.="<span class='badge bg-light text-dark me-1 mb-1'>".$f['name']."</span>";

        $login = isset($_SESSION['login']) && $_SESSION['login']===true ? 1 : 0;
        $book_btn = "<button onclick='checkLoginToBook($login,".$room['id'].")' class='btn btn-sm btn-success w-100 mb-2'>Book Now</button>";

        $html.="<div class='card mb-3 shadow-sm border rounded'>
                    <div class='row g-3 p-3 align-items-center'>
                        <div class='col-md-5 mb-3 mb-md-0'>
                            <img src='$room_thumb' class='img-fluid rounded'>
                        </div>
                        <div class='col-md-5'>
                            <h5>".$room['name']."</h5>
                            <div class='mb-2'><h6 class='mb-1'>Features</h6>$features</div>
                            <div class='mb-2'><h6 class='mb-1'>Facilities</h6>$fac_html</div>
                            <div><h6 class='mb-1'>Guests</h6>
                                <span class='badge bg-light text-dark me-1'>".$room['adult']." Adults</span>
                                <span class='badge bg-light text-dark'>".$room['children']." Children</span>
                            </div>
                        </div>
                        <div class='col-md-2 text-center mt-3 mt-md-0'>
                            <h6 class='mb-2'>₹".$room['price']."/night</h6>
                            $book_btn
                            <a href='room_details.php?id=".$room['id']."' class='btn btn-outline-dark btn-sm w-100'>Details</a>
                        </div>
                    </div>
                </div>";
    }
}

echo json_encode(['html'=>$html]);
?>