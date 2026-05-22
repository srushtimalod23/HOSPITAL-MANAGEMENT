<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "doctor_db");
if (!$conn) { die("Database connection failed"); }

$msg = "";

// 🔹 Handle login
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM doctors WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        // 🔹 If plain password in DB
        if ($password === $row['password'] || password_verify($password, $row['password'])) {
            $_SESSION['doctor_id'] = $row['id'];
            $_SESSION['doctor_name'] = $row['name'];
            header("Location: doctor_dash.php");
            exit;
        } else {
            $msg = "❌ Invalid Password!";
        }
    } else {
        $msg = "❌ Invalid Username!";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Login</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif;}
body{min-height:100vh;background:linear-gradient(rgba(13,110,253,0.85),rgba(13,110,253,0.85));display:flex;justify-content:center;align-items:center;}
.form-box{background:#fff;width:400px;padding:35px;border-radius:15px;box-shadow:0 20px 40px rgba(0,0,0,0.3);}
.form-box h2{text-align:center;color:#0d6efd;margin-bottom:10px;}
.form-box p{text-align:center;color:#666;margin-bottom:25px;}
.input-group{margin-bottom:15px;}
.input-group input{width:100%;padding:12px;border:none;border-bottom:2px solid #ccc;outline:none;font-size:14px;}
input:focus{border-color:#0d6efd;}
button{width:100%;padding:12px;background:#0d6efd;color:#fff;border:none;border-radius:25px;font-size:16px;cursor:pointer;}
button:hover{background:#084298;}
.msg{text-align:center;margin-top:10px;color:red;}
.register-link{text-align:center;margin-top:15px;font-size:14px;}
.register-link a{color:#0d6efd;text-decoration:none;font-weight:bold;}
</style>
</head>
<body>
<div class="form-box">
<h2>Doctor Login</h2>
<p>Enter your credentials</p>
<form method="POST">
<div class="input-group">
<input type="text" name="username" placeholder="Username" required>
</div>
<div class="input-group">
<input type="password" name="password" placeholder="Password" required>
</div>
<button type="submit" name="login">Login</button>
<div class="msg"><?php echo $msg; ?></div>
<div class="register-link">
Don't have an account? <a href="doctor_register.php">Register</a>
</div>
</form>
</div>
</body>
</html>
