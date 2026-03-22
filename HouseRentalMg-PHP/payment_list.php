<?php
session_start();
include("connection.php");

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Only allow owners
if (!isset($_SESSION['uname']) || !isset($_SESSION['ltype']) || $_SESSION['ltype'] !== 'owner') {
    echo "<script>alert('Access denied! Only owners can view payments.'); window.location='home.php';</script>";
    exit();
}

// ✅ Adjust column name here if needed (t.name or t.username etc.)

$query = "SELECT b.t_id, CONCAT(t.fname, ' ', t.lname) AS tenant_name, 
                 b.h_id, h.address AS house_address, b.price, b.payment_status, b.booking_date
          FROM booking b
          JOIN tenant t ON b.t_id = t.t_id
          JOIN house h ON b.h_id = h.id
          WHERE b.payment_status = 'Paid'
          ORDER BY b.booking_date DESC";

$result = mysqli_query($conn, $query) or die("SQL Error: " . mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Payment List</title>
  <meta charset="utf-8">
  <link rel="stylesheet" type="text/css" href="table.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
</head>
<body>
<div class="container">
  <h2>Paid Bookings</h2>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Tenant</th>
        <th>House</th>
        <th>Price</th>
        <th>Booking Date</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>";
              echo "<td>".$row['t_id']."</td>";
              echo "<td>".$row['h_id']."</td>";
              echo "<td>".$row['price']."</td>";
              echo "<td>".$row['booking_date']."</td>";
              echo "<td><span class='label label-success'>".$row['payment_status']."</span></td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='5'>No payments found</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>
