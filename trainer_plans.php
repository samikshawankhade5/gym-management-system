<?php
session_start();
include 'db.php';

// Restrict access to trainers only
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'trainer') {
    header("Location: trainer_login.php");
    exit();
}

// Fetch all plans
$sql = "SELECT * FROM plans";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trainer Plans</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #1d2671, #c33764);
            color: #fff;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            margin: 0;
            font-size: 22px;
        }

        .navbar ul {
            list-style: none;
            display: flex;
            gap: 20px;
            margin: 0;
            padding: 0;
        }

        .navbar ul li a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
        }

        .navbar ul li a:hover {
            text-decoration: underline;
        }

        .logout-btn {
            background: #ff4d6d;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            color: #fff;
            cursor: pointer;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #ff1e50;
        }

        .container {
            max-width: 900px;
            margin: 70px auto;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0,0,0,0.4);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding: 10px;
            text-align: left;
        }

        th {
            font-size: 16px;
            border-bottom: 2px solid rgba(255,255,255,0.4);
        }

        h2 {
            text-align: center;
        }

        .no-data {
            text-align: center;
            margin-top: 20px;
            font-style: italic;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Trainer Panel</h2>
        <ul>
            <li><a href="trainer_dashboard.php">Dashboard</a></li>
            <li><a href="trainer_attendance.php">Attendance</a></li>
            <li><a href="trainer_members.php">Members</a></li>
            <li><a href="trainer_plans.php">Plans</a></li>
        </ul>
        <form action="trainer_logout.php" method="post" style="margin: 0;">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="container">
        <h2>Available Plans</h2>

        <?php if ($result->num_rows > 0) { ?>
        <table>
            <tr>
                <th>Plan ID</th>
                <th>Plan Name</th>
                <th>Duration (Months)</th>
                <th>Amount (₹)</th>
                <th>Description</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['plan_id']; ?></td>
                <td><?php echo $row['plan_name']; ?></td>
                <td><?php echo $row['duration_months']; ?></td>
                <td><?php echo $row['amount']; ?></td>
                <td><?php echo $row['description']; ?></td>
            </tr>
            <?php } ?>
        </table>
        <?php } else { ?>
            <p class="no-data">No plans found.</p>
        <?php } ?>
    </div>

</body>
</html>
