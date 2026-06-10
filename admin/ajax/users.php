<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (isset($_POST['get_users'])) {
    $res = selectAll('users');
    $i = 0;

  

    $data = "";

    if (mysqli_num_rows($res) == 0) {
        echo "<tr><td colspan='9' class='text-center'>No users found</td></tr>";
        exit;
    }

    while ($row = mysqli_fetch_assoc($res)) {
        $i++;

        $del_btn = "<button type='button' onclick='remove_users($row[id])' class='btn btn-danger'>
                        <i class='bi bi-trash'></i>
                    </button>";

        $status = ($row['status']) ?
            "<button onclick=\"toggle_status({$row['id']}, 0)\" class='btn btn-dark btn-sm shadow-none'>Active</button>" :
            "<button onclick=\"toggle_status({$row['id']}, 1)\" class='btn btn-danger btn-sm shadow-none'>Inactive</button>";

        $date = date('d-m-Y', strtotime($row['created_at']));

        
       

        $data .= "
          <tr>
             <td>{$i}</td>
             <td>
                {$row['name']}
             </td>
             <td>{$row['email']}</td>
             <td>{$row['phone']}</td>
             <td>{$row['address']} | {$row['pincode']}</td>
             <td>{$row['dob']}</td>
             <td>{$status}</td>
             <td>{$date}</td>
             <td>{$del_btn}</td>
          </tr>
        ";
    }

    echo $data;
}

if (isset($_POST['toggle_status'])) {
    $frm_data = filteration($_POST);

    $q = "UPDATE `users` SET `status`=? WHERE `id`=?";
    $values = [$frm_data['val'], $frm_data['toggle_status']];

    if (update($q, $values, 'ii')) {
        echo 1;
    } else {
        echo 0;
    }
}


if (isset($_POST['remove_user'])) {

    $frm_data = filteration($_POST);

    // Rename 'room_id' to 'user_id' to match meaning
    $res = delete("DELETE FROM `users` WHERE `id`=?", [$frm_data['user_id']], 'i');

    echo $res ? 1 : 0;
}

if (isset($_POST['search_user'])) {
    $frm_data = filteration($_POST);

    $q = "SELECT * FROM `users` WHERE `name` LIKE ?";
    $res = select($q, ["%{$frm_data['search_user']}%"], 's');  // fixed index key


   
    $i = 0;
    $data = "";

    if (mysqli_num_rows($res) == 0) {
        echo "<tr><td colspan='9' class='text-center'>No users found</td></tr>";
        exit;
    }

    while ($row = mysqli_fetch_assoc($res)) {
        $i++;

        $del_btn = "<button type='button' onclick='remove_users({$row['id']})' class='btn btn-danger'>
                        <i class='bi bi-trash'></i>
                    </button>";

        if ($row['status']) {
            $status = "<button onclick=\"toggle_status({$row['id']}, 0)\" class='btn btn-dark btn-sm shadow-none'>Active</button>";
        } else {
            $status = "<button onclick=\"toggle_status({$row['id']}, 1)\" class='btn btn-danger btn-sm shadow-none'>Inactive</button>";
        }

        $date = (!empty($row['created_at']) && strtotime($row['created_at']) !== false)
            ? date('d-m-Y', strtotime($row['created_at']))
            : 'N/A';

        $data .= "
          <tr>
             <td>{$i}</td>
             <td>
              
               {$row['name']}
             </td>
             <td>{$row['email']}</td>
             <td>{$row['phone']}</td>
             <td>{$row['address']} | {$row['pincode']}</td>
             <td>{$row['dob']}</td>
             <td>{$status}</td>
             <td>{$date}</td>
             <td>{$del_btn}</td>
          </tr>
        ";
    }

    echo $data;
}

