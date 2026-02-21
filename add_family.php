<?php
include 'auth.php';
include 'db.php';
if($_SESSION['role'] != 'HR') die("Access denied");

// Add Family Member
if(isset($_POST['save'])){
    $emp_id = $_POST['employee_id'];
    $name = mysqli_real_escape_string($conn,$_POST['family_name']);
    $relationship = $_POST['relationship'];
    $birthday = $_POST['birthday'] ?? null;
    $age = null;

    $emp = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT marital_status FROM employees WHERE employee_id=$emp_id")
    );

    if($birthday){
        $dob = new DateTime($birthday);
        $today = new DateTime();
        $age = $today->diff($dob)->y;
    }

    // Relationship validation ONLY
    if(
        ($emp['marital_status']=='Married' && in_array($relationship,['Spouse','Child'])) ||
        ($emp['marital_status']=='Unmarried' && in_array($relationship,['Mother','Father']))
    ){
        mysqli_query($conn,"
            INSERT INTO family_members(employee_id,name,relationship,birthday,age)
            VALUES($emp_id,'$name','$relationship','$birthday','$age')
        ");
        $msg = "<div class='alert alert-success'>Family member added successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Invalid relationship for employee marital status!</div>";
    }
}

// 🔍 SMART SEARCH
$search = "";
$where = "";

if(isset($_GET['search']) && $_GET['search'] != ''){
    $search = mysqli_real_escape_string($conn,$_GET['search']);
    $where = "
    AND (
        e.emp_no LIKE '%$search%'
        OR e.name LIKE '%$search%'
        OR SUBSTRING_INDEX(e.emp_no,'/',-1) LIKE '%$search%'
    )";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Family Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
.select2-container .select2-selection--single {
    height: 38px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px;
}
</style>
</head>

<body>
<div class="container mt-5">
<h2>Family Management</h2>

<?php if(isset($msg)) echo $msg; ?>

<!-- Add Family -->
<form method="post" class="row g-3 mb-4">

<div class="col-md-4">
<select name="employee_id" class="form-select" id="employeeSelect" required>
<option value="">Select Employee</option>
<?php
$emps = mysqli_query($conn,"SELECT * FROM employees WHERE status='Active'");
while($e = mysqli_fetch_assoc($emps)){
    echo "<option value='{$e['employee_id']}'>{$e['emp_no']} - {$e['name']} ({$e['marital_status']})</option>";
}
?>
</select>
</div>

<div class="col-md-4">
<input name="family_name" class="form-control" placeholder="Family Member Name" required>
</div>

<div class="col-md-4">
<select name="relationship" id="relationship" class="form-select" required>
<option value="">Select Relationship</option>
<option>Spouse</option>
<option>Child</option>
<option>Mother</option>
<option>Father</option>
</select>
</div>

<div class="col-md-4" id="birthdayDiv" style="display:none;">
<input type="date" name="birthday" class="form-control">
<small class="text-muted">Birthday (Optional)</small>
</div>

<div class="col-12">
<button name="save" class="btn btn-info">
<i class="bi bi-plus-circle"></i> Add Family
</button>
</div>
</form>

<!-- Search -->
<form method="get" class="mb-3">
<div class="input-group">
<input type="text" name="search" class="form-control"
placeholder="Search Emp No  or Name"
value="<?= htmlspecialchars($search) ?>">
<button class="btn btn-primary">
<i class="bi bi-search"></i> Search
</button>
</div>
</form>

<!-- Navigation -->
<div class="d-flex justify-content-between mt-4">
<a href="dashboard.php" class="btn btn-outline-secondary btn-lg">
<i class="bi bi-arrow-left-circle"></i> Back
</a>
<a href="add_claim.php" class="btn btn-success btn-lg">
Next <i class="bi bi-arrow-right-circle"></i>
</a>
</div>

<br><br>

<!-- Family Table -->
<table class="table table-bordered table-striped">
<tr>
<th>ID</th>
<th>Employee No</th>
<th>Employee Name</th>
<th>Family Member</th>
<th>Relationship</th>
<th>Birthday</th>
<th>Age</th>
<th>Eligible</th>
<th>Employee</th>
<th>Family</th>
</tr>

<?php
$q = "
SELECT f.*, e.emp_no, e.name AS emp_name
FROM family_members f
JOIN employees e ON f.employee_id=e.employee_id
WHERE 1 $where
ORDER BY f.family_id DESC
";
$res = mysqli_query($conn,$q);

while($f = mysqli_fetch_assoc($res)){
    $eligible = "Yes";
    if($f['relationship']=='Child' && $f['age'] >= 18){
        $eligible = "<span class='text-danger'>No (Claim)</span>";
    }

    echo "<tr>
        <td>{$f['family_id']}</td>
        <td>{$f['emp_no']}</td>
        <td>{$f['emp_name']}</td>
        <td>{$f['name']}</td>
        <td>{$f['relationship']}</td>
        <td>{$f['birthday']}</td>
        <td>{$f['age']}</td>
        <td>$eligible</td>
        <td>
            <a href='edit_employee.php?id={$f['employee_id']}' class='btn btn-sm btn-primary'>
                <i class='bi bi-person-gear'></i> Edit
            </a>
        </td>
        <td>
            <a href='edit_family.php?id={$f['family_id']}' class='btn btn-sm btn-warning'>
                <i class='bi bi-pencil-square'></i> Edit
            </a>
        </td>
    </tr>";
}
?>
</table>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function(){
    $('#employeeSelect').select2({
        placeholder: "Select Employee",
        width: '100%'
    });

    $('#relationship').on('change', function(){
        $('#birthdayDiv').toggle(this.value === 'Child');
    });
});
</script>

</body>
</html>
