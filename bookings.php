<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php require('inc/link.php'); ?>
  <title><?php echo $settings_r['site_title']; ?> - BOOKING</title>
</head>
<body>

<?php 
require('inc/header.php'); 

// Redirect if not logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    redirect('index.php');
}
?>
<div class="container">
  <div class="row">
    <div class="col-12 my-5 px-4">
      <h2 class="fw-bold"><u>BOOKING</u></h2>
      <div style="font-size: 14px;">
        <a href="index.php" class="text-secondary text-decoration-none">HOME</a>
        <span class="text-secondary"> > </span>
        <a href="#" class="text-secondary text-decoration-none">BOOKING</a>
      </div>
    </div>
  </div>

  <div class="row">
    <?php
    // Fetch bookings
    $query = "SELECT b.*, r.name AS room_name, r.price AS room_price, 
                     u.name AS user_name, u.phone AS user_phone 
              FROM booking b 
              JOIN room r ON b.room_id = r.id 
              JOIN users u ON b.user_id = u.id 
              WHERE b.status IN ('completed','cancelled','confirmed')
                 OR b.user_id = ?
              ORDER BY b.id DESC";

    $result = select($query, [$_SESSION['uId']], "i");

    if (mysqli_num_rows($result) == 0) {
        echo '<div class="col-12 text-center">
                <div class="alert alert-info">No Bookings Found!</div>
              </div>';
    }

    while($data = mysqli_fetch_assoc($result)){
        $date     = date('d-m-Y', strtotime($data['created_at']));
        $checkin  = date('d-m-Y', strtotime($data['checkin']));
        $checkout = date('d-m-Y', strtotime($data['checkout']));

        $status_bg = "bg-secondary";
        $btn = "";

        // Status logic
       if($data['status'] == "confirmed") {
    $status_bg = "bg-success";
    $btn = '<button type="button" onclick="cancel_booking('.$data['id'].')" class="btn btn-danger btn-sm">Cancel</button>
            <a href="generate_pdf.php?gen_pdf=1&id='.$data['id'].'" class="btn btn-dark btn-sm shadow-none">Download PDF</a>';
     } else if($data['status'] == "cancelled") {
    $status_bg = "bg-danger";
    if(isset($data['refund']) && $data['refund'] == 0){
        $btn = '<span class="badge bg-primary">Refund in process</span>';
    } else {
        $btn = '<a href="generate_pdf.php?gen_pdf=1&id='.$data['id'].'" class="btn btn-dark btn-sm shadow-none">Download PDF</a>';
    }

} else if($data['status'] == "completed") {
    $status_bg = "bg-warning";
    $btn = '<a href="generate_pdf.php?gen_pdf=1&id='.$data['id'].'" class="btn btn-dark btn-sm shadow-none">Download PDF</a>';
          

           if($data['rate_review'] == 0){
   $btn .= '<button type="button" 
                 onclick="review_room('.$data['id'].','.$data['room_id'].')" 
                 data-bs-toggle="modal" 
                 data-bs-target="#reviewModal" 
                 class="btn btn-dark btn-sm shadow-none ms-2">
                 Rate & Review
            </button>';
}
}

        // Booking card
        echo "
<div class='col-md-4 px-4 mb-4'>
  <div class='bg-white p-3 rounded shadow-sm'>
    <h5 class='fw-bold'>{$data['room_name']}</h5>
    <p class='mb-1'>₹{$data['room_price']} / per night</p>
    <p>
      <b>Check-in:</b> $checkin<br>
      <b>Check-out:</b> $checkout
    </p>
    <p>
      <b>Amount:</b> ₹{$data['room_price']}<br>
      <b>Booking ID:</b> {$data['id']}<br>
      <b>Date:</b> $date<br>
    </p>
    <p>
      <span class='badge $status_bg text-white text-capitalize'>{$data['status']}</span>
    </p>
    $btn
  </div>
</div>";
    }
    ?>
  </div>
</div>

<div class="modal fade" id="reviewModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="review-form">
        <div class="modal-header">
          <h5 class="modal-title d-flex align-items-center">
            <i class="bi bi-chat-left-heart-fill fs-3 me-2"></i> Rate & Review
          </h5>
          <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

          <!-- Rating -->
          <div class="mb-3">
            <label class="form-label">Rating</label>
            <select name="rating" class="form-select shadow-none" required>
              <option value="5">Excellent</option>
              <option value="4">Good</option>
              <option value="3">Ok</option>
              <option value="2">Poor</option>
              <option value="1">Bad</option>
            </select>
          </div>

          <!-- Review -->
          <div class="mb-4">
            <label class="form-label">Review</label>
            <textarea name="review" rows="3" class="form-control shadow-none" required></textarea>
          </div>

          <!-- Hidden fields -->
          <input type="hidden" name="id">        <!-- booking_id -->
          <input type="hidden" name="room_id">   <!-- room_id -->

          <div class="text-end">
            <button type="submit" class="btn btn-dark shadow-none">SUBMIT</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>


<?php
if(isset($_GET['cancel_status'])){
  alert('success', 'Booking cancelled!');
}
else if(isset($_GET['review_status'])){
  alert('success', 'Thank you for your Rating and Review!');
}
?>

<?php require('inc/footer.php'); ?>

<script>
function cancel_booking(id){
  if(confirm("Are you sure to cancel booking ?")){

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/cancel_booking.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function(){
      if(this.responseText == 1){
        window.location.href = 'bookings.php?cancel_status=true';
      } else {
        alert("Cancellation failed!");
      }
    };
    xhr.send("cancel_booking=1&id="+id);
  }
}

function review_room(bid, rid) {
  let review_form = document.getElementById('review-form');
  review_form.elements['id'].value = bid;      // booking_id
  review_form.elements['room_id'].value = rid; // room_id
}

// Wait for DOM to be fully loaded before attaching event listener
document.addEventListener('DOMContentLoaded', function() {
  let review_form = document.getElementById('review-form');
  
  if (review_form) {
    review_form.addEventListener('submit', function(e) {
      e.preventDefault();

      let data = new FormData(review_form);
      data.append('review_form', '1');

      let xhr = new XMLHttpRequest();
      xhr.open("POST", "ajax/review_room.php", true);

      xhr.onload = function() {
        console.log("Response:", this.responseText); // Debug log
        
        if (this.responseText.trim() == "1") {
          window.location.href = 'bookings.php?review_status=true';
        } else {
          let myModal = document.getElementById('reviewModal');
          let modal = bootstrap.Modal.getInstance(myModal);
          if (modal) {
            modal.hide();
          }
         
        }
      };

      xhr.onerror = function() {
        alert('Network error occurred. Please try again.');
      };

      xhr.send(data);
    });
  }
});
 
</script>

</body>
</html>