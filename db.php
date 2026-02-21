<?php
$conn = mysqli_connect("localhost", "root", "", "gsmb_medical_claim");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
