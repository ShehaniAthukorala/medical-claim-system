<?php
include 'db.php';

$employee_id = $_POST['employee_id'] ?? 0;

$q = mysqli_query($conn,"
    SELECT family_id, name, relationship, age
    FROM family_members
    WHERE employee_id = $employee_id
    AND (
        relationship != 'Child'
        OR (relationship = 'Child' AND age < 18)
    )
");

echo "<option value=''>-- Select Family --</option>";

while($f = mysqli_fetch_assoc($q)){
    echo "<option value='{$f['family_id']}'>
        {$f['name']} - {$f['relationship']} (Age {$f['age']})
    </option>";
}

