<?php
include 'auth.php';
include 'db.php';
if($_SESSION['role'] != 'HR') die("Access denied");

if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn,"DELETE FROM employees WHERE employee_id=$id");
}
header("Location: add_employee.php");
exit();
