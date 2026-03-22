<?php
session_start();
include("connection.php");

if (isset($_GET['u'])) {

    // Get login inputs
    $uname = mysqli_real_escape_string($conn, $_GET['u']);
    $password = mysqli_real_escape_string($conn, $_GET['p']);
    $loginas = $_GET["l"];

    if ($loginas == "tenant") {
        // Tenant login
        $sql = "SELECT * FROM tenant WHERE email='$uname' AND pwd='$password' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $tenantRow = mysqli_fetch_assoc($result);
            $_SESSION['uname'] = $tenantRow['fname'];
            $_SESSION['ltype'] = 'tenant';
            header('Location: home.php');
            exit();
        } else {
            echo "<script type='text/javascript'>
                alert('Incorrect tenant login details. Login failed.');
                window.location.href='index.html';
                </script>";
        }

    } else {
        // Owner login
        $sql = "SELECT * FROM owner WHERE email='$uname' AND pwd='$password' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $ownerRow = mysqli_fetch_assoc($result);
            // set UID
            $_SESSION['uname'] = $ownerRow['name'];
            $_SESSION['ltype'] = 'owner';
            header('Location: home.php');
            exit();
        } else {
            echo "<script type='text/javascript'>
                alert('Incorrect owner login details. Login failed.');
                window.location.href='index.html';
                </script>";
        }
    }
}
?>
