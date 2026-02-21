<?php
include 'auth.php';
include 'db.php';
if($_SESSION['role'] != 'HR') die("Access denied");

$ros = ['Head Office','Ampara','Anuradhapura','Badulla','Batticaloa','Gampaha','Kandy','Hambanthota',
        'Jaffna','Kaluthra','Kegalle','Kurunegala','Mannar','Mathale','Matara','Monaragala','Polonnaruwa',
        'Rathnapura','Trincomalee','Vavuniya','Chilaw','Hasalka','Kanthale','Manampitiya'];

if(!isset($_GET['id'])){
    echo "Invalid Employee";
    exit;
}

$id = $_GET['id'];

// Fetch Employee
$emp = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM employees WHERE employee_id=$id"));
if(!$emp){
    echo "Employee not found";
    exit;
}

// Update Employee
if(isset($_POST['update'])){
    $emp_no = $_POST['emp_no'];
    $name = $_POST['name'];
    $birthday = $_POST['birthday'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];
    $marital_status = $_POST['marital_status'];
    $appointment_date = $_POST['appointment_date'];
    $ro = $_POST['ro'];

    mysqli_query($conn,"UPDATE employees SET
        emp_no='$emp_no',
        name='$name',
        birthday='$birthday',
        department='$department',
        designation='$designation',
        marital_status='$marital_status',
        appointment_date='$appointment_date',
        ro='$ro'
        WHERE employee_id=$id
    ");

    echo "<div class='alert alert-success'>Employee updated successfully!</div>";

    // Reload data
    $emp = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM employees WHERE employee_id=$id"));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Employee</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body>
<div class="container mt-5">
<h2>Edit Employee</h2>

<form method="post" class="row g-3 mb-3">

<div class="col-md-2">
<input name="emp_no" class="form-control" value="<?= $emp['emp_no'] ?>" required>
</div>

<div class="col-md-3">
<input name="name" class="form-control" value="<?= $emp['name'] ?>" required>
</div>

<div class="col-md-2">
<input type="date" name="birthday" class="form-control" value="<?= $emp['birthday'] ?>" required>
<small class="text-muted">Birthday</small>
</div>

<div class="col-md-2">
<input name="department" class="form-control" value="<?= $emp['department'] ?>">
</div>

<div class="col-md-3">
<input name="designation" class="form-control" value="<?= $emp['designation'] ?>" required>
</div>

<div class="col-md-2">
<select name="marital_status" class="form-select">
<option <?= $emp['marital_status']=='Married'?'selected':'' ?>>Married</option>
<option <?= $emp['marital_status']=='Unmarried'?'selected':'' ?>>Unmarried</option>
</select>
</div>

<div class="col-md-2">
<input type="date" name="appointment_date" class="form-control" value="<?= $emp['appointment_date'] ?>" required>
<small class="text-muted">Appointment Date</small>
</div>

<div class="col-md-3">
<select name="ro" class="form-select">
<?php
foreach($ros as $r){
    $sel = ($emp['ro']==$r) ? 'selected' : '';
    echo "<option $sel>$r</option>";
}
?>
</select>
</div>

<div class="col-12">
<button name="update" class="btn btn-success">
<i class="bi bi-check-circle"></i> Update Employee
</button>

<a href="add_employee.php" class="btn btn-secondary">
<i class="bi bi-arrow-left-circle"></i> Back
</a>
</div>

</form>
</div>
</body>
</html>
