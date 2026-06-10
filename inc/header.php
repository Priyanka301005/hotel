<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meet Hotel</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons (Optional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        .sticky-top {
            z-index: 1020;
        }
        .modal-backdrop {
            z-index: 1050;
        }
        .modal-content {
            z-index: 1055;
        }
    </style>
</head>


<body>
    


  <!-- Navbar -->
  <nav id="nav-bar" class="navbar navbar-expand-lg navbar-light bg-white px-lg-3 py-lg-2 shadow-sm sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand me-5 fw-bold fs-3 h-font" href="#">
      <?php echo $settings_r['site_title']; ?>
    </a>
    <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" 
      data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
      aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link me-2" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link me-2" href="rooms.php">Rooms</a></li>
        <li class="nav-item"><a class="nav-link me-2" href="facilities.php">Facilities</a></li>
        <li class="nav-item"><a class="nav-link me-2" href="contact.php">Contact Us</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
      </ul>

      <div class="d-flex">
      <?php


define('USERS_IMG_PATH', 'image/user/');

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
   $uName = $_SESSION['uName'];
  $path = $_SESSION['uPic'];
  

echo <<<HTML
<div class="btn-group">
  <button type="button" class="btn btn-outline-dark shadow-none dropdown-toggle" 
    data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
   <img src="{$path}" 
     class="me-1 rounded-circle border" 
     style="width: 50px; height: 85px; object-fit: cover; object-position: center;">

    {$uName}
  </button>
  <ul class="dropdown-menu dropdown-menu-lg-end">
    <li><a class="dropdown-item" href="profile.php">Profile</a></li>
    <li><a class="dropdown-item" href="bookings.php">Booking</a></li>
    <li><a class="dropdown-item" href="logout.php">Logout</a></li>
  </ul>
</div>
HTML;
} else {
    echo <<<HTML
    <button type="button" class="btn btn-outline-dark shadow-none me-lg-3 me-2" 
      data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
    <button type="button" class="btn btn-outline-dark shadow-none" 
      data-bs-toggle="modal" data-bs-target="#registerModal">Register</button>
HTML;
}
?>


      </div>
    </div>
  </div>
</nav>


<!-- Login Modal -->
<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="login-form">
        <div class="modal-header">
          <h5 class="modal-title d-flex align-items-center">
            <i class="bi bi-person-circle fs-3 me-2"></i>User Login
          </h5>
          <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Email / Mobile</label>
            <input type="text" name="email_mob" class="form-control shadow-none" required>
          </div>
          <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="pass" class="form-control shadow-none" required>
          </div>
          <div class="d-flex align-items-center justify-content-between mb-2">
            <button type="submit" class="btn btn-dark shadow-none">Login</button>
           <button type="button" class="btn text-secondary text-decoration-none shadow-none p-0"
                data-bs-toggle="modal" data-bs-target="#forgotModal" data-bs-dismiss="modal">
              Forgot password?
          </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

    

<!-- Register Modal -->
 <div class="modal fade" id="registerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="register-form" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title d-flex align-items-center">
            <i class="bi bi-person-lines-fill fs-3 me-2"></i>User Registration
          </h5>
          <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">
            Note: Your details must match with your ID (Aadhaar, passport, etc.).
          </span>
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Name:</label>
                <input type="text" name="name" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Phone Number:</label>
                <input type="tel" name="phonenum" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Picture:</label>
                <input type="file" name="profile" accept=".jpg, .jpeg, .png, .webp" class="form-control shadow-none" required>
              </div>
              <div class="col-md-12 mb-3">
                <label class="form-label">Address:</label>
                <textarea name="address" class="form-control shadow-none" rows="1" required></textarea>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Pincode:</label>
                <input type="text" name="pincode" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Date of birth:</label>
                <input type="date" name="dob" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Password:</label>
                <input type="password" name="pass" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Confirm Password:</label>
                <input type="password" name="cpass" class="form-control shadow-none" required>
              </div>
            </div>
          </div>
          <div class="text-center my-1">
            <button type="submit" class="btn btn-dark shadow-none">Register</button>
          </div>
        </div>
      </form>
    </div>
   </div>
 </div>

 
<!--forgot model-->
 <div class="modal fade" id="forgotModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="forgotModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="forgot-form">
        <div class="modal-header">
          <h5 class="modal-title">Forgot Password</h5>
          <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-4 text-center">
                            <i class="bi bi-key fs-1 text-primary"></i>
                            <p class="mt-2">Enter your details to reset your password</p>
            </div>
          <div class="mb-3">
            <label class="form-label">Email / Mobile</label>
            <input type="text" name="email_mob_forgot" class="form-control shadow-none" required>
          </div>
          <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="new_pass" class="form-control shadow-none" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm_pass" class="form-control shadow-none" required>
          </div>
          <div class="text-end">
            <button type="button" class="btn  btn-secondary shadow-none  me-2" 
                data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal">
              Colse
            </button>
            <button type="submit" class="btn btn-primary shadow-none">Change Password</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div> 

  

    
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.min.js"></script>
</body>
</html>