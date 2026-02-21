<?php
include 'auth.php';
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Claim</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
.select2-container .select2-selection--single { height: 38px; }
.select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 38px; }
</style>
</head>
<body>
<div class="container mt-5">
<h2>Add Medical Claim</h2>

<form method="post" class="mt-3">

<div class="mb-3">
<label>Employee</label>
<select name="employee_id" id="employee_id" class="form-select" required>
<option value="">-- Select Employee --</option>
<?php
$emps = mysqli_query($conn, "SELECT employee_id, emp_no, name, marital_status FROM employees WHERE status='Active'");
while($e = mysqli_fetch_assoc($emps)) {
    echo "<option value='{$e['employee_id']}' data-marital='{$e['marital_status']}'>{$e['emp_no']} - {$e['name']} ({$e['marital_status']})</option>";
}
?>
</select>
</div>

<div class="mb-3">
<label>Patient Type</label>
<select name="patient_type" id="patient_type" class="form-select" required>
<option value="Employee">Employee</option>
<option value="Family">Family Member</option>
</select>
</div>

<div class="mb-3" id="family_div" style="display:none;">
<label>Family Member</label>
<select name="family_id" id="family_id" class="form-select">
<option value="">-- Select Family --</option>
</select>
</div>

<div class="mb-3">
<label>Claim Year</label>
<input type="number" name="year" class="form-control" value="<?= date('Y') ?>" required>
</div>

<div class="mb-3">
<label>Bill Date</label>
<input type="date" name="bill_date" class="form-control" required>
</div>

<div class="mb-3">
<label>Hospital / Pharmacy</label>
<input type="text" name="hospital" class="form-control" required>
</div>

<div class="mb-3">
<label>Bill Amount</label>
<input type="number" name="amount" class="form-control" required>
</div>

<button name="claim" class="btn btn-primary"><i class="bi bi-cash-stack"></i> Submit Claim</button>
</form>

<?php
if(isset($_POST['claim'])){
    $employee_id = $_POST['employee_id'];
    $patient_type = $_POST['patient_type'];
    $family_id = !empty($_POST['family_id']) ? $_POST['family_id'] : NULL;
    $year = $_POST['year'];
    $bill_date = $_POST['bill_date'];
    $hospital = $_POST['hospital'];
    $amount = $_POST['amount'];

    // ===== Backend Validation =====
    if($patient_type == 'Family' && $family_id){
        $f = mysqli_fetch_assoc(
            mysqli_query($conn,"SELECT relationship, age FROM family_members WHERE family_id = $family_id")
        );

        if($f['relationship'] == 'Child' && $f['age'] >= 18){
            echo "<div class='alert alert-danger mt-2'>Child above 18 years is not eligible for medical claims.</div>";
            exit;
        }
    }

    // ===== Calculate Remaining Balance =====
    $usedResult = mysqli_query($conn,"SELECT IFNULL(SUM(approved_amount),0) AS total FROM medical_claims WHERE employee_id=$employee_id AND claim_year=$year");
    $row = mysqli_fetch_assoc($usedResult);
    $used = $row['total'];

    $limitResult = mysqli_query($conn,"SELECT yearly_limit FROM employees WHERE employee_id=$employee_id");
    $limitRow = mysqli_fetch_assoc($limitResult);
    $limit = $limitRow ? $limitRow['yearly_limit'] : 0;

    $balance = $limit - $used;

    if($balance <= 0){
        echo "<div class='alert alert-danger mt-2'>No balance remaining for this year.</div>";
    } else {
        $approved = ($amount <= $balance) ? $amount : $balance;
        mysqli_query($conn,"INSERT INTO medical_claims(employee_id,family_id,claim_year,bill_date,hospital,bill_amount,approved_amount)
        VALUES($employee_id,".($family_id?$family_id:"NULL").",$year,'$bill_date','$hospital',$amount,$approved)");
        echo "<div class='alert alert-success mt-2'>Claim Submitted! Approved: Rs.$approved | Remaining Balance: Rs.".($balance-$approved)."</div>";
    }
}
?>

<!-- Back/Next -->
<div class="d-flex justify-content-between mt-4">
<a href="dashboard.php" class="btn btn-outline-secondary btn-lg"><i class="bi bi-arrow-left-circle"></i> Back</a>
<a href="reports.php" class="btn btn-success btn-lg">Next <i class="bi bi-arrow-right-circle"></i></a>
</div>

</div>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function(){
    // Make Employee and Family dropdown searchable
    $('#employee_id').select2({ placeholder: "Select Employee", width: '100%' });
    $('#family_id').select2({ placeholder: "Select Family", width: '100%' });

    // Show family dropdown only if patient is Family
    $('#patient_type').change(function(){
        if($(this).val()=='Family') $('#family_div').show();
        else { $('#family_div').hide(); $('#family_id').val('').trigger('change'); }
    });

    // Load family members via AJAX when Employee changes
    $('#employee_id').change(function(){
        var emp_id = $(this).val();
        if(emp_id==''){ 
            $('#family_id').html('<option value="">-- Select Family --</option>').trigger('change'); 
            return;
        }
        $.ajax({
            url:'get_family.php',
            type:'POST',
            data:{employee_id:emp_id},
            success:function(data){ 
                $('#family_id').html(data).trigger('change'); 
            }
        });
    });
});
</script>

</body>
</html>
 