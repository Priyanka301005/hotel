<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../inc/db_config.php');
require('../inc/essentials.php');

adminLogin();

// Enable MySQLi error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (isset($_POST['add_room'])) {
    // Decode JSON features and facilities directly (no filteration)
    $features = json_decode($_POST['features']);
    $facilities = json_decode($_POST['facilities']);

    // Sanitize the rest of the form data
    $frm_data = filteration($_POST);
    $flag = 0;

    // Insert into room table
    $q1 = "INSERT INTO `room` (`name`, `area`, `price`, `quantity`, `adult`, `children`, `description`) VALUES (?,?,?,?,?,?,?)";
    $values = [
        $frm_data['name'],
        $frm_data['area'],
        $frm_data['price'],
        $frm_data['quantity'],
        $frm_data['adult'],
        $frm_data['children'],
        $frm_data['desc']
    ];

    if (insert($q1, $values, 'siiiiis')) {
        $flag = 1;
    }

    $room_id = mysqli_insert_id($con);

    // Insert into room_facilities
    if (!empty($facilities)) {
        $q2 = "INSERT INTO `room_facilities` (`room_id`, `facilities_id`) VALUES (?,?)";
        if ($stmt = mysqli_prepare($con, $q2)) {
            foreach ($facilities as $facility_id) {
                mysqli_stmt_bind_param($stmt, 'ii', $room_id, $facility_id);
                mysqli_stmt_execute($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $flag = 0;
            die('Query cannot be prepared - insert facilities');
        }
    }

    // Insert into room_features
    if (!empty($features)) {
        $q3 = "INSERT INTO `room_features` (`room_id`, `features_id`) VALUES (?,?)";
        if ($stmt = mysqli_prepare($con, $q3)) {
            foreach ($features as $feature_id) {
                mysqli_stmt_bind_param($stmt, 'ii', $room_id, $feature_id);
                mysqli_stmt_execute($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $flag = 0;
            die('Query cannot be prepared - insert features');
        }
    }

    echo $flag ? 1 : 0;
}

if (isset($_POST['get_all_rooms'])) {
    
    $res = select("SELECT * FROM `room` WHERE `removed` = ?",[0],'i');
    $i = 0;
    $data = "";

    if (mysqli_num_rows($res) == 0) {
        echo "<tr><td colspan='9' class='text-center'>No rooms found</td></tr>";
        exit;
    }

    while ($row = mysqli_fetch_assoc($res)) {
        $i++;

        // Default status
        if ($row['status'] == 1) {
        $status = "<button onclick=\"toggle_status({$row['id']}, 0)\" class='btn btn-dark btn-sm shadow-none'>Active</button>";
      } else {
     $status = "<button onclick=\"toggle_status({$row['id']}, 1)\" class='btn btn-warning btn-sm shadow-none'>Inactive</button>";
    }


         $data .= "
        <tr>
            <td>$i</td>
            <td>" . htmlspecialchars($row['name']) . "</td>
            <td>" . htmlspecialchars($row['area']) . " sq.ft</td>
            <td>
              <span class='badge rounded-pill bg-light text-dark'>
               Adult: $row[adult]
              </span><br>
              <span class='badge rounded-pill bg-light text-dark'>
               Children: $row[children]
              </span>   
            </td>
            <td>₹$row[price]</td>
            <td>$row[quantity]</td>
            <td>$status</td>
            <td>
                <button type='button'  onclick='edit_details($row[id])' class='btn btn-primary shadow-none btn-sm' data-bs-toggle='modal' data-bs-target='#edit-room'>
                           <i class='bi bi-pencil-square'></i>
                </button>
                 <button type='button'  onclick=\"room_images($row[id],'$row[name]')\" class='btn btn-info shadow-none btn-sm' data-bs-toggle='modal' data-bs-target='#room-images'>
                           <i class='bi bi-images'></i>
                </button>
                <button type='button'  onclick='remove_room($row[id])' class='btn btn-danger'>
                           <i class='bi bi-trash'></i>
                </button>
            </td>
          </tr>
    ";
    }

    echo $data;
}

if (isset($_POST['get_room'])) {
    $frm_data = filteration($_POST);

    $res1 = select("SELECT * FROM `room` WHERE `id`=?", [$frm_data['get_room']], 'i');
    $res2 = select("SELECT * FROM `room_features` WHERE `room_id`=?", [$frm_data['get_room']], 'i');
    $res3 = select("SELECT * FROM `room_facilities` WHERE `room_id`=?", [$frm_data['get_room']], 'i');

    $roomdata = mysqli_fetch_assoc($res1);
    $features = [];
    $facilities = [];

    if (mysqli_num_rows($res2) > 0) {
        while ($row = mysqli_fetch_assoc($res2)) {
            $features[] = $row['features_id'];
        }
    }

    if (mysqli_num_rows($res3) > 0) {
        while ($row = mysqli_fetch_assoc($res3)) {
            $facilities[] = $row['facilities_id'];
        }
    }

    $data = [
        "roomdata" => $roomdata,
        "features" => $features,
        "facilities" => $facilities
    ];

    echo json_encode($data);
}

if (isset($_POST['edit_room'])) {
    $features = json_decode(isset($_POST['features']) ? $_POST['features'] : '[]', true);
    $facilities = json_decode(isset($_POST['facilities']) ? $_POST['facilities'] : '[]', true);

    $frm_data = filteration($_POST);
    $room_id = $frm_data['room_id'];

    $flag = 1;

    // 1. Update main room table
    $q1 = "UPDATE `room` SET `name`=?, `area`=?, `price`=?, `quantity`=?, `adult`=?, `children`=?, `description`=? WHERE `id`=?";
    $values = [
        $frm_data['name'],
        $frm_data['area'],
        $frm_data['price'],
        $frm_data['quantity'],
        $frm_data['adult'],
        $frm_data['children'],
        $frm_data['desc'],
        $room_id
    ];

    if (!update($q1, $values, 'siiiiisi')) {
        $flag = 0;
    }

    // 2. Delete existing features & facilities
    if (
        !delete("DELETE FROM `room_features` WHERE `room_id`=?", [$room_id], 'i') ||
        !delete("DELETE FROM `room_facilities` WHERE `room_id`=?", [$room_id], 'i')
    ) {
        $flag = 0;
    }

    // 3. Insert facilities
    if (!empty($facilities) && is_array($facilities)) {
        $q2 = "INSERT INTO `room_facilities` (`room_id`, `facilities_id`) VALUES (?,?)";
        if ($stmt = mysqli_prepare($con, $q2)) {
            foreach ($facilities as $facility_id) {
                mysqli_stmt_bind_param($stmt, 'ii', $room_id, $facility_id);
                if (!mysqli_stmt_execute($stmt)) {
                    $flag = 0;
                    error_log("Failed to insert facility: $facility_id for room: $room_id");
                }
            }
            mysqli_stmt_close($stmt);
        } else {
            $flag = 0;
        }
    }

    // 4. Insert features
    if (!empty($features) && is_array($features)) {
        $q3 = "INSERT INTO `room_features` (`room_id`, `features_id`) VALUES (?,?)";
        if ($stmt = mysqli_prepare($con, $q3)) {
            foreach ($features as $feature_id) {
                mysqli_stmt_bind_param($stmt, 'ii', $room_id, $feature_id);
                if (!mysqli_stmt_execute($stmt)) {
                    $flag = 0;
                    error_log("Failed to insert feature: $feature_id for room: $room_id");
                }
            }
            mysqli_stmt_close($stmt);
        } else {
            $flag = 0;
        }
    }

    echo $flag ? 1 : 0;

}


if (isset($_POST['toggle_status'])) {
    $frm_data = filteration($_POST);

    $q = "UPDATE `room` SET `status`=? WHERE `id`=?";
    $values = [$frm_data['val'], $frm_data['toggle_status']];

    if (update($q, $values, 'ii')) {
        echo 1;
    } else {
        echo 0;
    }
}


if(isset($_POST['add_image']))
{
    $frm_data = filteration($_POST);

   $img_r =  uploadImage($_FILES['image'],ROOMS_FOLDER);

   if($img_r == 'inv_img'){
     echo $img_r;
   }
   else if( $img_r == 'inv_size'){
     echo $img_r;
   }
   else if($img_r == 'upd_failed')
   {
     echo $img_r;
   }
   else
   {
     $q = "INSERT INTO `room_images`(`room_id`, `image`) VALUES (?,?)";
     $values = [$frm_data['room_id'],$img_r];
     $res = insert($q,$values,'is');
     echo $res;

   }
}



if(isset($_POST['get_room_images']))
{
    $frm_data = filteration($_POST);
    $res = select("SELECT * FROM room_images WHERE room_id=?", [$frm_data['get_room_images']], 'i');

    $path = ROOMS_IMG_PATH;

    while($row = mysqli_fetch_assoc($res))
    {
        if($row['thumb'] == 1){
            $thumb_btn = "<i class='bi bi-check-lg text-light bg-success px-2 py-1 rounded fs-5'></i>";
        } else {
            $thumb_btn = "<button onclick='thumb_image({$row['sr_no']}, {$row['room_id']})' class='btn btn-secondary shadow-none'>
                            <i class='bi bi-check-lg'></i>
                          </button>";
        }

        echo <<<data
        <tr class='align-middle'>
            <td><img src='{$path}{$row['image']}' class='img-fluid'></td>
            <td>$thumb_btn</td>
            <td>
                <button onclick='rem_image({$row['sr_no']}, {$row['room_id']})' class='btn btn-danger shadow-none'>
                    <i class='bi bi-trash'></i>
                </button>
            </td>
        </tr>
data;
    }
}

if(isset($_POST['rem_image'])) {
    $frm_data = filteration($_POST);
    $values = [$frm_data['rem_image'], $frm_data['room_id']];
    
    $pre_q = "SELECT * FROM `room_images` WHERE `sr_no`=? AND `room_id`=?";

    $res = select($pre_q, $values, 'ii');
    $img = mysqli_fetch_assoc($res);
   
    if(deleteImage($img['image'],ROOMS_FOLDER))
     {
        $q = "DELETE FROM `room_images` WHERE `sr_no`=? AND `room_id`=?";
        $res = delete($q, $values, 'ii');
        echo $res;
        
    }
    else
    {
        echo 0;
    }
}

if(isset($_POST['thumb_image'])) {
    $frm_data = filteration($_POST);
    
    
    $pre_q = "UPDATE `room_images` SET `thumb`=? WHERE  `room_id`=?";
    $pre_v = [0, $frm_data['room_id']];
    $pre_res = update($pre_q, $pre_v, 'ii');

     
    $q = "UPDATE `room_images` SET `thumb`=? WHERE `sr_no`=? AND `room_id`=?";
    $v = [1, $frm_data['image_id'], $frm_data['room_id']];
    $res = update($q, $v, 'iii');
    
    echo $res;
    
}

if(isset($_POST['remove_room'])){

     $frm_data = filteration($_POST);

     $res1 = select("SELECT * FROM `room_images` WHERE `room_id`=?", [$frm_data['room_id']], 'i');

     while($row = mysqli_fetch_assoc($res1)) {
         deleteImage($row['image'], ROOMS_FOLDER);
     }

     $res2 = delete("DELETE FROM `room_images` WHERE `room_id`=?", [$frm_data['room_id']], 'i');
     $res3 = delete("DELETE FROM `room_features` WHERE `room_id`=?", [$frm_data['room_id']], 'i');
     $res4 = delete("DELETE FROM `room_facilities` WHERE `room_id`=?", [$frm_data['room_id']], 'i');
     $res5 = update("UPDATE `room` SET `removed`= ? WHERE `id`=?", [1,$frm_data['room_id']], 'ii');


     if($res2 || $res3 || $res4 || $res5) {
        echo 1;
     } else {
         echo 0;
     }
}

