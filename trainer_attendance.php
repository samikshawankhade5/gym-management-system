<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';
include 'trainer_navbar.php';

// Restrict access to trainers only
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'trainer') {
    header("Location: trainer_login.php");
    exit();
}

$trainer_id = $_SESSION['reference_id'];
$date = date("Y-m-d");

// Safety check
if (empty($trainer_id)) {
    die("<script>alert('Trainer ID not found in session. Please log in again.'); window.location='trainer_login.php';</script>");
}

// When attendance button clicked
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['status'])) {
    $status = $_POST['status'];

    
    $check = $conn->query("SELECT * FROM trainer_attendance 
                           WHERE trainer_id='$trainer_id' 
                           AND date='$date'");

    if ($check && $check->num_rows > 0) {
        echo "<script>alert('✅ Attendance already marked for today!');</script>";
    } else {
        $sql = "INSERT INTO trainer_attendance (trainer_id, date, status) 
                VALUES ('$trainer_id', '$date', '$status')";
        if ($conn->query($sql)) {
            echo "<script>alert('✅ Attendance marked as $status successfully!');</script>";
        } else {
            echo "<script>alert('❌ Error marking attendance: " . $conn->error . "');</script>";
        }
    }
}

// Fetch attendance records
$result = $conn->query("SELECT * FROM trainer_attendance WHERE trainer_id='$trainer_id' ORDER BY date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trainer Attendance</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #1d2671, #c33764);
            color: #fff;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .container {
            max-width: 700px;
            margin: 100px auto;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0,0,0,0.4);
            text-align: center;
        }

        h2 {
            color: #ffdf6c;
            margin-bottom: 10px;
        }

        .btn-group {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        button {
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .present { background: #28a745; color: #fff; }
        .absent { background: #dc3545; color: #fff; }
        button:hover { opacity: 0.9; }

        table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }

        th, td {
            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding: 10px;
        }

        th {
            text-align: left;
            color: #ffdf6c;
        }

        td { text-transform: capitalize; }

        .back-btn {
            display: block;
            margin: 30px auto 10px;
            background: #00c6ff;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            transition: 0.3s;
            width: fit-content;
        }

        .back-btn:hover {
            background: #00a2e8;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Mark Attendance for Today</h2>
    <p>Date: <?php echo $date; ?></p>

    <form method="POST">
        <div class="btn-group">
            <button type="submit" name="status" value="Present" class="present">Mark Present</button>
            <button type="submit" name="status" value="Absent" class="absent">Mark Absent</button>
        </div>
    </form>

    <h3 style="margin-top:30px;">Previous Attendance</h3>
    <table>
        <tr>
            <th>Date</th>
            <th>Status</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr><td>{$row['date']}</td><td>{$row['status']}</td></tr>";
            }
        } else {
            echo "<tr><td colspan='2'>No attendance records found.</td></tr>";
        }
        ?>
    </table>

    <a href="trainer_dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>
