

<?php

//fronted purpose data
define('SITE_URL','http://127.0.0.1/hotel/');

define('ABOUT_IMG_PATH', SITE_URL.'image/about/');
define('CAROUSEL_IMG_PATH', SITE_URL.'image/carousel/');
define('FACILITIES_IMG_PATH', SITE_URL.'image/facilities/');
define('ROOMS_IMG_PATH', SITE_URL.'image/rooms/');

define('UPLOAD_IMAGE_PATH', $_SERVER['DOCUMENT_ROOT'].'/hotel/image/');
define('ABOUT_FOLDER','about/'); 
define('CAROUSEL_FOLDER','carousel/'); 
define('FACILITIES_FOLDER','facilities/'); 
define('ROOMS_FOLDER','rooms/'); 
define('USER_FOLDER','user/');

//sendgrid apy key
//define('SENDGRID_API_KEY',"");



function adminLogin()
{    session_start();
    if(!(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin']==true)){
     echo "
      <script>
         window.location.href='index.php';
      </script> ";
      exit;
    }
   // session_regenerate_id(true);
}




function redirect($url){
    echo "
      <script>
      window.location.href='$url';
      </script> ";
      exit;
  }  
    
    
  
//  function alert($type,$msg){
//     $bs_class =($type == "success") ? "alert-success"  : "alert-danger";
//     echo <<<ALERT
//     <div class="alert $bs_class alert-dismissible fade show custom-alert" role="alert">
//        <strong class="me-3">$msg</strong> 
//        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
//     </div>
// ALERT;
//    } 

function alert($type, $msg) {
    $bs_class = ($type == "success") ? "alert-success" : "alert-danger";
    echo <<<ALERT
    <style>
    .custom-alert {
        position: fixed;
        top: 70px;
        left: 80%;
        z-index: 1050;
        min-width: 200px;
        max-width: 250px;
    }
    </style>
    <div class="alert $bs_class alert-dismissible fade show custom-alert" role="alert" id="auto-dismiss">
        <strong class="me-2">$msg</strong> 
        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
    // Remove alert after 2 seconds
    setTimeout(function() {
        var alert = document.getElementById('auto-dismiss');
        if (alert) {
            alert.classList.remove('show');  // Bootstrap fade-out
            setTimeout(function() {
                alert.remove();  // Remove from DOM
            }, 300); // Wait for fade-out animation (300ms)
        }
    }, 2000);
    </script>
ALERT;
} 


function uploadImage($image, $folder) {
   $valid_mime = ['image/jpeg', 'image/png', 'image/webp'];
    $img_mime = $image['type'];

    if (!in_array($img_mime, $valid_mime)) {
        return 'inv_img'; // Invalid image mime or format
    } else if ($image['size'] / (1024 * 1024) > 2) {
        return 'inv_size'; // Invalid size greater than 2 MB
    } else {
        $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
        $rname = 'IMG_' . mt_rand(11111, 99999) . ".$ext";  //random_int(11111, 99999) is not available in PHP 7.4
        $image_path = UPLOAD_IMAGE_PATH . $folder . $rname;

        if (move_uploaded_file($image['tmp_name'], $image_path)) {
            return $rname;
        } else {
            return 'upd_failed';
        } 
    }
}


function deleteImage($image, $folder) {
    if(unlink(UPLOAD_IMAGE_PATH . $folder . $image)) {
        return true;
    } else {
        return false;
    }
}
   
      
function uploadSVGImage($image, $folder) {
    $valid_mime = ['image/svg+xml'];
    $img_mime = $image['type'];

    if (!in_array($img_mime, $valid_mime)) {
        return 'inv_img'; // Invalid image mime or format
    } else if ($image['size'] / (1024 * 1024) > 1) {
        return 'inv_size'; // Invalid size greater than 1 MB
    } else {
        $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
        $rname = 'IMG_' . mt_rand(11111, 99999) . ".$ext";  //random_int(11111, 99999) is not available in PHP 7.4
        $image_path = UPLOAD_IMAGE_PATH . $folder . $rname;

        if (move_uploaded_file($image['tmp_name'], $image_path)) {
            return $rname;
        } else {
            return 'upd_failed';
        } 
    }
}  
   
function uploadUserImage($image){
  $valid_mime = ['image/jpeg', 'image/png', 'image/webp'];
  $img_mime = $image['type'];
  if (!in_array($img_mime, $valid_mime)) {
    return 'inv_img'; // Invalid image mime or format
  } else {
    $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
    $rname = 'IMG_' . mt_rand(11111, 99999) . ".jpeg"; 
    $img_path = UPLOAD_IMAGE_PATH .USER_FOLDER.$rname;
    if($ext == 'png' || $ext == 'PNG'){
      $img = imagecreatefrompng($image['tmp_name']);
    } else if($ext == 'webp' || $ext == 'WEBP'){
      $img = imagecreatefromwebp($image['tmp_name']);
    } else{
      $img = imagecreatefromjpeg($image['tmp_name']);
    }

    
    if (imagejpeg($img, $img_path, 75)) {
      return $rname;
    } else {
      return 'upd_failed';
    }
  }
}



?> 