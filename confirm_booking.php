<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php require('inc/link.php'); ?>
  <title><?php echo $settings_r['site_title']; ?> - Room Details</title>
<style>
    .step-progress {
      display: flex;
      justify-content: space-between;
      margin-bottom: 2rem;
      position: relative;
    }
    .step-progress::before {
      content: '';
      position: absolute;
      top: 15px;
      left: 0;
      right: 0;
      height: 2px;
      background-color: #dee2e6;
      z-index: 1;
    }
    .step {
      position: relative;
      z-index: 2;
      background-color: #fff;
      width: 35px;
      height: 35px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #dee2e6;
      font-weight: bold;
    }
    .step.active {
      border-color: #0d6efd;
      background-color: #0d6efd;
      color: white;
    }
    .step.completed {
      border-color: #198754;
      background-color: #198754;
      color: white;
    }
    .step-label {
      position: absolute;
      top: 100%;
      left: 7%;
      transform: translateX(-50%);
      margin-top: 5px;
      white-space: nowrap;
      font-size: 0.8rem;
    }
</style>
</head>
<body>

<?php require('inc/header.php'); ?>

<?php



if (!isset($_GET['id']) || $settings_r['shutdown'] == true) {
    redirect('rooms.php');
}


if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    redirect('rooms.php');
}


$data = filteration($_GET);

$room_res = select(
    "SELECT * FROM room WHERE id=? AND status=? AND removed=?",
    [$data['id'], 1, 0],
    "iii"
);

if (mysqli_num_rows($room_res) == 0) {
    redirect('rooms.php');
}

$room_data = mysqli_fetch_assoc($room_res);


$_SESSION['room'] = [
    'id'        => $room_data['id'],
    'name'      => $room_data['name'],
    'price'     => $room_data['price'],
    'available' => false
];

$user_res = select("SELECT * FROM users WHERE  id=? LIMIT 1",[$_SESSION['uId']], "i");
$user_data = mysqli_fetch_assoc($user_res);

?>
<div class="container py-5">
  <!-- Progress Steps -->
  <div class="step-progress mb-5">
    <div class="step completed">
      1
      <span class="step-label">Select Room</span>
    </div>
    <div class="step active">
      2
      <span class="step-label">Confirm Booking</span>
    </div>
    <div class="step">
      3
      <span class="step-label">Payment</span>
    </div>
    <div class="step">
      4
      <span class="step-label">Confirmation</span>
    </div>
  </div>


<div class="container">
  <div class="row">
    
    <div class="col-12 my-5 mb-4 px-4">
      <h2 class="fw-bold"><u>CONFIRM BOOKING</u></h2>
      <div style="font-size: 14px;">
        <a href="index.php" class="text-secondary text-decoration-none">HOME</a>
        <span class="text-secondary"> > </span>
        <a href="rooms.php" class="text-secondary text-decoration-none">ROOMS</a>
        <span class="text-secondary"> > </span>
        <a href="#" class="text-secondary text-decoration-none">CONFIRM</a>
      </div>
    </div>

    
    <div class="col-lg-7 col-md-12 px-4">
     <?php
  $room_thumb = "image/rooms/thumbnail.jpeg";

$thumb_q = mysqli_query($con, "SELECT * FROM room_images WHERE room_id = '{$room_data['id']}' AND thumb = '1'");
if (mysqli_num_rows($thumb_q) > 0) {
  $thumb_res = mysqli_fetch_assoc($thumb_q);
  $room_thumb = "image/rooms/" . $thumb_res['image'];
}

  echo <<<HTML
<div class="card p-3 shadow-sm rounded">
  <img src="$room_thumb" class="img-fluid rounded mb-3">
  <h5>{$room_data['name']}</h5>
  <h6>₹{$room_data['price']} per night</h6>
</div>
HTML;
?>
    </div>


    

    <!-- Room Details -->
<div class="col-lg-5 col-md-12 px-4">
  <div class="card mb-4 border-0 shadow-sm rounded-3">
    <div class="card-body" style="background-color: #d3d3d3;">
      <form action="book.php" method="POST" id="booking_form">
        <h6 class="mb-2">BOOKING DETAILS</h6>
        <div class="row">

          <div class="col-md-6 mb-3">
            <label class="form-label mb-1">Name</label>
            <input type="text" name="name" 
                   value="<?php echo $user_data['name']; ?>" 
                   class="form-control shadow-none" required>
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label">Phone Number</label>
            <input type="number" name="phone" 
                   value="<?php echo $user_data['phone']; ?>" 
                   class="form-control shadow-none" required>
          </div>

          <div class="col-md-12 mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control shadow-none" rows="1" required><?php echo $user_data['address']; ?></textarea>
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label">Check-in</label>
            <input type="date" onchange="check_availability()" name="checkin" 
                   class="form-control shadow-none" required>
          </div>

          <div class="col-md-6 mb-4">
            <label class="form-label">Check-Out</label>
            <input type="date" onchange="check_availability()" name="checkout" 
                   class="form-control shadow-none" required>
          </div>

          <div class="col-12">
            <div class="spinner-border text-info mb-3 d-none" id="info_loader" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>

          <div class="col-12">
            <h6 class="mb-3 text-danger" id="pay_info">Provide check-in & check-out date !</h6>
            <button name="pay_now" class="btn w-100 text-white btn-success shadow-none mb-1" disabled>pay Now</button>  
          </div>

        </div>
      </form>
    </div>
  </div>
</div>




<script>
let booking_form = document.getElementById('booking_form');
let info_loader = document.getElementById('info_loader');
let pay_info = document.getElementById('pay_info');

function check_availability() {
    let checkin_val = booking_form.elements['checkin'].value;
    let checkout_val = booking_form.elements['checkout'].value;

    booking_form.elements['pay_now'].setAttribute('disabled', true);

    if (checkin_val != '' && checkout_val != '') {
        pay_info.classList.add('d-none'); 
        pay_info.classList.replace('text-dark', 'text-danger'); 
        info_loader.classList.remove('d-none');

        let data = new FormData();
        data.append('Check_availability', '');
        data.append('Check_in', checkin_val);
        data.append('Check_out', checkout_val);

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/confirm_booking.php", true);

        xhr.onload = function () {
            let data = JSON.parse(this.responseText);

            if (data.status == 'check_in_out_equal') {
                pay_info.innerText = "You cannot check-out on the same day!";
            } else if (data.status == 'check_out_earlier') {
                pay_info.innerText = "Check-out date is earlier than check-in date!";
            } else if (data.status == 'check_in_earlier') {
                pay_info.innerText = "Check-in date is earlier than today's date!";
            } else if (data.status == 'uavailable') {
                pay_info.innerText = "Room is not available for this check-in date!";
            } else {
                pay_info.innerHTML = "No. of days: " + data.days + "<br>Total Amount to pay: ₹" + data.payment;
                pay_info.classList.replace('text-danger', 'text-dark'); 
                booking_form.elements['pay_now'].removeAttribute('disabled');
            }

            pay_info.classList.remove('d-none');
            info_loader.classList.add('d-none');
        }

        xhr.send(data);
    }
}









</script>
<?php require('inc/footer.php'); ?>

</html>
</body>