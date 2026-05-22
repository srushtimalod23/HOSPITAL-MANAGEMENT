<?php
// 🔹 Database connection
$conn = mysqli_connect("localhost", "root", "", "doctor_db");

if (!$conn) {
    die("Database connection failed");
}

// 🔹 Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $age      = mysqli_real_escape_string($conn, $_POST['age']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);
    $issues   = mysqli_real_escape_string($conn, $_POST['issues']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $doctor   = mysqli_real_escape_string($conn, $_POST['doctor']);

    $sql = "INSERT INTO patients 
            (name, age, address, issues, username, password, doctor)
            VALUES 
            ('$name','$age','$address','$issues','$username','$password','$doctor')";

    if (mysqli_query($conn, $sql)) {
        header("Location: patient_login.php");
        exit;
    } else {
        $error = "❌ Username already exists!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Registration</title>

<style>*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

body{
    min-height:100vh;
    background: linear-gradient(
        rgba(13,110,253,0.85),
        rgba(13,110,253,0.85)
    );
    display:flex;
    justify-content:center;
    align-items:center;
   

}

.form-box{
    background:#fff;
    width:420px;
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

.error{
    color:red;
    text-align:center;
    margin-bottom:15px;
}

.input-group{
    margin-bottom:15px;
}

.input-group input,
.input-group textarea,
.input-group select{
    width:100%;
    padding:12px;
    border:none;
    border-bottom:2px solid #ccc;
    outline:none;
    font-size:14px;
}

textarea{ resize:none; }

input:focus,
textarea:focus,
select:focus{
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

<!-- <body>
    <nav style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 40px;
    background:#0d6efd;
    color:#fff;
    font-family:'Segoe UI', sans-serif;
">

    <div style="
        font-size:24px;
        font-weight:bold;
    ">
        MediCare
    </div>

    <ul style="
        list-style:none;
        display:flex;
        gap:25px;
        margin:0;
        padding:0;
    ">
        <li><a href="#" style="color:#fff;text-decoration:none;font-size:16px;">Home</a></li>
        <li><a href="#" style="color:#fff;text-decoration:none;font-size:16px;">Services</a></li>
        <li><a href="#" style="color:#fff;text-decoration:none;font-size:16px;">Department</a></li>
        <li><a href="#" style="color:#fff;text-decoration:none;font-size:16px;">Doctor</a></li>
        <li><a href="#" style="color:#fff;text-decoration:none;font-size:16px;">About Us</a></li>
    </ul>

    <div style="display:flex;gap:10px;">
        <a href="patient_login.php" style="
            padding:8px 16px;
            border-radius:20px;
            background:#fff;
            color:#0d6efd;
            text-decoration:none;
            font-size:14px;
            font-weight:600;
        ">
            Patient Login
        </a>

        <a href="#" style="
            padding:8px 16px;
            border-radius:20px;
            background:#198754;
            color:#fff;
            text-decoration:none;
            font-size:14px;
            font-weight:600;
        ">
            Doctor Login
        </a>
    </div>

</nav> -->


<div class="form-box">
    <h2>Patient Registration</h2>
    <p>Create your account</p>

    <?php if (!empty($error)) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <!-- ✅ SAME FILE FORM -->
    <form method="POST">

        <div class="input-group">
            <input type="text" name="name" placeholder="Full Name" required>
        </div>

        <div class="input-group">
            <input type="number" name="age" placeholder="Age" required>
        </div>

        <div class="input-group">
            <textarea name="address" placeholder="Address" required></textarea>
        </div>

        <div class="input-group">
            <textarea name="issues" placeholder="Health Issues" required></textarea>
        </div>

        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>


        <button type="submit">Create Account</button>

        <div class="login-link">
            Already have an account?
            <a href="patient_login.php">Login</a>
        </div>

    </form>
</div>

</body>
</html>
