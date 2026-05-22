<?php
include 'db.php';
$msg="";

if(isset($_POST['register'])){
$name=$_POST['name'];
$username=$_POST['username'];
$password=$_POST['password'];

$sql="INSERT INTO doctors(name,username,password)
VALUES('$name','$username','$password')";

if(mysqli_query($conn,$sql)){
$msg="Doctor Registered Successfully";
}else{
$msg="Error!";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctor Register</title>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
min-height:100vh;
background:linear-gradient(rgba(13,110,253,0.85),rgba(13,110,253,0.85));
display:flex;
justify-content:center;
align-items:center;
}

.form-box{
background:#fff;
width:400px;
padding:35px;
border-radius:15px;
box-shadow:0 20px 40px rgba(0,0,0,0.3);
}

.form-box h2{
text-align:center;
color:#0d6efd;
margin-bottom:10px;
}

.form-box p{
text-align:center;
color:#666;
margin-bottom:25px;
}

.input-group{
margin-bottom:15px;
}

.input-group input{
width:100%;
padding:12px;
border:none;
border-bottom:2px solid #ccc;
outline:none;
font-size:14px;
}

input:focus{
border-color:#0d6efd;
}

button{
width:100%;
padding:12px;
background:#0d6efd;
color:#fff;
border:none;
border-radius:25px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#084298;
}

.msg{
text-align:center;
margin-top:10px;
color:green;
}

.login-link{
text-align:center;
margin-top:15px;
font-size:14px;
}

.login-link a{
color:#0d6efd;
text-decoration:none;
font-weight:bold;
}
</style>

</head>

<body>

<div class="form-box">

<h2>Doctor Register</h2>
<p>Create your account</p>

<form method="POST">

<div class="input-group">
<input type="text" name="name" placeholder="Doctor Name" required>
</div>

<div class="input-group">
<input type="text" name="username" placeholder="Username" required>
</div>

<div class="input-group">
<input type="password" name="password" placeholder="Password" required>
</div>

<button type="submit" name="register">Register</button>

<div class="msg"><?php echo $msg; ?></div>

<div class="login-link">
Already have an account? <a href="doctor_login.php">Login</a>
</div>

</form>

</div>

</body>
</html>