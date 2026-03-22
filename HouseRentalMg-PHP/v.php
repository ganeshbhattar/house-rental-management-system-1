<?php
include("connection.php");
$tid=isset($_GET['tid'])? $_GET['tid']: "";
$hid=isset($_GET['hid'])? $_GET['hid']: "";
$query="select agreement from booking where t_id=$tid and h_id=$hid";
$data=mysqli_query($conn,$query);
$result=mysqli_fetch_assoc($data);
 echo $result['agreement'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Agreement File</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
</head>
<body>
<div class="container">
  <h2>Rental Agreement</h2>
  <hr>
  <pre style="white-space: pre-wrap; font-size: 16px;">
<?php
// You can optionally use $_GET['tid'] and $_GET['hid'] if you want to customize output
$filepath = 'agreement.txt';

if (file_exists($filepath)) {
    echo htmlspecialchars(file_get_contents($filepath));
} else {
    echo "Agreement file not found.";
}
?>
  </pre>
  <a href="booking.php" class="btn btn-primary">Back to Booking</a>
</div>
</body>
</html>
