<footer class="custom-footer mt-5">
    <div class="footer-container">
        <div class="container py-5">
            <div class="row">
                <!-- Site Info -->
                <div class="col-lg-4 mb-4">
                    <h3 class="fw-bold fs-3 mb-3"><?php echo $settings_r['site_title']; ?></h3>
                    <p><?php echo $settings_r['site_about']; ?></p>
                </div>

                <!-- Useful Links -->
                <div class="col-lg-4 mb-4">
                    <h5 class="mb-3">Links</h5>
                    <a href="index.php" class="d-block mb-2 text-dark text-decoration-none">
                        <i class="bi bi-house-door me-2"></i>Home
                    </a>
                    <a href="rooms.php" class="d-block mb-2 text-dark text-decoration-none">
                        <i class="bi bi-door-open me-2"></i>Rooms
                    </a>
                    <a href="facilities.php" class="d-block mb-2 text-dark text-decoration-none">
                        <i class="bi bi-building me-2"></i>Facilities
                    </a>
                    <a href="contact.php" class="d-block mb-2 text-dark text-decoration-none">
                        <i class="bi bi-telephone me-2"></i>Contact Us
                    </a>
                    <a href="about.php" class="d-block text-dark text-decoration-none">
                        <i class="bi bi-info-circle me-2"></i>About
                    </a>
                </div>

                <!-- Social Media Links -->
                <div class="col-lg-4 mb-4">
                    <h5 class="mb-3">Follow Us</h5>
                    <a href="https://twitter.com" class="d-block mb-2 text-dark text-decoration-none fs-5">
                        <i class="bi bi-twitter me-2"></i>Twitter
                    </a>
                    <a href="https://facebook.com" class="d-block mb-2 text-dark text-decoration-none fs-5">
                        <i class="bi bi-facebook me-2"></i>Facebook
                    </a>
                    <a href="https://instagram.com" class="d-block text-dark text-decoration-none fs-5">
                        <i class="bi bi-instagram me-2"></i>Instagram
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <h6 class="m-0">Designed and developed by Priyanka Makawana</h6>
        </div>
    </div>
</footer>

</body>  
</html>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  
<script>
function setActive() {
  let navbar = document.getElementById('nav-bar');
  let a_tags = navbar.getElementsByTagName('a');
  for (let i = 0; i < a_tags.length; i++) {
    let file = a_tags[i].href.split('/').pop();
    let file_name = file.split('.')[0];
    if (document.location.href.indexOf(file_name) >= 0) {
      a_tags[i].classList.add('active');
    }
  }
}



function alertMsg(type, msg) {
    // Add CSS styles if not already present
    if (!document.getElementById('custom-alert-style')) {
        const style = document.createElement('style');
        style.id = 'custom-alert-style';
        style.innerHTML = `
            .custom-alert-container {
                position: fixed;
                top: 20px;
                left: 50%;
                transform: translateX(-10%);
                z-index: 9999;
                display: flex;
                flex-direction: column;
                align-items: center;
                width: 90%;
                pointer-events: none;
            }
            .custom-alert {
                max-width: 400px;
                pointer-events: auto;
                transition: opacity 0.5s ease;
            }
        `;
        document.head.appendChild(style);
    }

  
    let container = document.getElementById('custom-alert-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'custom-alert-container';
        container.className = 'custom-alert-container';
        document.body.prepend(container);
    }

    const bs_class = (type === 'success') ? 'alert-success' : 'alert-danger';
    const element = document.createElement('div');

    element.innerHTML = `
        <div class="alert ${bs_class} alert-dismissible fade show custom-alert" role="alert">
            <strong class="me-2">${msg}</strong> 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;

    const alertBox = element.firstElementChild;
    container.appendChild(element);

   
    setTimeout(() => {
        alertBox.classList.remove('show'); 
        setTimeout(() => {
            element.remove(); 
        }, 2000); 
    }, 3000);
} 

document.getElementById('register-form').addEventListener('submit', function(e) {
  e.preventDefault();

  const form = e.target;
  const data = new FormData(form);

  if (data.get('pass') !== data.get('cpass')) {
    alertMsg('danger', "Passwords do not match.");
    return;
  }

  fetch('ajax/login_register.php', {
    method: 'POST',
    body: data
  })
  .then(res => res.text())
  .then(response => {
    console.log("🟡 RAW Server response: -->" + response + "<--");

    const cleanRes = response.trim();
    console.log("🔵 Cleaned response: -->" + cleanRes + "<--");

    switch (cleanRes) {
      case "success":
      case "Registration successful":
        alertMsg('success', "Registration successful!");
        form.reset();
        // Optional: hide modal
         const modal = bootstrap.Modal.getInstance(document.getElementById('registerModal'));
        if (modal) modal.hide();
        break;

      case "email_already":
        alertMsg('danger', "Email is already registered.");
        break;
      case "phone_already":
        alertMsg('danger', "Phone number is already registered.");
        break;
      case "invalid_phone":
        alertMsg('danger', "Phone number must be exactly 10 digits.");
        break;
      case "pass_mismatch":
        alertMsg('danger', "Passwords do not match.");
        break;
      case "inv_img":
        alertMsg('danger', "Invalid image file type.");
        break;
      case "upd_failed":
        alertMsg('danger', "Image upload failed.");
        break;
      case "ins_failed":
        alertMsg('danger', "Database error occurred.");
        break;
      default:
        alertMsg('danger', "⚠️ Unexpected response: " + cleanRes);
    }
  })
  .catch(err => {
    console.error("Registration error:", err);
    alertMsg('danger', "🚫 Network or server error.");
  });
});
   

document.getElementById('login-form').addEventListener('submit', function (e) {
  e.preventDefault(); // Stop form from submitting normally

  const form = e.target;
  const data = new FormData(form); // Collect form data

  // Send POST request to server
  fetch('ajax/login.php', {
    method: 'POST',
    body: data
  })
  .then(res => res.text()) // Get raw text response
  .then(response => {
    console.log("🟡 RAW Server response: -->" + response + "<--");

    const cleanRes = response.trim(); // Remove any extra spaces/newlines

    switch (cleanRes) {
      case "login_success":
        alertMsg('success', "Login successful!");
        form.reset();

        // Hide login modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('loginModal'));
        if (modal) modal.hide();

        // Check current page and reload accordingly
        const fileurl = window.location.href.split('/').pop().split('?').shift();
        if (fileurl === 'room_details.php') {
          window.location.href = window.location.href; 
        } else {
          window.location.href = window.location.pathname; 
        }
        break;

      case "account_inactive":
        alertMsg('danger', "Your account is inactive. Please contact support.");
        break;

      case "not_registered":
        alertMsg('danger', "User not found.");
        break;

      case "incorrect_pass":
        alertMsg('danger', "Incorrect password.");
        break;

      case "missing_input":
        alertMsg('danger', "Please fill all required fields.");
        break;

      default:
        alertMsg('danger', "⚠️ Unexpected response: " + cleanRes);
    }
  })
  .catch(err => {
    console.error("Login error:", err);
    alert("🚫 Network or server error.");
  });
});


document.getElementById('forgot-form').addEventListener('submit', function (e) {
  e.preventDefault();

  const form = e.target;
  const data = new FormData(form);

  // Check if new password and confirm password match
  const newPass = data.get("new_pass");
  const confirmPass = data.get("confirm_pass");

  if (newPass !== confirmPass) {
    alertMsg('error', "Passwords do not match.");
    return;
  }

  fetch('ajax/forgot_password.php', {
    method: 'POST',
    body: data
  })
  .then(res => res.text())
  .then(response => {
    console.log("🟡 Forgot Password response: -->" + response + "<--");

    const cleanRes = response.trim();

    switch (cleanRes) {
      case "password_changed":
        alertMsg('success', "Password changed successfully.");
        form.reset();

        const modal = bootstrap.Modal.getInstance(document.getElementById('forgotModal'));
        if (modal) modal.hide();
        break;

      case "not_registered":
        alertMsg('error', "User not found.");
        break;

      case "missing_input":
        alertMsg('error', "Please fill all fields.");
        break;

      default:
        alertMsg('error', "⚠️ Unexpected response: " + cleanRes);
    }
  })
  .catch(err => {
    console.error("Forgot password error:", err);
    alert("🚫 Network or server error.");
  });
});


function checkLoginToBook(status, room_id) {
  if (status) {
    window.location.href = 'confirm_booking.php?id=' + room_id;
  } else {
    alertMsg('error', 'Please login to book room!');
    // Or open login modal here
  }
}

setActive();
</script>

