<?php
session_start();
include("connection.php");

// Use POST instead of GET for security and proper form handling
if (isset($_POST['submit'])) {
    $tenantid = $_POST['t'];
    $fname = $_POST['f'];
    $lname = $_POST['l'];
    $occ = $_POST['o'];
    $gender = $_POST['g'];
    $date = $_POST['d'];
    $rel = $_POST['r'];

    // Validate required fields
    if (!empty($tenantid) && !empty($fname) && !empty($rel)) {
        $query = "INSERT INTO member (t_id, fname, lname, occupation, gender, dob, relationship) 
                  VALUES ('$tenantid', '$fname', '$lname', '$occ', '$gender', '$date', '$rel')";
        $data = mysqli_query($conn, $query);

        if ($data) {
            echo "<script type='text/javascript'>
                    alert('Member added successfully.');
                    window.location.href = 'tenant.php';
                  </script>";
        } else {
            echo "<script type='text/javascript'>
                    alert('Failed to add member. Please try again.');
                    window.location.href = 'tenant.php';
                  </script>";
        }
    } else {
        echo "<script type='text/javascript'>
                alert('Tenant ID, First Name, and Relationship are required.');
                window.location.href = 'tenant.php';
              </script>";
    }
} else {
    // Accessing the page directly without submitting form
    header("Location: addmembers.html"); // or your form page
    exit();
}
?>
