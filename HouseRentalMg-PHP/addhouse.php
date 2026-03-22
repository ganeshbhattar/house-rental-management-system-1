<?php
session_start();
include("connection.php");

// Check if the form is submitted
if (isset($_POST['submit'])) {
    // Get form fields
    $ownerid = isset($_POST["o"]) ? $_POST["o"] : '';
    $nrooms  = isset($_POST['n']) ? $_POST['n'] : '';
    $rate    = isset($_POST['ra']) ? $_POST['ra'] : '';
    $country = isset($_POST['c']) ? $_POST['c'] : '';
    $state   = isset($_POST['s']) ? $_POST['s'] : '';
    $city    = isset($_POST['city']) ? $_POST['city'] : '';
    $add     = isset($_POST['a']) ? $_POST['a'] : '';
    $desc    = isset($_POST['de']) ? $_POST['de'] : '';

    // Check if file is uploaded
    $pics = '';
    if (isset($_FILES['u']) && $_FILES['u']['error'] == 0) {
        $target_dir = "images/images";
        // Create folder if it doesn't exist
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $target_file = $target_dir . basename($_FILES["u"]["name"]);
        if (move_uploaded_file($_FILES["u"]["tmp_name"], $target_file)) {
            $pics = $target_file;
        } else {
            echo "<script>alert('Failed to upload image'); window.history.back();</script>";
            exit;
        }
    }

    // Validate required fields
    if ($ownerid !== '' && $nrooms !== '' && $desc !== '') {
        $query = "INSERT INTO house (owner_id, no_of_rooms, rate, pics, country, state, city, address, description) 
                  VALUES ('$ownerid', '$nrooms', '$rate', '$pics', '$country', '$state', '$city', '$add', '$desc')";

        $data = mysqli_query($conn, $query);

        if ($data) {
            echo "<script>alert('House added successfully'); window.location.href='houses.php';</script>";
        } else {
            echo "<script>alert('Failed to add house'); window.location.href='houses.php';</script>";
        }
    } else {
        echo "<script>alert('Please fill all required fields'); window.history.back();</script>";
    }
}
?>
