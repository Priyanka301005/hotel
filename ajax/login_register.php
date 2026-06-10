<?php
require('../admin/inc/db_config.php');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Hide errors from user
ini_set('display_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', '../php_error.log');

// 1. Check required fields
$fields = ['name', 'email', 'phonenum', 'address', 'pincode', 'dob', 'pass', 'cpass'];
foreach ($fields as $field) {
    if (empty($_POST[$field])) {
        exit("Missing: $field");
    }
}

// 2. Sanitize input
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phonenum']);
$address = trim($_POST['address']);
$pincode = trim($_POST['pincode']);
$dob = $_POST['dob'];
$pass = $_POST['pass'];
$cpass = $_POST['cpass'];

// 3. Check if passwords match
if ($pass !== $cpass) {
    exit("pass_mismatch");
}

// 4. Validate phone number (must be 10 digits)
if (!preg_match('/^\d{10}$/', $phone)) {
    exit("invalid_phone");
}

// 5. Check if email already exists
$stmt = $con->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    exit("email_already");
}
$stmt->close();

// 6. Check if phone already exists
$stmt = $con->prepare("SELECT id FROM users WHERE phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    exit("phone_already");
}
$stmt->close();

// 7. Handle profile image (optional)
$img_path = '';
if (isset($_FILES['profile']) && $_FILES['profile']['error'] === 0) {
    $ext = strtolower(pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed)) {
        exit("inv_img");
    }

    $upload_folder = '../image/user/';
    if (!is_dir($upload_folder)) {
        mkdir($upload_folder, 0755, true);
    }

    $img_name = uniqid("IMG_", true) . '.' . $ext;
    $img_path = 'image/user/' . $img_name;
    $destination = $upload_folder . $img_name;

    if (!move_uploaded_file($_FILES['profile']['tmp_name'], $destination)) {
        exit("upd_failed");
    }
}

// 8. Encrypt password
$salt = '$2y$10$' . substr(md5(uniqid(mt_rand(), true)), 0, 22);
$hash_pass = crypt($pass, $salt);

// 9. Insert into database (status will default to 1)
try {
    $stmt = $con->prepare("INSERT INTO users (name, email, phone, address, pincode, dob, password, profile) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $email, $phone, $address, $pincode, $dob, $hash_pass, $img_path);
    $stmt->execute();
    echo "success";
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    error_log("DB Insert Error: " . $e->getMessage());
    echo "ins_failed";
}
?>