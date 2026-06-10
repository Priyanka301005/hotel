<?php
require('admin/inc/essentials.php');
require('admin/inc/db_config.php');



// CHANGE THIS LINE: from 'gen_pdfs' to 'gen_pdf'
if(isset($_GET['gen_pdf']) && isset($_GET['id'])) {
    $frm_data = filteration($_GET);

    $query = "SELECT b.*, 
                     u.email,
                     r.name AS room_name, 
                     r.price AS room_price, 
                     u.name AS user_name, 
                     u.phone AS user_phone,
                     u.address
              FROM booking b
              JOIN room r ON b.room_id = r.id
              JOIN users u ON b.user_id = u.id
              WHERE (b.status IN ('completed','confirmed') 
                     OR (b.status='cancelled' AND b.refund='1')) 
                AND b.id = '$frm_data[id]'";

    $res = mysqli_query($con, $query);
    if(!$res || mysqli_num_rows($res) == 0) die("Booking not found");

    $row = mysqli_fetch_assoc($res);

    $date     = date('d-m-Y', strtotime($row['created_at']));
    $checkin  = date('d-m-Y', strtotime($row['checkin']));
    $checkout = date('d-m-Y', strtotime($row['checkout']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Receipt - <?php echo $row['id']; ?></title>
    <style>
        /* Your existing CSS styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 15px;
            color: #333;
            background-color: #fff;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #4a6fc7;
            padding-bottom: 10px;
        }
        .header h2 {
            color: #4a6fc7;
            margin: 0;
            font-size: 24px;
        }
        .receipt-details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .receipt-details td {
            padding: 8px 10px;
            border: 1px solid #ddd;
        }
        .receipt-details tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .highlight {
            font-weight: bold;
            color: #4a6fc7;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 0.9em;
            color: #777;
        }
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            .container {
                padding: 15px;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>BOOKING RECEIPT</h2>
        </div>
        
        <table class="receipt-details">
            <tr>
                <td><span class="highlight">Booking ID:</span> <?php echo $row['id']; ?></td>
                <td><span class="highlight">Date:</span> <?php echo $date; ?></td>
            </tr>
            <tr>
                <td><span class="highlight">Status:</span> <?php echo ucfirst($row['status']); ?></td>
                <td><span class="highlight">Amount:</span> ₹<?php echo $row['total_price']; ?></td>
            </tr>
            <tr>
                <td><span class="highlight">Name:</span> <?php echo $row['user_name']; ?></td>
                <td><span class="highlight">Email:</span> <?php echo $row['email']; ?></td>
            </tr>
            <tr>
                <td><span class="highlight">Phone:</span> <?php echo $row['user_phone']; ?></td>
                <td><span class="highlight">Address:</span> <?php echo $row['address']; ?></td>
            </tr>
            <tr>
                <td><span class="highlight">Room:</span> <?php echo $row['room_name']; ?></td>
                <td><span class="highlight">Cost:</span> ₹<?php echo $row['room_price']; ?> per night</td>
            </tr>
            <tr>
                <td><span class="highlight">Check-in:</span> <?php echo $checkin; ?></td>
                <td><span class="highlight">Check-out:</span> <?php echo $checkout; ?></td>
            </tr>
        </table>
        
        <div class="footer">
            <p>Thank you for your booking!</p>
        </div>
    </div>
    
    <script>
        // Auto-trigger print dialog when page loads
        window.onload = function() {
            window.print();
            
            // Optionally close the window after printing (user can cancel if needed)
            setTimeout(function() {
                window.close();
            }, 500);
        };
        
        // Also trigger print if the user returns from print dialog
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>
<?php
    exit;
} else {
    // Add better error handling
    if (isset($_GET['gen_pdfs'])) {
        die("Invalid parameter. Please use 'gen_pdf' instead of 'gen_pdfs'");
    } else {
        die("Invalid Request. Missing parameters.");
    }
}
?>