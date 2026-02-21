<?php
include 'auth.php';
include 'db.php';
if($_SESSION['role'] != 'HR') die("Access denied");

$emp_no = $_GET['emp_no'] ?? '';
$year   = $_GET['year'] ?? date('Y');

$employee = null;
$claims = [];
$total_approved = 0;

if($emp_no != ''){
    $emp_no_safe = mysqli_real_escape_string($conn,$emp_no);

    // Get employee
    $emp_q = mysqli_query($conn,"
        SELECT * FROM employees 
        WHERE emp_no='$emp_no_safe' AND status='Active'
    ");
    $employee = mysqli_fetch_assoc($emp_q);

    if($employee){
        // Get claim history
        $claims_q = mysqli_query($conn,"
        SELECT 
            c.claim_id,
            c.bill_date,
            c.claim_year,
            c.hospital,
            c.bill_amount,
            c.approved_amount,
            f.name AS family_name,
            f.relationship
        FROM medical_claims c
        LEFT JOIN family_members f ON c.family_id = f.family_id
        WHERE c.employee_id='{$employee['employee_id']}'
        AND c.claim_year='$year'
        ORDER BY c.bill_date DESC
        ");

        while($row = mysqli_fetch_assoc($claims_q)){
            $claims[] = $row;
            $total_approved += $row['approved_amount'];
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Claim History</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">

<h2 class="mb-4">🧾 Employee Medical Claim History</h2>

<!-- FILTER -->
<form method="get" class="row g-3 mb-4">
<div class="col-md-4">
<input type="text" name="emp_no" class="form-control"
placeholder="Enter Employee No" value="<?= htmlspecialchars($emp_no) ?>" required>
</div>

<div class="col-md-3">
<select name="year" class="form-select">
<?php
for($y=date('Y');$y>=2020;$y--){
$sel = ($year==$y)?'selected':'';
echo "<option $sel>$y</option>";
}
?>
</select>
</div>

<div class="col-md-3">
<button class="btn btn-primary w-100">View History</button>
</div>
</form>

<?php if($emp_no && !$employee): ?>
<div class="alert alert-danger">Employee not found</div>
<?php endif; ?>

<?php if($employee): ?>

<!-- EMPLOYEE INFO -->
<div class="card mb-4">
<div class="card-header bg-dark text-white">Employee Details</div>
<div class="card-body">
<div class="row">
<div class="col-md-3"><strong>Emp No:</strong> <?= $employee['emp_no'] ?></div>
<div class="col-md-3"><strong>Name:</strong> <?= $employee['name'] ?></div>
<div class="col-md-3"><strong>Department:</strong> <?= $employee['department'] ?></div>
<div class="col-md-3"><strong>RO:</strong> <?= $employee['ro'] ?></div>
</div>
<div class="row mt-2">
<div class="col-md-3"><strong>Yearly Limit:</strong> Rs. <?= number_format($employee['yearly_limit'],2) ?></div>
<div class="col-md-3"><strong>Claim Year:</strong> <?= $year ?></div>
</div>
</div>
</div>

<!-- CLAIM HISTORY -->
<div class="card mb-4">
<div class="card-header bg-success text-white">Claim History</div>
<div class="card-body p-0">

<table class="table table-bordered mb-0">
<tr class="table-secondary">
<th>Date</th>
<th>Hospital</th>
<th>Claim For</th>
<th>Relationship</th>
<th>Bill Amount</th>
<th>Approved Amount</th>
</tr>

<?php if(count($claims)==0): ?>
<tr><td colspan="6" class="text-center text-muted">No claims found</td></tr>
<?php endif; ?>

<?php foreach($claims as $c): ?>
<tr>
<td><?= $c['bill_date'] ?></td>
<td><?= $c['hospital'] ?></td>
<td><?= $c['family_name'] ?? 'Self' ?></td>
<td><?= $c['relationship'] ?? '-' ?></td>
<td>Rs. <?= number_format($c['bill_amount'],2) ?></td>
<td class="text-danger">Rs. <?= number_format($c['approved_amount'],2) ?></td>
</tr>
<?php endforeach; ?>

</table>
</div>
</div>

<!-- SUMMARY -->
<?php
$balance = $employee['yearly_limit'] - $total_approved;
?>
<div class="alert alert-info text-center">
<strong>Total Approved:</strong> Rs. <?= number_format($total_approved,2) ?>
&nbsp; | &nbsp;
<strong>Remaining Balance:</strong> Rs. <?= number_format($balance,2) ?>
</div>

<?php endif; ?>

<!-- NAV -->
<div class="d-flex justify-content-between mt-4">
<a href="reports.php" class="btn btn-outline-secondary btn-lg">⬅ Back</a>
<a href="dashboard.php" class="btn btn-success btn-lg">Dashboard</a>
</div>

</div>
</body>
</html>
