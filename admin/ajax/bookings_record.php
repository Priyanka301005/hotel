<?php
ob_start();
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

if(isset($_POST['get_bookings'])){

    $frm_data = filteration($_POST);
    $limit = 2; // records per page
    $page = isset($frm_data['page']) ? (int)$frm_data['page'] : 1;
    $start = ($page - 1) * $limit;

    // --- search filter ---
    $search_sql = '';
    if(!empty($frm_data['search'])){
        $search = $frm_data['search'];
        $search_sql = " AND (u.name LIKE '%$search%' 
                          OR r.name LIKE '%$search%' 
                          OR u.phone LIKE '%$search%')";
    }

    // --- main query ---
    $query = "SELECT b.*, 
                     r.name AS room_name, 
                     r.price AS room_price, 
                     u.name AS user_name, 
                     u.phone AS user_phone
              FROM booking b
              JOIN room r ON b.room_id = r.id
              JOIN users u ON b.user_id = u.id
              WHERE (b.status = 'completed' 
                     OR (b.status ='cancelled' AND b.refund = '1') 
                     OR b.status = 'confirmed') 
              $search_sql
              ORDER BY b.id DESC";

    $res = mysqli_query($con, $query);
    $total_rows = mysqli_num_rows($res);

    if($total_rows == 0){
        echo json_encode([
            "table_data" => "<tr><td colspan='6' class='text-center'>No Data Found</td></tr>", 
            "pagination" => ''
        ]);
        exit;
    }

    // --- with limit ---
    $limit_res = mysqli_query($con, $query." LIMIT $start, $limit");

    $table_data = '';
    $i = $start;

    while($row = mysqli_fetch_assoc($limit_res)){
        $i++;
        $date = date('d-m-Y', strtotime($row['created_at']));
        $status_class = ($row['status'] == 'completed') ? 'bg-success' : 
                        (($row['status'] == 'cancelled') ? 'bg-danger' : 'bg-primary');

        $table_data .= "
        <tr>
            <td>$i</td>
            <td>
                <b>Booking ID:</b> <span class='badge bg-primary'>{$row['id']}</span><br>
                <b>Name:</b> {$row['user_name']}<br>
                <b>Phone:</b> {$row['user_phone']}
            </td>
            <td>
                <b>Room:</b> {$row['room_name']}<br>
                <b>Price:</b> ₹{$row['room_price']}
            </td>
            <td>
                <b>Amount:</b> ₹{$row['total_price']}<br>
                <b>Date:</b> $date
            </td>
            <td><span class='badge $status_class'>".strtoupper($row['status'])."</span></td>
            <td>
                <button onclick='download({$row['id']},\"cancel\")' 
                        class='btn btn-success shadow-none btn-sm'>
                       <i class='bi bi-file-arrow-down-fill'></i>
                </button>
            </td>
        </tr>";
    }

    // --- pagination ---
    $pagination = '';
    if($total_rows > $limit) {  
        $total_pages = ceil($total_rows / $limit);

        if($page!=1){
         $pagination .= "<li class='page-item'>
                            <button onclick='change_page(1)' class='page-link shadow-none'>First</button>
                        </li>";  

       }

        $disabled = ($page == 1) ? "disabled" : "";
        $prev = $page - 1;
        $pagination .= "<li class='page-item $disabled'>
                            <button onclick='change_page($prev)' class='page-link shadow-none'>Prev</button>
                        </li>";  

        $disabled = ($page == $total_pages) ? "disabled" : "";
        $next = $page + 1;
        $pagination .= "<li class='page-item $disabled'>
                            <button onclick='change_page($next)' class='page-link shadow-none'>Next</button>
                        </li>";  

        
       if($page!=$total_pages){
         $pagination .= "<li class='page-item'>
                            <button onclick='change_page($total_pages)' class='page-link shadow-none'>Last</button>
                        </li>";  

       }
    }

    echo json_encode(["table_data"=>$table_data, "pagination"=>$pagination]);
}
?>