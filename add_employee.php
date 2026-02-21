<?php
include 'auth.php';
include 'db.php';
if($_SESSION['role'] != 'HR') die("Access denied");

// RO list
$ros = ['Head Office','Ampara','Anuradhapura','Badulla','Batticaloa','Gampaha','Kandy','Hambanthota',
        'Jaffna','Kaluthra','Kegalle','Kurunegala','Mannar','Mathale','Matara','Monaragala','Polonnaruwa',
        'Rathnapura','Trincomalee','Vavuniya','Chilaw','Hasalka','Kanthale','Manampitiya'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Employee</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body>
<div class="container mt-5">
<h2>Employee Management</h2>

<!-- Add Employee Form -->
<form method="post" class="row g-3 mb-3">

<div class="col-md-2">
<input name="emp_no" class="form-control" placeholder="Employee No" required>
</div>

<div class="col-md-3">
<input name="name" class="form-control" placeholder="Name" required>
</div>

<div class="col-md-2">
<input type="date" name="birthday" class="form-control" required>
<small class="text-muted">Birthday</small>
</div>

<div class="col-md-2">
<input name="department" class="form-control" placeholder="Department">
</div>

<div class="col-md-3">
<input name="designation" class="form-control" placeholder="Designation" required>
</div>

<div class="col-md-2">
<select name="marital_status" class="form-select">
<option>Married</option>
<option>Unmarried</option>
</select>
</div>

<div class="col-md-2">
<input type="date" name="appointment_date" class="form-control" required>
<small class="text-muted">Appointment Date</small>
</div>

<div class="col-md-3">
<select name="ro" class="form-select">
<?php foreach($ros as $r) echo "<option>$r</option>"; ?>
</select>
</div>

<div class="col-12">
<button name="save" class="btn btn-success">
<i class="bi bi-plus-circle"></i> Add Employee
</button>
</div>

</form>

<?php
// Add employee
if(isset($_POST['save'])){
    mysqli_query($conn,"INSERT INTO employees
    (emp_no,name,birthday,department,designation,marital_status,appointment_date,ro)
    VALUES(
    '$_POST[emp_no]',
    '$_POST[name]',
    '$_POST[birthday]',
    '$_POST[department]',
    '$_POST[designation]',
    '$_POST[marital_status]',
    '$_POST[appointment_date]',
    '$_POST[ro]'
    )");

    echo "<div class='alert alert-success'>Employee added successfully!</div>";
}
?>

<!-- Search -->
<form method="get" class="mt-3">
<div class="input-group mb-3">
<input type="text" name="search" class="form-control" placeholder="Search by Employee No or Name" value="<?php echo isset($_GET['search'])?htmlspecialchars($_GET['search']):''; ?>">
<button class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
</div>
</form>

<!-- Back / Next -->
<div class="d-flex justify-content-between mt-4">
<a href="dashboard.php" class="btn btn-outline-secondary btn-lg">
<i class="bi bi-arrow-left-circle"></i> Back
</a>

<a href="add_family.php" class="btn btn-success btn-lg">
Next <i class="bi bi-arrow-right-circle"></i>
</a>
</div>

<br><br>

<!-- Employee Table -->
<table class="table table-bordered table-striped">
<tr>
<th>ID</th>
<th>Emp No</th>
<th>Name</th>
<th>Designation</th>
<th>Birthday</th>
<th>RO</th>
<th>Actions</th>
</tr>

<?php
// Search logic (Name + RO + Emp_no)
$where = "";
if(isset($_GET['search']) && $_GET['search'] != ''){
    $s = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE emp_no LIKE '%$s%' OR name LIKE '%$s%' OR ro LIKE '%$s%'";
}

$emps = mysqli_query($conn,"SELECT * FROM employees $where ORDER BY employee_id DESC");

while($e = mysqli_fetch_assoc($emps)){
    echo "<tr>
          <td>{$e['employee_id']}</td>
          <td>{$e['emp_no']}</td>
          <td>{$e['name']}</td>
          <td>{$e['designation']}</td>
          <td>{$e['birthday']}</td>
          <td>{$e['ro']}</td>
          <td>
            <a href='edit_employee.php?id={$e['employee_id']}' class='btn btn-sm btn-warning'>
            <i class='bi bi-pencil-square'></i> Edit</a>
          </td>
          </tr>";
}
?>
</table>

</div>
</body>
</html>
