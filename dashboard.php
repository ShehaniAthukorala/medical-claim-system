<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body>
<div class="container mt-5">
<h2>Welcome, <?= $_SESSION['username'] ?></h2>
<p>Role: <b><?= $_SESSION['role'] ?></b></p>

<div class="row mt-4">

<?php if($_SESSION['role']=='HR'){ ?>
    <div class="col-md-3 mb-3">
        <a href="add_employee.php" class="btn btn-success w-100 py-3">
            <i class="bi bi-person-plus fs-4"></i><br>Employee
        </a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="add_family.php" class="btn btn-info w-100 py-3">
            <i class="bi bi-people fs-4"></i><br>Family
        </a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="add_claim.php" class="btn btn-primary w-100 py-3">
            <i class="bi bi-cash-stack fs-4"></i><br>Claim
        </a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="reports.php" class="btn btn-warning w-100 py-3">
            <i class="bi bi-file-earmark-text fs-4"></i><br>Reports
        </a>
    </div>

    <!-- Employee Claim History -->
    <div class="col-md-3 mb-3">
        <a href="employee_claim_history.php" class="btn btn-outline-primary w-100 py-3">
            <i class="bi bi-person-lines-fill fs-4"></i><br>
            Employee Claim History
        </a>
    </div>
<?php } ?>

<?php if($_SESSION['role']=='IT'){ ?>
    <div class="col-md-3 mb-3">
        <a href="reports.php" class="btn btn-warning w-100 py-3">
            <i class="bi bi-file-earmark-text fs-4"></i><br>Reports
        </a>
    </div>
<?php } ?>

<div class="col-md-3 mb-3">
    <a href="logout.php" class="btn btn-danger w-100 py-3">
        <i class="bi bi-box-arrow-right fs-4"></i><br>Logout
    </a>
</div>

</div>
</div>
</body>
</html>
