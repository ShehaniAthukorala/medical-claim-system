<?php
include 'db.php';
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>GSMB Medical Claim Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 450px;">
<h2 class="text-center mb-4">Login | GSMB Medical Claim</h2>

<form method="post" class="border p-4 rounded shadow-sm bg-white">
    <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
    </div>
    <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>
    <button name="login" class="btn btn-primary w-100">Login</button>
</form>

<?php
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check plain text password
    $result = mysqli_query($conn,"SELECT * FROM users WHERE username='$username' AND password='$password' AND status='Active'");

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<div class='alert alert-danger mt-2'>Invalid username or password</div>";
    }
}
?>
</div>
</body>
</html>
