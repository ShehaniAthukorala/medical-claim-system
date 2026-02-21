<?php
include 'auth.php';
include 'db.php';
if($_SESSION['role'] != 'HR') die("Access denied");

// Filters
$search = $_GET['search'] ?? '';
$ro = $_GET['ro'] ?? '';
$year = $_GET['year'] ?? date('Y');

// RO List
$ros = [
'Head Office','Ampara','Anuradhapura','Badulla','Batticaloa','Gampaha',
'Kandy','Hambanthota','Jaffna','Kaluthra','Kegalle','Kurunegala',
'Mannar','Mathale','Matara','Monaragala','Polonnaruwa','Rathnapura',
'Trincomalee','Vavuniya','Chilaw','Hasalka','Kanthale','Manampitiya'
];

// Base WHERE
$where = "WHERE e.status='Active'";

// 🔍 SMART SEARCH (emp_no full / last digits / name)
if($search != ''){
    $s = mysqli_real_escape_string($conn,$search);

    $where .= " AND (
        e.emp_no LIKE '%$s%'
        OR e.name LIKE '%$s%'
        OR SUBSTRING_INDEX(e.emp_no,'/',-1) LIKE '%$s%'
    )";
}

// RO filter
if($ro != ''){
    $where .= " AND e.ro='".mysqli_real_escape_string($conn,$ro)."'";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Medical Claim Reports</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">

<h2 class="mb-4">📊 Medical Claim Reports</h2>

<!-- FILTERS -->
<form method="get" class="row g-3 mb-4">
<div class="col-md-4">
<input type="text" name="search" class="form-control"
placeholder="Employee No or Name"
value="<?= htmlspecialchars($search) ?>">
</div>

<div class="col-md-3">
<select name="ro" class="form-select">
<option value="">All RO</option>
<?php foreach($ros as $r){
$sel = ($ro==$r)?'selected':'';
echo "<option $sel>$r</option>";
} ?>
</select>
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

<div class="col-md-2">
<button class="btn btn-primary w-100">Generate</button>
</div>
</form>

<div class="d-flex gap-3 mb-4">
    <a href="export_daily.php" class="btn btn-warning">
        📥 Download Today Report (Excel)
    </a>

    <a href="export_yearly.php" class="btn btn-success">
        📥 Download Full Year Report (Excel)
    </a>
</div>


<!-- NAVIGATION -->
<div class="d-flex justify-content-between mt-4">
<a href="dashboard.php" class="btn btn-outline-secondary btn-lg">⬅ Back</a>
<a href="add_claim.php" class="btn btn-success btn-lg">Next ➡</a>
</div>

<br><br>

<!-- EMPLOYEE-WISE REPORT -->
<div class="card mb-4">
<div class="card-header bg-dark text-white">Employee-wise Report (<?= $year ?>)</div>
<div class="card-body p-0">

<table class="table table-bordered mb-0">
<tr class="table-secondary">
<th>Emp No</th>
<th>Name</th>
<th>Department</th>
<th>RO</th>
<th>Yearly Limit</th>
<th>Approved Amount</th>
<th>Balance</th>
</tr>

<?php
$sql = "
SELECT 
    e.employee_id,
    e.emp_no,
    e.name,
    e.department,
    e.ro,
    e.yearly_limit,
    IFNULL(SUM(c.approved_amount),0) AS total_claimed
FROM employees e
LEFT JOIN medical_claims c 
    ON e.employee_id = c.employee_id
    AND c.claim_year = '$year'
$where
GROUP BY e.employee_id
";

$res = mysqli_query($conn,$sql);

$total_claimed_all = 0;
$total_balance_all = 0;

while($row = mysqli_fetch_assoc($res)){
$balance = $row['yearly_limit'] - $row['total_claimed'];

$total_claimed_all += $row['total_claimed'];
$total_balance_all += $balance;

echo "<tr>
<td>{$row['emp_no']}</td>
<td>{$row['name']}</td>
<td>{$row['department']}</td>
<td>{$row['ro']}</td>
<td>Rs. ".number_format($row['yearly_limit'],2)."</td>
<td class='text-danger'>Rs. ".number_format($row['total_claimed'],2)."</td>
<td class='text-success'>Rs. ".number_format($balance,2)."</td>
</tr>";
}
?>
</table>
</div>
</div>

<!-- RO-WISE SUMMARY -->
<div class="card mb-4">
<div class="card-header bg-success text-white">RO-wise Summary (<?= $year ?>)</div>
<div class="card-body p-0">

<table class="table table-bordered mb-0">
<tr class="table-secondary">
<th>RO</th>
<th>Total Approved Amount</th>
</tr>

<?php
$ro_sql = "
SELECT 
    e.ro,
    IFNULL(SUM(c.approved_amount),0) AS ro_total
FROM employees e
LEFT JOIN medical_claims c 
    ON e.employee_id = c.employee_id
    AND c.claim_year = '$year'
WHERE e.status='Active'
GROUP BY e.ro
";

$ro_res = mysqli_query($conn,$ro_sql);
while($r=mysqli_fetch_assoc($ro_res)){
echo "<tr>
<td>{$r['ro']}</td>
<td>Rs. ".number_format($r['ro_total'],2)."</td>
</tr>";
}
?>
</table>
</div>
</div>

<!-- TOTAL SUMMARY -->
<div class="alert alert-info text-center">
<h5>📌 Total Summary (<?= $year ?>)</h5>
<p>
<strong>Total Approved:</strong> Rs. <?= number_format($total_claimed_all,2) ?>
&nbsp; | &nbsp;
<strong>Total Balance:</strong> Rs. <?= number_format($total_balance_all,2) ?>
</p>
</div>

</div>
</body>
</html>
