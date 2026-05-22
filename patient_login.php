<?php
session_start();

// 🔹 Database connection
$conn = mysqli_connect("localhost", "root", "", "doctor_db");

if (!$conn) {
    die("Database connection failed");
}

$error = "";

// 🔹 Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM patients WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        // ✅ Verify password
        if (password_verify($password, $row['password'])) {

            // ✅ Login success → start session
            $_SESSION['patient_id'] = $row['id'];
            $_SESSION['patient_name'] = $row['name'];

            header("Location: patient_dash.php");
            exit;
        } else {
            $error = "❌ Incorrect password";
        }
    } else {
        $error = "❌ Username not found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        .login-section {
            min-height: 100vh;
            background: linear-gradient(
                rgba(13,110,253,0.85),
                rgba(13,110,253,0.85)
            ),
            url("https://images.unsplash.com/photo-1580281657521-6bbcd9f6f7c9") center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            background: #ffffff;
            width: 380px;
            padding: 40px 35px;
            border-radius: 15px;
            box-shadow: 0 20px 45px rgba(0,0,0,0.3);
            text-align: center;
            animation: fadeIn 0.9s ease;
        }

        .login-box h2 {
            color: #0d6efd;
            margin-bottom: 10px;
        }

        .login-text {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 10px;
            border: none;
            border-bottom: 2px solid #ccc;
            font-size: 15px;
            outline: none;
        }

        .input-group label {
            position: absolute;
            top: 50%;
            left: 10px;
            color: #999;
            font-size: 14px;
            transform: translateY(-50%);
            transition: 0.3s;
            pointer-events: none;
        }

        .input-group input:focus + label,
        .input-group input:valid + label {
            top: -5px;
            font-size: 12px;
            color: #0d6efd;
        }

        .input-group input:focus {
            border-color: #0d6efd;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: #0d6efd;
            color: #fff;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.4s;
        }

        .login-btn:hover {
            background: #084298;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(13,110,253,0.4);
        }

        .create-account {
            margin-top: 20px;
            font-size: 14px;
        }

        .create-account a {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 600;
        }

        .create-account a:hover {
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>
<body>

<div class="login-section">
    <div class="login-box">

        <h2>Patient Login</h2>
        <p class="login-text">Login to access your patient dashboard</p>

        <?php if (!empty($error)) { ?>
            <div class="error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <div class="input-group">
                <input type="text" name="username" required>
                <label>Username</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit" class="login-btn">Login</button>
        </form>

        <p class="create-account">
            Don’t have an account?
            <a href="patient_register_action.php">Create Patient Account</a>
        </p>

    </div>
</div>

</body>
</html>
