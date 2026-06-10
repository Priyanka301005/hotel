<?php
// Start session safely
if (session_id() == '') {
    session_start();
}

require('admin/inc/db_config.php');
require('admin/inc/essentials.php');

// Redirect if booking data missing
if (!isset($_SESSION['room']) || !isset($_SESSION['room']['available']) || !$_SESSION['room']['available']) {
    redirect('rooms.php');
}

// Get site settings
$settings_q = "SELECT * FROM settings WHERE sr_no = ?";
$settings_res = select($settings_q, array(1), 'i');
$settings_r = mysqli_fetch_assoc($settings_res);

$error = '';
$success = '';
$booking_data = null;

// Process payment only if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_payment'])) {
    $valid_methods = array('card', 'paypal', 'cash');

    if (!isset($_POST['payment_method']) || !in_array($_POST['payment_method'], $valid_methods)) {
        $error = "Please select a valid payment method.";
    } else {
        $payment_method = trim($_POST['payment_method']);

        // ✅ Check status (confirmed or cancelled)
        $payment_status = 'confirmed';
        if (isset($_POST['cancel_status']) && $_POST['cancel_status'] === 'cancelled') {
            $payment_status = 'cancelled';
        }

        $user_id  = isset($_SESSION['uId']) ? (int)$_SESSION['uId'] : 0;
        $room_id  = isset($_SESSION['room']['id']) ? (int)$_SESSION['room']['id'] : 0;
        $checkin  = isset($_SESSION['room']['checkin']) ? $_SESSION['room']['checkin'] : date('Y-m-d');
        $checkout = isset($_SESSION['room']['checkout']) ? $_SESSION['room']['checkout'] : date('Y-m-d');
        $days     = isset($_SESSION['room']['days']) ? (int)$_SESSION['room']['days'] : 0;
        $total    = isset($_SESSION['room']['payment']) ? (float)$_SESSION['room']['payment'] : 0;

        // ✅ Check overlapping booking
        $overlap_q = "SELECT id FROM booking 
                      WHERE user_id=? AND room_id=? 
                      AND (
                          (checkin <= ? AND checkout >= ?) OR 
                          (checkin <= ? AND checkout >= ?) OR 
                          (checkin >= ? AND checkout <= ?)
                      )";

        $overlap_res = select(
            $overlap_q,
            array($user_id, $room_id, $checkout, $checkout, $checkin, $checkin, $checkin, $checkout),
            "iissssss"
        );

        if ($overlap_res && mysqli_num_rows($overlap_res) > 0) {
            $error = "⚠ You already have a booking for this room during the selected dates. Please try another date.";
        } else {
            // ✅ Insert booking record
            $insert_booking = insert(
                "INSERT INTO booking (user_id, room_id, checkin, checkout, days, total_price, payment_method, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                array($user_id, $room_id, $checkin, $checkout, $days, $total, $payment_method, $payment_status, date('Y-m-d H:i:s')),
                "iissidsss"
            );

            if ($insert_booking !== false) {
                $booking_id = mysqli_insert_id($con);
                $_SESSION['booking_id'] = $booking_id;
                $_SESSION['payment_method'] = $payment_method;

                if ($payment_status === 'cancelled') {
                    header('Location: rooms.php');
                    exit;
                } else {
                    $success = "✅ Booking saved successfully!";
                }

                // ONE-TIME fetch immediately after insert
                $q = "SELECT b.*, r.name AS room_name, r.price 
                      FROM booking b 
                      JOIN room r ON b.room_id = r.id 
                      WHERE b.id=?";
                $res = select($q, array($booking_id), 'i');
                if ($res && mysqli_num_rows($res) > 0) {
                    $booking_data = mysqli_fetch_assoc($res);
                }
            } else {
                $error = "Database error: " . mysqli_error($con);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment - <?php echo isset($settings_r['site_title']) ? $settings_r['site_title'] : 'Hotel Booking'; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .payment-option {border:2px solid #ddd; border-radius:8px; padding:15px; margin-bottom:10px; cursor:pointer;}
    .payment-option.selected {border-color:#212529; background:#f5f5f5;}
    .btn-pay {background:#212529; color:#fff; width:100%; padding:12px; border-radius:8px;}
    .btn-pay:hover {background:#000;}
    .validation-message{color:red; display:none; margin-top:10px;}
    .alert-container {transition: all 0.5s ease; opacity: 1;}
    .alert-container.hide {opacity: 0; height: 0; padding: 0; margin: 0; overflow: hidden;}
    .custom-footer {
    background-color: #f8f9fa;
    border-top: 1px solid #dee2e6;
    margin-top: auto;
    width: 100%;
    padding-top: 40px;
    padding-bottom: 40px;
}

/* Footer headings */
.custom-footer h3,
.custom-footer h5 {
    color: #343a40;
}

/* Footer links */
.custom-footer a {
    color: #212529;
    text-decoration: none;
    transition: 0.3s;
    display: block;
    margin-bottom: 8px;
    font-size: 16px;
}

.custom-footer a:hover {
    color: #0d6efd;
    text-decoration: underline;
}

/* Footer icons */
.custom-footer i {
    color: #0d6efd;
    margin-right: 5px;
}

/* Footer bottom section */
.footer-bottom {
    background-color: #212529;
    color: #fff;
    font-size: 14px;
    padding: 15px 0;
    text-align: center;
    width: 100%;
}

  </style>
</head>
<body>
<?php require('inc/header.php'); ?>

<div class="container my-4">
  <div class="row">
    <!-- Payment options -->
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header bg-dark text-white">
          <h5 class="mb-0"><i class="fas fa-lock me-2"></i>Secure Payment</h5>
        </div>
        <div class="card-body">

          <?php if (!empty($error)) { ?>
            <div class="alert alert-danger alert-container" role="alert">
              <?php echo $error; ?>
            </div>
          <?php } ?>

          <?php if (!empty($success)) { ?>
            <div id="successAlert" class="alert alert-success alert -container text-center" role="alert" style="font-size:1.2rem;">
              <h2 class="fw-bold text-success">🎉 congratulations 🎉</h2>
              <p class="mt-2"><?php echo $success; ?></p>
            </div>
          <?php } ?>

          <form method="POST" id="paymentForm">
            <h5 class="mb-3 fw-bold">Select Payment Method</h5>

            <div class="payment-option" onclick="selectPayment(event,'card')">
              <div class="d-flex align-items-center">
                <i class="fas fa-credit-card me-3 fs-4"></i>
                <div class="flex-grow-1">
                  <label for="cardRadio" class="fw-bold mb-0">Credit/Debit Card</label>
                  <p class="small text-muted mb-0">Pay securely using your card</p>
                </div>
                <input type="radio" class="form-check-input" name="payment_method" id="cardRadio" value="card">
              </div>
            </div>

            <div class="payment-option" onclick="selectPayment(event,'paypal')">
              <div class="d-flex align-items-center">
                <i class="fab fa-paypal me-3 fs-4"></i>
                <div class="flex-grow-1">
                  <label for="paypalRadio" class="fw-bold mb-0">PayPal</label>
                  <p class="small text-muted mb-0">Pay via PayPal account</p>
                </div>
                <input type="radio" class="form-check-input" name="payment_method" id="paypalRadio" value="paypal">
              </div>
            </div>

            <div class="payment-option" onclick="selectPayment(event,'cash')">
              <div class="d-flex align-items-center">
                <i class="fas fa-money-bill-wave me-3 fs-4"></i>
                <div class="flex-grow-1">
                  <label for="cashRadio" class="fw-bold mb-0">Pay at Hotel</label>
                  <p class="small text-muted mb-0">Pay in person on arrival</p>
                </div>
                <input type="radio" class="form-check-input" name="payment_method" id="cashRadio" value="cash">
              </div>
            </div>

            <!-- Hidden field for cancel status -->
            <input type="hidden" name="cancel_status" id="cancel_status" value="">

            <div class="validation-message" id="paymentValidation">
              <i class="fas fa-exclamation-circle"></i> Please select a payment method
            </div>

            <button type="submit" name="process_payment" class="btn-pay mt-3">
              <i class="fas fa-lock me-2"></i>Save Payment Method
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- Booking summary -->
    <div class="col-lg-4 mt-4 mt-lg-0">
      <div class="card">
        <div class="card-header bg-dark text-white">
          <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Booking Summary</h5>
        </div>
        <div class="card-body">
          <?php if ($booking_data) { ?>
            <p><b>Room:</b> <?php echo $booking_data['room_name']; ?></p>
            <p><b>Check-in:</b> <?php echo $booking_data['checkin']; ?></p>
            <p><b>Check-out:</b> <?php echo $booking_data['checkout']; ?></p>
            <p><b>Nights:</b> <?php echo $booking_data['days']; ?></p>
            <p><b>Total:</b> ₹<?php echo number_format($booking_data['total_price'], 2); ?></p>
            <p><b>Payment Method:</b> <?php echo ucfirst($booking_data['payment_method']); ?></p>
            <p><b>Status:</b> <?php echo ucfirst($booking_data['status']); ?></p>
          <?php } else { ?>
            <p>No booking saved yet.</p>
          <?php } ?>
        </div>
      </div>
    </div>

  </div>
</div>

<?php require('inc/footer.php'); ?>

<script>
function selectPayment(event, method) {
  var options = document.getElementsByClassName('payment-option');
  for (var i=0;i<options.length;i++) {
    options[i].classList.remove('selected');
  }
  event.currentTarget.classList.add('selected');
  document.getElementById(method+'Radio').checked = true;
  document.getElementById('paymentValidation').style.display='none';
}

document.getElementById('paymentForm').addEventListener('submit', function(e){
  var selectedMethod = document.querySelector('input[name="payment_method"]:checked');
  if(!selectedMethod){
    e.preventDefault();
    document.getElementById('paymentValidation').style.display='block';
    return false;
  }

  var confirmPayment = confirm("Are you sure you want to save this payment method?");
  if(!confirmPayment){
    // 👇 mark as cancelled
    document.getElementById('cancel_status').value = 'cancelled';
  }
});

// ✅ Show success for 10s then redirect home
window.onload = function() {
  var alert = document.getElementById('successAlert');
  if(alert){
    setTimeout(function(){
      window.location.href = "index.php"; // Redirect after 10s
    }, 10000);
  }
};
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>