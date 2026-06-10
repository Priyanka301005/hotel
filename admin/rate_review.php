<?php
require('inc/essentials.php');
require('inc/db_config.php');
adminLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - Ratings & Reviews</title>
  <?php require('inc/link.php');?>
</head>
<body class="bg-light">

<?php require('inc/header.php');?>

<div class="container-fluid">
  <div class="row">
    <div class="col-lg-10 ms-auto overflow-hidden" id="main-content">
      <h3 class="mb-4">RATINGS & REVIEWS</h3>

<?php
// ---------- Mark as seen ----------
if(isset($_GET['seen'])){
    $frm_data = filteration($_GET);
    if($frm_data['seen'] == 'all'){
        $q = "UPDATE rating_review SET seen = ?";
        $values = [1];
        if(update($q, $values, 'i'))
            alert('success', 'Marked all as read');
        else
            alert('error', 'Operation failed');
    } else {
        $q = "UPDATE rating_review SET seen = 1 WHERE id = ?";
        $values = [$frm_data['seen']];
        if(update($q, $values, 'i'))
            alert('success', 'Marked as read');
        else
            alert('error', 'Operation failed');
    }
}

// ---------- Delete ----------
if(isset($_GET['del'])){
    $frm_data = filteration($_GET);
    if($frm_data['del'] == 'all'){
        $q = "DELETE FROM rating_review";
        if(mysqli_query($con, $q))
            alert('success', 'All data deleted!');
        else
            alert('error', 'Operation failed!');
    } else {
        $q = "DELETE FROM rating_review WHERE id = ?";
        $values = [$frm_data['del']];
        if(delete($q, $values, 'i'))
            alert('success', 'Data deleted!');
        else
            alert('error', 'Operation failed!');
    }
}
?>

<div class="card border-0 shadow mb-4">
  <div class="card-body">

    <div class="text-end mb-4">
      <a href="?seen=all" class="btn btn-dark rounded-pill shadow-none btn-sm">
        <i class="bi bi-check-all"></i> Mark all read
      </a>
      <a href="?del=all" class="btn btn-danger rounded-pill shadow-none btn-sm">
        <i class="bi bi-trash"></i> Delete all
      </a>
    </div>

    <div class="table-responsive-md">
      <table class="table table-hover border">
        <thead>
          <tr class="bg-dark text-light">
            <th>#</th>
            <th>Room Name</th>
            <th>User Name</th>
            <th>Rating</th>
            <th width="30%">Review</th>
            <th>Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
<?php
$q = "SELECT rr.*, uc.name AS uname, r.name AS rname 
      FROM rating_review rr
      INNER JOIN users uc ON rr.user_id = uc.id
      INNER JOIN room r ON rr.room_id = r.id
      ORDER BY rr.id DESC";

$data = mysqli_query($con, $q);
$i = 1;

if($data){
    while($row = mysqli_fetch_assoc($data)){
        $date = date("d-m-Y", strtotime($row['created_at']));

        $seen = '';
        if($row['seen'] != 1){
            $seen = "<a href='?seen={$row['id']}' class='btn btn-sm rounded-pill btn-primary'>Mark as read</a><br>";
        }

        $seen .= "<a href='?del={$row['id']}' class='btn btn-sm rounded-pill btn-danger mt-2'>Delete</a>";

        echo <<<row
<tr>
  <td>$i</td>
  <td>{$row['rname']}</td>
  <td>{$row['uname']}</td>
  <td>{$row['rating']}</td>
  <td>{$row['review']}</td>
  <td>$date</td>
  <td>{$seen}</td>
</tr>
row;
        $i++;
    }
} else {
    echo "<tr><td colspan='7' class='text-center'>No reviews found!</td></tr>";
}
?>
        </tbody>
      </table>
    </div>

  </div>
</div>

</div>
</div>
</div>

<?php require('inc/script.php');?>
</body>
</html>