<?php
include 'auth.php';
include 'db.php';
if($_SESSION['role'] != 'HR') die("Access denied");

if(!isset($_GET['id'])){
    die("Invalid Request");
}

$family_id = intval($_GET['id']);

// Fetch family + employee data
$q = mysqli_query($conn,"
SELECT 
    f.family_id,
    f.name AS family_name,
    f.relationship,
    f.birthday,
    f.age,
    e.employee_id,
    e.name AS emp_name,
    e.emp_no,
    e.marital_status
FROM family_members f
JOIN employees e ON f.employee_id = e.employee_id
WHERE f.family_id = $family_id
");

$data = mysqli_fetch_assoc($q);
if(!$data) die("Record not found");

// Update Family Member
if(isset($_POST['update'])){
    $family_name = mysqli_real_escape_string($conn,$_POST['family_name']);
    $relationship = $_POST['relationship'];
    $birthday = $_POST['birthday'] ?? null;
    $age = null;
    $marital = $data['marital_status'];

    // Calculate age if birthday provided
    if($birthday){
        $dob = new DateTime($birthday);
        $today = new DateTime();
        $age = $today->diff($dob)->y;
    }

    // Validate relationship based on marital status
    if(
        ($marital=='Married' && in_array($relationship,['Spouse','Child'])) ||
        ($marital=='Unmarried' && in_array($relationship,['Mother','Father']))
    ){
        // ✅ Remove age restriction. Allow all children
        mysqli_query($conn,"
            UPDATE family_members
            SET 
                name='$family_name',
                relationship='$relationship',
                birthday='$birthday',
                age='$age'
            WHERE family_id=$family_id
        ");

        $msg = "<div class='alert alert-success'>Family member updated successfully</div>";

        // Refresh data
        $data['family_name'] = $family_name;
        $data['relationship'] = $relationship;
        $data['birthday'] = $birthday;
        $data['age'] = $age;

    } else {
        $msg = "<div class='alert alert-danger'>Invalid relationship for employee marital status</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Family Member</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">
<h2 class="mb-4">✏️ Edit Family Member</h2>

<?= isset($msg)?$msg:'' ?>

<div class="card shadow">
<div class="card-body">

<!-- Employee Info -->
<div class="row mb-3">
<div class="col-md-6">
<label class="form-label">Employee</label>
<input class="form-control" value="<?= $data['emp_no'].' - '.$data['emp_name'] ?>" disabled>
</div>

<div class="col-md-6">
<label class="form-label">Marital Status</label>
<input class="form-control" value="<?= $data['marital_status'] ?>" disabled>
</div>
</div>

<form method="post">

<div class="row mb-3">
<div class="col-md-6">
<label class="form-label">Family Member Name</label>
<input type="text" name="family_name" class="form-control"
value="<?= htmlspecialchars($data['family_name']) ?>" required>
</div>

<div class="col-md-6">
<label class="form-label">Relationship</label>
<select name="relationship" id="relationship" class="form-select" required>
<?php
$rels = ['Spouse','Child','Mother','Father'];
foreach($rels as $r){
    $sel = ($r==$data['relationship'])?'selected':'';
    echo "<option $sel>$r</option>";
}
?>
</select>
</div>
</div>

<!-- Birthday (Only for Child) -->
<div class="row mb-3" id="birthdayDiv" style="<?= ($data['relationship']=='Child')?'':'display:none;' ?>">
<div class="col-md-6">
<label class="form-label">Child Birthday</label>
<input type="date" name="birthday" class="form-control"
value="<?= $data['birthday'] ?>">
</div>

<div class="col-md-6">
<label class="form-label">Age</label>
<input class="form-control" value="<?= $data['age'] ?>" disabled>
</div>
</div>

<button name="update" class="btn btn-primary">
<i class="bi bi-save"></i> Update
</button>

<a href="add_family.php" class="btn btn-secondary ms-2">
<i class="bi bi-arrow-left"></i> Cancel
</a>

</form>
</div>
</div>

<!-- Navigation -->
<div class="d-flex justify-content-between mt-4">
<a href="add_family.php" class="btn btn-outline-secondary btn-lg">
<i class="bi bi-arrow-left-circle"></i> Back
</a>
<a href="add_claim.php" class="btn btn-success btn-lg">
Next <i class="bi bi-arrow-right-circle"></i>
</a>
</div>

</div>

<script>
document.getElementById('relationship').addEventListener('change', function(){
    document.getElementById('birthdayDiv').style.display =
        (this.value === 'Child') ? 'flex' : 'none';
});
</script>

</body>
</html>
