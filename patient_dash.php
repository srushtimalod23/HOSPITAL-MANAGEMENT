<?php
session_start();
include 'db.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: patient_login.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];

/* Fetch patient profile */
$patient_q = mysqli_query($conn, "SELECT * FROM patients WHERE id='$patient_id'");
$patient = mysqli_fetch_assoc($patient_q);

$msg = "";

/* Book Appointment */
if (isset($_POST['book_appointment'])) {
    $fullname = $_POST['fullname'];
    $for_whom = $_POST['for_whom'];
    $age      = $_POST['age'];
    $issue    = $_POST['issue'];
    $date     = $_POST['date'];
    $time     = $_POST['time'];
    $doctor   = $_POST['doctor'];

    $insert = "INSERT INTO appointments
    (patient_id, fullname, for_whom, age, issue, date, time, doctor)
    VALUES
    ('$patient_id','$fullname','$for_whom','$age','$issue','$date','$time','$doctor')";

    if (mysqli_query($conn, $insert)) {
        $msg = "Appointment booked successfully!";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}

/* Fetch appointments */
$appointments = mysqli_query(
    $conn,
    "SELECT * FROM appointments WHERE patient_id='$patient_id' ORDER BY date,time"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Patient Dashboard</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{
    min-height:100vh;
    background:linear-gradient(135deg,#0d6efd,#20c997);
    padding:30px;
}

.header{
    background:rgba(255,255,255,0.15);
    color:#fff;
    padding:25px;
    border-radius:16px;
    margin-bottom:25px;
}

.card{
    background:#fff;
    padding:22px;
    border-radius:18px;
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
    margin-bottom:25px;
}

h3{color:#0d6efd;margin-bottom:15px;}

.input-group{margin-bottom:14px;}
input,select{
    width:100%;
    padding:11px;
    border:none;
    border-bottom:2px solid #ccc;
    outline:none;
}
input:focus,select:focus{border-color:#0d6efd;}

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

table{width:100%;border-collapse:collapse;}
th,td{padding:12px;text-align:left;}
th{background:#0d6efd;color:#fff;}
tr:nth-child(even){background:#f5f7fa;}

.status{
    padding:6px 14px;
    border-radius:20px;
    color:#fff;
    font-size:13px;
    font-weight:bold;
}
.Pending{background:orange;}
.Accepted{background:green;}
.Rejected{background:red;}

.msg{text-align:center;color:green;margin-bottom:10px;}
.empty{text-align:center;color:#666;}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h2>👤 Welcome, <?php echo htmlspecialchars($patient['name']); ?></h2>
    <p>Patient Dashboard</p>
</div>

<!-- PROFILE -->
<div class="card">
    <h3>Patient Profile</h3>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($patient['name']); ?></p>
    <p><strong>Username:</strong> <?php echo htmlspecialchars($patient['username']); ?></p>
</div>

<!-- BOOK APPOINTMENT -->
<div class="card">
    <h3>➕ Book New Appointment</h3>

    <?php if($msg){ echo "<div class='msg'>$msg</div>"; } ?>

    <form method="POST">
        <div class="input-group">
            <input type="text" name="fullname" value="<?php echo htmlspecialchars($patient['name']); ?>" required>
        </div>

        <div class="input-group">
            <select name="for_whom" required>
                <option value="">Booking For</option>
                <option>Self</option>
                <option>Relative</option>
            </select>
        </div>

        <div class="input-group">
            <input type="number" name="age" placeholder="Age" required>
        </div>

        <div class="input-group">
            <input type="text" name="issue" placeholder="Issue" required>
        </div>

        <div class="input-group">
            <input type="date" name="date" required>
        </div>

        <div class="input-group">
            <input type="time" name="time" required>
        </div>

        <div class="input-group">
            <select name="doctor" required>
                <option value="">Select Doctor</option>
                <option>Rohit</option>
                <option>Virat</option>
                <option>Sachin</option>
            </select>
        </div>

        <button name="book_appointment">Book Appointment</button>
    </form>
</div>

<!-- APPOINTMENTS -->
<div class="card">
    <h3>📋 My Appointments</h3>

    <table>
        <tr>
            <th>Doctor</th>
            <th>Issue</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
        </tr>

        <?php
        if (mysqli_num_rows($appointments) > 0) {
            while ($row = mysqli_fetch_assoc($appointments)) {
        ?>
        <tr>
            <td><?= $row['doctor']; ?></td>
            <td><?= $row['issue']; ?></td>
            <td><?= $row['date']; ?></td>
            <td><?= $row['time']; ?></td>
            <td><span class="status <?= $row['status']; ?>"><?= $row['status']; ?></span></td>
        </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='5' class='empty'>No appointments found</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>