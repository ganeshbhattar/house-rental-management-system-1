<?php
session_start();
include("connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['house_id'])) {
    $houseId = $_POST['house_id'];

    // Ensure only owner can delete their house
    if (isset($_SESSION['uid']) && $_SESSION['ltype'] == 'owner') {
        $ownerId = $_SESSION['uid'];

        $check = mysqli_query($conn, "SELECT * FROM house WHERE id='$houseId' AND owner_id='$ownerId'");
        if (mysqli_num_rows($check) == 1) {
            $delete = mysqli_query($conn, "DELETE FROM house WHERE id='$houseId'");
            if ($delete) {
                echo "<script>alert('House deleted successfully.'); window.location.href='houses.php';</script>";
            } else {
                echo "<script>alert('Error deleting house.'); window.location.href='houses.php';</script>";
            }
        } else {
            echo "<script>alert('Unauthorized delete attempt.'); window.location.href='houses.php';</script>";
        }
    } else {
        echo "<script>alert('Unauthorized access.'); window.location.href='index.html';</script>";
    }
} else {
    header("Location: houses.php");
    exit();
}
?>
