<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <?php require('inc/link.php');?>
   
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
     <title><?php echo $settings_r['site_title'] ?>-HOME</title>
    

</head>
<body>
<?php require('inc/header.php');?>


<!-- Swiper Section -->
<div class="container-fluid">
    <div class="swiper-container">
        <div class="swiper-wrapper">

        <?php  
        $res = selectAll('carousel');
        while ($row = mysqli_fetch_assoc($res)) {

            echo <<<data
<div class="swiper-slide">
    <img src="image/carousel/$row[image]" alt="Slide">
</div>
data;
        }
        ?>

        </div>

        <!-- Pagination and Navigation Controls -->
        <div class="swiper-pagination"></div>
        
    </div>
</div>




 <!--  our Rooms-->
<h2 class="text-center fw-bold mt-5 pt-4 h-font">OUR ROOMS</h2>
<section class="container">
  <div class="row">
    <?php
      $room_res = select(
        "SELECT * FROM room WHERE status=? AND removed=? ORDER BY id DESC LIMIT 3",
        [1, 0], 'ii'
      );

      while ($room = mysqli_fetch_assoc($room_res)) {
        // features
        $fea_q = mysqli_query($con, "SELECT f.name FROM features f
          JOIN room_features rf ON f.id=rf.features_id
          WHERE rf.room_id='{$room['id']}'");
        $features = '';
        while ($f = mysqli_fetch_assoc($fea_q)) {
          $features .= "<span class='badge bg-light text-dark me-1 mb-1'>{$f['name']}</span>";
        }

        // facilities
        $fac_q = mysqli_query($con, "SELECT f.name FROM facilities f
          JOIN room_facilities rf ON f.id=rf.facilities_id
          WHERE rf.room_id='{$room['id']}'");
        $facilities = '';
        while ($f = mysqli_fetch_assoc($fac_q)) {
          $facilities .= "<span class='badge bg-light text-dark me-1 mb-1'>{$f['name']}</span>";
        }

        // thumbnail
       $thumb = 'image/rooms/thumbnail.jpeg';

       $tq = mysqli_query($con, "SELECT image FROM room_images WHERE room_id = '{$room['id']}' AND thumb = '1'");
     if (mysqli_num_rows($tq)) {
      $tr = mysqli_fetch_assoc($tq);
     $thumb = 'image/rooms/' . $tr['image'];
   }

           $book_btn = "";
if (!$settings_r['shutdown']) {
    $login = 0;

    if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
        $login = 1;
    }

    $rating_q = "SElECT AVG(rating) AS avg_rating FROM rating_review WHERE room_id = '{$room['id']}' ORDER BY id DESC LIMIT 20";
    $rating_res = mysqli_query($con, $rating_q);
    $rating_fetch = mysqli_fetch_assoc($rating_res);

    $rating_data = "";
    if($rating_fetch['avg_rating'] != NULL){
       $rating_data = " <div class='rating mb-3'>
                <h6 class='mb-1'>Rating</h6>
                <span class='badge rounded-pill bg-light'>";
                for($i = 0; $i< $rating_fetch['avg_rating']; $i++){
                    $rating_data .= " <i class='bi bi-star-fill text-warning'></i>";
                }
                
                $rating_data .= "</span>
              </div>";
    } 

    $book_btn = "<button onclick='checkLoginToBook($login,{$room['id']})' class='btn btn-sm btn-success shadow-none'>Book Now</button>";
}
        echo "
        <div class='col-lg-4 col-md-6 my-3'>
          <div class='card border-0 shadow' style='max-width: 350px; margin:auto;'>
            <img src='$thumb' class='card-img-top' alt='Room image'>
            <div class='card-body'style='background-color: #d3d3d3;'>

              <h5>{$room['name']}</h5>
              <h6 class='mb-4'>₹{$room['price']} per night</h6>

              <div class='mb-3'>
                <h6>Features</h6>
                $features
              </div>

              <div class='mb-3'>
                <h6>Facilities</h6>
                $facilities
              </div>

              <div class='mb-3'>
                <h6>Guests</h6>
                <span class='badge bg-light text-dark me-1'>{$room['adult']} Adults</span>
                <span class='badge bg-light text-dark'>{$room['children']} Children</span>
              </div>

              $rating_data  

              <div class='d-flex justify-content-evenly mb-2'>
                $book_btn
                <a href='room_details.php?id={$room['id']}' class='btn btn-sm btn-outline-dark shadow-none'>More Details</a>
              </div>

            </div>
          </div>
        </div>";
      }
    ?>
    <div class="col-12 text-center mt-4">
      <a href="rooms.php" class="btn btn-outline-dark shadow-none fw-bold">More Rooms >>></a>
    </div>
  </div>
</section>
  
  

    

    

<!-- our facilities-->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR FACILITIES</h2>

<div class="container">
  <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
    <?php
      $res = mysqli_query($con, "SELECT * FROM facilities ORDER BY id DESC LIMIT 5");

      while ($row = mysqli_fetch_assoc($res)) {
        echo <<<data
<div class="col-lg-2 col-md-2 text-center rounded shadow py-4 my-3" style="background-color:#9ABFDA;">
  <img src="image/facilities/$row[icon]" width="60px" alt="">
  <h5 class="mt-3">$row[name]</h5>
</div>
data;
      }
    ?>

    <div class="col-lg-12 text-center mt-5">
      <a href="facilities.php" class="btn btn-outline-dark fw-bold shadow-none rounded">More Facilities >>></a>
    </div>
  </div>
</div>


<!-- Testimonials-->  
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">TESTIMONIALS</h2>

<div class="container mt-5">
    <div class="swiper swiper-testimonials">
        <div class="swiper-wrapper mb-5">

            <?php
            $review_q = "SELECT rr.*, uc.name AS uname, r.name AS rname 
                         FROM rating_review rr
                         INNER JOIN users uc ON rr.user_id = uc.id
                         INNER JOIN room r ON rr.room_id = r.id
                         ORDER BY rr.id DESC LIMIT 6";

            $review_res = mysqli_query($con, $review_q);

            if(mysqli_num_rows($review_res) == 0){
                echo '<p class="text-center">No reviews yet!</p>';
            } else {
                while($row = mysqli_fetch_assoc($review_res)){
                    $stars = "";
                    for($i=0; $i<$row['rating']; $i++){
                        $stars .= " <i class='bi bi-star-fill text-warning'></i>";
                    }
                     for($i=$row['rating']; $i<5; $i++){ 
                $stars .= " <i class='bi bi-star text-muted'></i>"; // empty stars
            }

                    echo <<<slide
                    <div class="swiper-slide" style="background-color: #f8f9fa; padding: 20px; border-radius: 10px;">
                        <div class="profile d-flex align-items-center mb-3">
                            <img src="image/side/s1.jpg" style="width: 50px; height: 50px; border-radius: 50%;">
                            <h6 class="m-0 ms-2">{$row['uname']}</h6>
                        </div>
                        <p>{$row['review']}</p>
                        <div class="rating">{$stars}</div>
                    </div>
slide;
                }
            }
            ?>

        </div>
        <!-- Pagination -->
        <div class="swiper-pagination"></div>
    </div>

    <div class="col-lg-12 text-center mt-5">
        <a href="about.php" class="btn btn-outline-dark rounded fw-bold shadow-none">Know More >>></a>
    </div>
</div>

   




    

 <!--Reach us--> 



 <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">REACH US</h2>
<div class="container">
    <div class="row">
        <div class="col-lg-8  col-md-8 p-4 mb-lg-0 mb-3 bg-lightgray rounded">
        <iframe  class="w-100 rounded" height="320"  src="<?php echo $contact_r['iframe'] ?>"    loading="lazy" ></iframe>
    </div>
        <div class="col-lg-4 col-md-4">
          <div class="bg-lightgray p-4 rounded mb-4">
            <h5>
                Call Us
            </h5>
            <a href="tel: +<?php echo $contact_r['pn1']?>" class="d-line-block mb-2 text-decoration-none text-dark">
                <i class="bi bi-telephone-fill"></i>+<?php echo $contact_r['pn1'] ?></a>
            <br>

          <?php
          if($contact_r['pn2']!='')
          {
          echo <<<data
 <a href="tel:+$contact_r[pn2]" class="d-line-block mb-2 text-decoration-none text-dark">
            <i class="bi bi-telephone-fill"></i>+$contact_r[pn2]</a>
data;
}
?>


            
          </div>
          <div class="bg-lightgray p-4 rounded mb-4">
            <h5>
                Follow Us
            </h5>

           <?php 
if ($contact_r['tw'] != '') {   
    echo <<<data
<a href="$contact_r[tw]" class="d-line-block mb-3">
    <span class="badge text-dark fs-6 p-2">
        <i class="bi bi-twitter me-1"></i>Twitter
    </span>
</a>
<br>
data;
}
?>

            <a href="<?php echo $contact_r['fb'] ?>"  class="d-line-block mb-3">
                <span class="badge  text-dark fs-6 p-2">
                  <i class="bi bi-facebook me-1"></i>Fackbook <br>
                </span>
            </a>      
            <br>

            <a href="<?php echo $contact_r['insta'] ?>"  class="d-line-block">
                <span class="badge  text-dark fs-6 p-2">
                  <i class="bi bi-instagram me-1"></i>Instaagram <br>
                </span>
            </a>      
            <br>


          </div>
        </div>
    </div>
</div>


<!--container-->

    

<?php require('inc/footer.php'); ?>


 </body>
</html>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>





<script>
    var swiper = new Swiper(".swiper-container", {
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
       
    });
    var swiper = new Swiper(".swiper-testimonials", {
        effect: "coverflow",
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: "auto",
        slidesPerView: "3",
        loop:true,
        
        coverflowEffect: {
            rotate: 50,
            stretch: 0,
            depth: 100,
            modifier: 1,
            slideShadows: false,
        },
        pagination: {
            el: ".swiper-pagination",
        },
        breakpoints: {
            320: { slidesPerView: 1 },
            640: { slidesPerView: 1 },
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        },
    });
</script>

   
