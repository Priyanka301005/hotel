<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php require('inc/link.php'); ?>
  <title><?php echo $settings_r['site_title']; ?> - PROFILE</title>
</head>
<body>

<?php 
require('inc/header.php'); 

// ✅ Redirect if not logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    redirect('index.php');
}

// ✅ Fetch user details
$u_exist = select("SELECT * FROM users WHERE id=? LIMIT 1", [$_SESSION['uId']], "i");

if(mysqli_num_rows($u_exist) == 0){
    redirect('index.php');
}

$u_fetch = mysqli_fetch_assoc($u_exist);

?>

<div class="container">
  <div class="row">

    <!-- Page Title -->
    <div class="col-12 my-5 px-4">
      <h2 class="fw-bold"><u>PROFILE</u></h2>
      <div style="font-size: 14px;">
        <a href="index.php" class="text-secondary text-decoration-none">HOME</a>
        <span class="text-secondary"> > </span>
        <a href="#" class="text-secondary text-decoration-none">PROFILE</a>
      </div>
    </div>

    <!-- ✅ Alert Box -->
    <div id="alertBox"></div>
   
   <!-- Basic Info Form -->
<div class="col-md-8 mb-5 px-4">
  <div class="bg-white p-3 p-md-4 rounded shadow-sm border border-secondary border-opacity-25">
    <form id="info-form">
      <h5 class="mb-3 fw-bold">Basic Information</h5>
      <div class="row">
        
        <!-- Name -->
        <div class="col-md-6 mb-3">
          <label class="form-label">Name:</label>
          <input type="text" name="name" class="form-control shadow-none" 
                 value="<?php echo $u_fetch['name']; ?>" required>
        </div>

        <!-- Phone -->
        <div class="col-md-6 mb-3">
          <label class="form-label">Phone Number:</label>
          <input type="text" name="phonenum" class="form-control shadow-none" 
                 value="<?php echo $u_fetch['phone']; ?>" required>
        </div>

        <!-- DOB -->
        <div class="col-md-6 mb-3">
          <label class="form-label">Date of Birth:</label>
          <input type="date" name="dob" class="form-control shadow-none" 
                 value="<?php echo $u_fetch['dob']; ?>" required>
        </div>

        <!-- Pincode -->
        <div class="col-md-6 mb-3">
          <label class="form-label">Pincode:</label>
          <input type="text" name="pincode" class="form-control shadow-none" 
                 value="<?php echo $u_fetch['pincode']; ?>" required>
        </div>

        <!-- Address -->
        <div class="col-12 mb-4">
          <label class="form-label">Address:</label>
          <textarea name="address" class="form-control shadow-none" rows="2" required><?php echo $u_fetch['address']; ?></textarea>
        </div>
      </div>

      <!-- Submit -->
      <button type="submit" class="btn text-white bg-primary shadow-none">Save Changes</button>
    </form>
  </div>
</div>


  
  </div>
</div>

<?php require('inc/footer.php'); ?>

<script>
// ✅ Custom Bootstrap Alert Function
function showAlert(type, message) {
    let alertBox = document.getElementById('alertBox');
    let bsClass = (type === 'success') ? 'alert-success' : 'alert-danger';

    alertBox.innerHTML = `
        <div class="alert ${bsClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;

    // Auto close after 3 seconds
    setTimeout(() => {
        let alertEl = alertBox.querySelector('.alert');
        if(alertEl){
            let bsAlert = new bootstrap.Alert(alertEl);
            bsAlert.close();
        }
    }, 3000);
}

// ✅ Update Info Form
let info_form = document.getElementById('info-form');
info_form.addEventListener('submit', function(e) {
    e.preventDefault();
    let data = new FormData(info_form);
    data.append('info_form','');
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/profile.php", true);
    xhr.onload = function(){
        if(this.responseText == "phone_already"){
            showAlert('error','Phone number already exists!');
        }
        else if(this.responseText == "missing_fields"){
            showAlert('error','Please fill all fields!');
        }
        else if(this.responseText == "0"){
            showAlert('error','No changes made!');
        }
        else if(this.responseText == "1"){
            showAlert('success','Profile updated successfully!');
        }
        else{
            showAlert('error','Unexpected error!');
        }
    };
    xhr.send(data);
});
</script>

</body>
</html>