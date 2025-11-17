<?php
include 'db.php';


// ===== AUTO ATTENDANCE FOR TRAINERS =====
$today = date('Y-m-d');


// Fetch all trainers
$trainers = $conn->query("SELECT trainer_id FROM trainers");


// Loop through trainers and mark attendance if not marked
while ($t = $trainers->fetch_assoc()) {
    $trainer_id = $t['trainer_id'];


    $check = $conn->query("SELECT * FROM trainer_attendance WHERE trainer_id='$trainer_id' AND date='$today'");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO trainer_attendance (trainer_id, date, status) VALUES ('$trainer_id', '$today', 'Present')");
    }
}


// ===== DASHBOARD STATS =====
$member_count = $conn->query("SELECT COUNT(*) AS total FROM members")->fetch_assoc()['total'];
$trainer_count = $conn->query("SELECT COUNT(*) AS total FROM trainers")->fetch_assoc()['total'];
$plan_count = $conn->query("SELECT COUNT(*) AS total FROM plans")->fetch_assoc()['total'];
$payment_sum = $conn->query("SELECT IFNULL(SUM(amount), 0) AS total FROM payments")->fetch_assoc()['total'];


// Trainer attendance summary for today
$present_trainers = $conn->query("SELECT COUNT(*) AS total FROM trainer_attendance WHERE date='$today'")->fetch_assoc()['total'];


// Fetch recent payments
$recent_payments = $conn->query("
    SELECT p.payment_id, m.name AS member_name, pl.plan_name, p.amount, p.payment_date
    FROM payments p
    JOIN members m ON p.member_id = m.member_id
    JOIN plans pl ON p.plan_id = pl.plan_id
    ORDER BY p.payment_date DESC
    LIMIT 5
");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #1d2671, #c33764);
            color: #fff;
            margin: 0;
            padding: 0;
        }


        h1 {
            text-align: center;
            margin-top: 30px;
            font-size: 2.2rem;
        }


        .dashboard-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            width: 90%;
            margin: 40px auto;
        }


        .card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            text-align: center;
            padding: 30px 20px;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }


        .card:hover {
            transform: translateY(-5px);
        }


        .card h2 {
            font-size: 2.5rem;
            margin: 10px 0;
        }


        .card p {
            font-size: 1.1rem;
            letter-spacing: 1px;
        }


        .recent-section {
            width: 90%;
            margin: 50px auto;
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 20px;
        }


        .recent-section h2 {
            text-align: center;
            margin-bottom: 20px;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            color: #fff;
        }


        th, td {
            padding: 12px;
            text-align: center;
        }


        th {
            background: rgba(255, 255, 255, 0.2);
        }


        tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
    </style> <?php include 'navbar.php'; ?>

</head>
<body>
    <h1>Admin Report</h1>
    <br>
   

    <div class="dashboard-container">
        <div class="card">
            <p>Total Members</p>
            <h2><?php echo $member_count; ?></h2>
        </div>
        <div class="card">
            <p>Total Trainers</p>
            <h2><?php echo $trainer_count; ?></h2>
        </div>
        <div class="card">
            <p>Total Plans</p>
            <h2><?php echo $plan_count; ?></h2>
        </div>
        <div class="card">
            <p>Total Payments (₹)</p>
            <h2><?php echo number_format($payment_sum, 2); ?></h2>
        </div>
        <div class="card">
            <p>Trainers Present Today</p>
            <h2><?php echo "$present_trainers / $trainer_count"; ?></h2>
        </div>
    </div>


    <div class="recent-section">
        <h2>Recent Payments</h2>
        <table>
            <tr>
                <th>Payment ID</th>
                <th>Member</th>
                <th>Plan</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
            <?php
            if ($recent_payments->num_rows > 0) {
                while ($row = $recent_payments->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['payment_id']}</td>
                            <td>{$row['member_name']}</td>
                            <td>{$row['plan_name']}</td>
                            <td>₹{$row['amount']}</td>
                            <td>{$row['payment_date']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No recent payments</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>



