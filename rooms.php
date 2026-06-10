<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php require('inc/link.php'); ?>
<title><?php echo $settings_r['site_title']; ?> - ROOMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Room card hover */
#room-data .card:hover { transform: translateY(-5px); transition: 0.3s; }
/* Rating stars spacing */
.rating i { margin-right: 2px; }
/* Input styling */
.form-control { height: 42px; border: 1px solid black; }
/* Navbar filter headers */
.navbar h4 { font-size: 1.2rem; font-weight: 600; }
/* Filter section background */
.filter-section { background-color: #d3d3d3; }
/* Compact spacing */
.filter-section .form-label { font-size: 0.95rem; }
.filter-section input[type="checkbox"] { margin-right: 5px; }
</style>
</head>
<body>
<?php require('inc/header.php'); ?>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold h-font">OUR ROOMS</h2>
    <button class="btn btn-secondary" id="resetBtn">Reset Filters</button>
  </div>

  <div class="alert alert-danger" id="dateAlert" style="display:none;"></div>

  <div class="row">
    <!-- Sidebar Filters -->
    <div class="col-lg-3 col-md-12 mb-4 mb-lg-0 ps-4">
      <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow">
        <div class="container-fluid flex-lg-column align-items-stretch border rounded">
          <h4 class="mt-2">FILTERS</h4>
          <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#filterdropdown">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse flex-column align-items-stretch mt-2" id="filterdropdown">

            <!-- Check Availability -->
            <div class="border p-3 rounded mb-3 filter-section">
              <h6 class="mb-3" style="font-size:18px;">CHECK AVAILABILITY</h6>
              <label class="form-label">Check-in</label>
              <input type="date" id="checkin" class="form-control mb-3 shadow-none">
              <label class="form-label">Check-out</label>
              <input type="date" id="checkout" class="form-control shadow-none">
            </div>

            <!-- Facilities -->
            <div class="border p-3 rounded mb-3 filter-section">
              <h6 class="mb-3" style="font-size:18px;">FACILITIES</h6>
              <?php
              $facilities = mysqli_query($con,"SELECT * FROM facilities");
              while($f = mysqli_fetch_assoc($facilities)){
                  echo "<div class='mb-2'>
                          <input type='checkbox' class='form-check-input filter-check shadow-none' id='facility".$f['id']."' value='".$f['id']."'>
                          <label class='form-check-label' for='facility".$f['id']."'>".$f['name']."</label>
                        </div>";
              }
              ?>
            </div>

            <!-- Guests -->
            <div class="border p-3 rounded mb-3 filter-section">
              <h6 class="mb-3" style="font-size:18px;">GUESTS</h6>
              <div class="d-flex gap-2">
                <div class="flex-fill">
                  <label class="form-label">Adults</label>
                  <input type="number" id="adults" class="form-control shadow-none" min="0" placeholder="0">
                </div>
                <div class="flex-fill">
                  <label class="form-label">Children</label>
                  <input type="number" id="children" class="form-control shadow-none" min="0" placeholder="0">
                </div>
              </div>
            </div>

          </div>
        </div>
      </nav>
    </div>

    <!-- Room List -->
    <div class="col-lg-9 col-md-12" id="room-data">
      <!-- AJAX loaded rooms -->
    </div>

  </div>
</div>

<?php require('inc/footer.php'); ?>

<script>
function fetchRooms(){
    var checkin = document.getElementById('checkin').value;
    var checkout = document.getElementById('checkout').value;
    var adults = document.getElementById('adults').value;
    var children = document.getElementById('children').value;

    var facilities = [];
    document.querySelectorAll(".filter-check:checked").forEach(function(el){
        facilities.push(el.value);
    });

    var xhr = new XMLHttpRequest();
    xhr.open('POST','ajax/fetch_rooms.php',true);
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.onload = function(){
        try{
            var res = JSON.parse(xhr.responseText);
            if(res.status){
                var alertBox = document.getElementById('dateAlert');
                alertBox.style.display='block';
                alertBox.innerHTML = res.status;
                document.getElementById('room-data').innerHTML='';

                setTimeout(function(){
               alertBox.style.display = 'none';
                 }, 3000);
            } else {
                document.getElementById('room-data').innerHTML = res.html;
                document.getElementById('dateAlert').style.display='none';
            }
        } catch(e){
            document.getElementById('room-data').innerHTML = xhr.responseText;
        }
    };
    xhr.send('checkin='+encodeURIComponent(checkin)+'&checkout='+encodeURIComponent(checkout)+'&adults='+adults+'&children='+children+'&facilities='+facilities.join(','));
}

['adults','children','checkin','checkout'].forEach(id=>{
    document.getElementById(id).addEventListener('input', fetchRooms);
});
document.querySelectorAll(".filter-check").forEach(el=>{
    el.addEventListener('change', fetchRooms);
});
document.getElementById('resetBtn').onclick = function(){
    ['checkin','checkout','adults','children'].forEach(id=>document.getElementById(id).value='');
    document.querySelectorAll(".filter-check").forEach(el=>el.checked=false);
    fetchRooms();
};

// Initial load
fetchRooms();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>