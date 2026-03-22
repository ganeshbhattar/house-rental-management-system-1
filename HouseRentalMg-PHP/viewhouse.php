<?php
// viewhouse.php
session_start();
include("connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>House Rental Management System</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
  <style>
    img.house-img {
      width: 100px;
      height: 100px;
      object-fit: cover;
    }
    #customers {
      font-family: Arial, Helvetica, sans-serif;
      border-collapse: collapse;
      width: 100%;
    }
    #customers td, #customers th {
      border: 1px solid #ddd;
      padding: 8px;
    }
    #customers tr:nth-child(even){background-color: #f2f2f2;}
    #customers th {
      padding-top: 12px;
      padding-bottom: 12px;
      text-align: left;
      background-color: #4CAF50;
      color: white;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="#">House Rental Management System</a>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav">
        <li class="active"><a href="index.html">Home</a></li>
        <li class="dropdown">
          <a class="dropdown-toggle" data-toggle="dropdown" href="#">View Houses <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="viewhouse.php">Houses</a></li>
            <li><a href="viewrating.php">Rating</a></li>
          </ul>
        </li>
      </ul>
      <ul class="nav navbar-nav navbar-right">
        <li><a href="signup.html"><span class="glyphicon glyphicon-user"></span> Sign Up</a></li>
        <li><a href="signin.html"><span class="glyphicon glyphicon-log-in"></span> Sign In</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <h2>Available Houses</h2>
  <!-- <a href="viewhouse2.php" class='btn btn-primary'>Show Ratings</a><br><br> -->
  <table id="customers">
    <tr>
      <th>House ID</th>
      <th>Owner ID</th>
      <th>No of Rooms</th>
      <th>Address</th>
      <th>City</th>
      <th>State</th>
      <th>Country</th>
      <th>Description</th>
      <th>Rate</th>
      <th>Image</th>
    </tr>
    <?php
    $query = "SELECT * FROM house";
    $data = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($data)) {
      echo "<tr>";
      echo "<td>{$row['id']}</td>";
      echo "<td>{$row['owner_id']}</td>";
      echo "<td>{$row['no_of_rooms']}</td>";
      echo "<td>{$row['address']}</td>";
      echo "<td>{$row['city']}</td>";
      echo "<td>{$row['state']}</td>";
      echo "<td>{$row['country']}</td>";
      echo "<td>{$row['description']}</td>";
      echo "<td>{$row['rate']}</td>";
       if (!empty($row['pics']) && file_exists($row['pics'])) {
            echo "<td><img src='" . $row['pics'] . "' width='100' height='100'></td>";
        } else {
            echo "<td><i>No image</i></td>";
        }
    }
    ?>
  </table>
</div>

</body>
</html>
