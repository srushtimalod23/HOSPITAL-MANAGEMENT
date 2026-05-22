<?php
session_start();
include 'db.php';

if (!isset($_SESSION['doctor_name'])) {
    header("Location: doctor_login.php");
    exit();
}

$doctor = $_SESSION['doctor_name'];

/* Accept / Reject Action */
if (isset($_GET['action'], $_GET['id'])) {
    $id = $_GET['id'];
    $status = ($_GET['action'] == 'accept') ? 'Accepted' : 'Rejected';
    mysqli_query($conn, "UPDATE appointments SET status='$status' WHERE id=$id");
    header("Location: doctor_dash.php");
    exit();
}

/* Fetch appointments */
$pending = mysqli_query($conn, "SELECT * FROM appointments WHERE doctor='$doctor' AND status='Pending'");
$all = mysqli_query($conn, "SELECT * FROM appointments WHERE doctor='$doctor' ORDER BY date,time");
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctor Dashboard</title>

<style>
@keyframes fadeIn {
    from { opacity:0; transform:translateY(20px); }
    to { opacity:1; transform:translateY(0); }
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#0d6efd,#6f42c1);
    padding:30px;
}

/* Header */
.header{
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(12px);
    color:#fff;
    padding:25px;
    border-radius:16px;
    animation:fadeIn 0.6s ease;
    margin-bottom:25px;
}

/* Cards */
.card{
    background:rgba(255,255,255,0.95);
    padding:22px;
    border-radius:18px;
    box-shadow:0 20px 40px rgba(0,0,0,0.25);
    margin-bottom:25px;
    animation:fadeIn 0.8s ease;
}

.card h3{
    color:#6f42c1;
    margin-bottom:15px;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    text-align:left;
}

th{
    background:#6f42c1;
    color:#fff;
}

tr:nth-child(even){
    background:#f6f6f6;
}

tr:hover{
    background:#ecebff;
}

/* Buttons */
.btn{
    padding:7px 14px;
    border-radius:20px;
    text-decoration:none;
    color:#fff;
    font-size:14px;
    transition:0.3s;
}

.accept{
    background:linear-gradient(45deg,#28a745,#5dd39e);
}

.reject{
    background:linear-gradient(45deg,#dc3545,#ff6b6b);
}

.btn:hover{
    transform:scale(1.08);
}

/* Status */
.status{
    padding:6px 14px;
    border-radius:20px;
    color:#fff;
    font-weight:bold;
    font-size:13px;
}

.Pending{ background:orange; }
.Accepted{ background:green; }
.Rejected{ background:red; }

.empty{
    text-align:center;
    color:#666;
}
</style>

<script>
function confirmAction(action) {
    let msg = action === 'accept'
        ? "Are you sure you want to ACCEPT this appointment?"
        : "Are you sure you want to REJECT this appointment?";
    return confirm(msg);
}
</script>

</head>
<body>

<div class="header">
    <h2>👨‍⚕️ Welcome Dr. <?php echo htmlspecialchars($doctor); ?></h2>
    <p>Manage your appointments efficiently</p>
</div>

<!-- Doctor Profile -->
<div class="card">
    <h3>Doctor Profile</h3>
    <p><strong>Name:</strong> Dr. <?php echo htmlspecialchars($doctor); ?></p>
    <p><strong>Specialization:</strong> General Physician</p>
</div>

<!-- Pending Appointments -->
<div class="card">
    <h3>⏳ Pending Appointments</h3>
    <table>
        <tr>
            <th>Patient</th>
            <th>Age</th>
            <th>Issue</th>
            <th>Date</th>
            <th>Time</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($pending) > 0) {
            while ($row = mysqli_fetch_assoc($pending)) {
        ?>
        <tr>
            <td><?= $row['fullname']; ?></td>
            <td><?= $row['age']; ?></td>
            <td><?= $row['issue']; ?></td>
            <td><?= $row['date']; ?></td>
            <td><?= $row['time']; ?></td>
            <td>
                <a class="btn accept"
                   href="?action=accept&id=<?= $row['id']; ?>"
                   onclick="return confirmAction('accept');">Accept</a>

                <a class="btn reject"
                   href="?action=reject&id=<?= $row['id']; ?>"
                   onclick="return confirmAction('reject');">Reject</a>
            </td>
        </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='6' class='empty'>No pending appointments</td></tr>";
        }
        ?>
    </table>
</div>

<!-- All Appointments -->
<div class="card">
    <h3>📋 All Appointments</h3>
    <table>
        <tr>
            <th>Patient</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($all)) { ?>
        <tr>
            <td><?= $row['fullname']; ?></td>
            <td><?= $row['date']; ?></td>
            <td><?= $row['time']; ?></td>
            <td><span class="status <?= $row['status']; ?>"><?= $row['status']; ?></span></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>