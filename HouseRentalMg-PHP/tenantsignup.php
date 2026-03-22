<?php
session_start();
include("connection.php");

// Use POST method for secure data handling
if (isset($_POST['submit'])) {
    // Sanitize inputs
    $fname = mysqli_real_escape_string($conn, $_POST['f']);
    $lname = mysqli_real_escape_string($conn, $_POST['l']);
    $email = mysqli_real_escape_string($conn, $_POST['e']);
    $pwd = mysqli_real_escape_string($conn, $_POST['p']);
    $mob = mysqli_real_escape_string($conn, $_POST['m']);
    $occ = mysqli_real_escape_string($conn, $_POST['o']);

    // Validate required fields
    if (!empty($fname) && !empty($lname) && !empty($email) && !empty($pwd) && !empty($mob)) {
        
        // Optional: hash password (recommended for production)
        // $pwd = password_hash($pwd, PASSWORD_DEFAULT);

        // Insert query
        $query = "INSERT INTO tenant(fname, lname, email, pwd, mobile_no, occupation) 
                  VALUES ('$fname', '$lname', '$email', '$pwd', '$mob', '$occ')";
        
        $data = mysqli_query($conn, $query);

        if ($data) {
            $_SESSION['uname'] = $fname;
            echo "<script>
                alert('Sign up successful');
                window.location.href='home.php';
                </script>";
        } else {
            echo "<script>
                alert('Sign up failed. Please try again.');
                window.location.href='signup.html';
                </script>";
        }

    } else {
        echo "<script>
            alert('All fields are required.');
            window.location.href='signup.html';
            </script>";
    }
} else {
    echo "<script>
        alert('Invalid access.');
        window.location.href='signup.html';
        </script>";
}
?>
