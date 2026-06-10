<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <?php require('inc/link.php'); ?>
    <title><?php echo $settings_r['site_title'] ?> -FACILITIES</title>
    <style>
        :root {
            --teal: #008080;
        }
        .pop:hover {
            border-top-color: var(--teal)!important;
            transform: scale(1.03);
            transition: all 0.3s ;
        }
    </style>
   
</head>
<body>
    <?php require('inc/header.php'); ?>

    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center"><u>OUR FACILITIES</u></h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-3">
            Lorem ipsum dolor sit amet consectetur adipisicing elit.<br> 
            Laudantium delectus, quis nihil sint iure vel quo adipisci optio alias ipsa.
        </p>
    </div>

  <div class="container">
  <div class="row">
    <?php
    $res = selectAll('facilities');

    while ($row = mysqli_fetch_assoc($res)) {
      echo <<<data
<div class="col-lg-4 col-md-6 mb-5 px-4">
  <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
    <div class="d-flex align-items-center mb-2">
      <img src="image/facilities/$row[icon]" width="40px" alt="WiFi Icon">
      <h5 class="m-0 ms-3">$row[name]</h5>
    </div>
    <p>$row[description]</p>
  </div>
</div>
data;
    }
    ?>
  </div>
</div>  



    <?php require('inc/footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>
</html>