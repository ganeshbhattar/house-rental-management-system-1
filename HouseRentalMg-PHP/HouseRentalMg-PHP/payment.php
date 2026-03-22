<?php
include("connection.php");
session_start();

// Ensure only logged-in users can access
if (!isset($_SESSION['ltype']) || $_SESSION['ltype'] !== 'tenant') {
    die("<script>alert('Only tenants can make payments!'); window.location.href='booking.php';</script>");
}

// Check if booking identifiers are passed
if ((!isset($_GET['t_id']) || !isset($_GET['h_id'])) && !isset($_POST['t_id'])) {
    die("Invalid Request");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $t_id = $_POST['t_id'];
    $h_id = $_POST['h_id'];

    // Dummy payment success (just updating status)
    $query = "UPDATE booking SET payment_status='Paid' WHERE t_id='$t_id' AND h_id='$h_id'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Payment Successful!'); window.location.href='booking.php';</script>";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
} else {
    $t_id = $_GET['t_id'];
    $h_id = $_GET['h_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Payment - House Rental</title>
  <meta charset="utf-8">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
</head>
<body>
<div class="container" style="margin-top:50px; max-width:600px;">
    <h2 class="text-center">Payment Page</h2>
    <form method="POST" action="">
        <input type="hidden" name="t_id" value="<?php echo htmlspecialchars($t_id); ?>">
        <input type="hidden" name="h_id" value="<?php echo htmlspecialchars($h_id); ?>">

        <div class="form-group">
            <label>Card Holder Name</label>
            <input type="text" name="card_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Card Number</label>
            <input type="text" name="card_number" class="form-control" maxlength="16" required>
        </div>

        <div class="form-group">
            <label>Expiry Date</label>
            <input type="month" name="expiry" class="form-control" required>
        </div>

        <div class="form-group">
            <label>CVV</label>
            <input type="password" name="cvv" class="form-control" maxlength="3" required>
        </div>

        <button type="submit" class="btn btn-success btn-block">Pay Now</button>
        <a href="booking.php" class="btn btn-default btn-block">Cancel</a>
    </form>
</div>
</body>
</html>
