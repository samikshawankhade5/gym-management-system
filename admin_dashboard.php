<?php
session_start();
include 'db.php';


// Redirect to login if admin is not logged in
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}


$email = $_SESSION['email'];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/plan_style.css">
    <style>
        .dashboard-container {
            max-width: 1000px;
            margin: 60px auto;
            text-align: center;
            color: #fff;
        }


        h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
        }


        .admin-email {
            font-size: 1rem;
            opacity: 0.8;
        }


        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            margin-top: 50px;
        }


        .card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }


        .card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.2);
        }


        .card a {
            text-decoration: none;
            color: #fff;
            font-size: 1.2rem;
            font-weight: 500;
            display: block;
        }


        .logout-btn {
            margin-top: 50px;
            display: inline-block;
            background: #ff4757;
            padding: 10px 25px;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s ease;
        }


        .logout-btn:hover {
            background: #ff6b81;
        }
    </style>
</head>
<body>


<div class="dashboard-container">
    <h1>Welcome, Admin 👋</h1>
    <p class="admin-email">Logged in as: <?php echo $email; ?></p>


    <div class="cards">
        <div class="card"><a href="view_members.php"> <img src="images/group.png" alt="Gym Image" width="40" style="border-radius: 15px; margin: 20px 0 align:center;"> View Members</a></div>
        <div class="card"><a href="view_trainers.php"><img src="images/trainer.png" alt="Gym Image" width="40" style="border-radius: 15px; margin: 20px 0 align: center;"> View Trainers</a></div>
        <div class="card"><a href="view_plan.php"><img src="images/identifier.png" alt="Gym Image" width="40" style="border-radius: 15px; margin: 20px 0 align:center;"> View Plans</a></div>
        <div class="card"><a href="view_payments.php"><img src="images/payroll.png" alt="Gym Image" width="40" style="border-radius: 15px; margin: 20px 0 align:center;">  Manage Payments</a></div>
        <div class="card"><a href="view_assigned_plan.php"><img src="images/task.png" alt="Gym Image" width="40" style="border-radius: 15px; margin: 20px 0 align:center;"> Assigned Plans </a></div>
        <div class="card"><a href="admin_view_trainer_attendance.php"><img src="images/immigration.png" alt="Gym Image" width="40" style="border-radius: 15px; margin: 20px 0 align:center;"> Trainer Attendance </a></div>
        <div class="card"><a href="view_trainer_salary.php"><img src="images/bonus.png" alt="Gym Image" width="40" style="border-radius: 15px; margin: 20px 0 align:center;">  Salary Management </a></div>
        <div class="card"><a href="reports.php"><img src="images/report.png" alt="Gym Image" width="40" style="border-radius: 15px; margin: 20px 0 align:center;">  Reports </a></div>
    </div>


    <a href="logout.php" class="logout-btn">Logout</a>
</div>


</body>
</html>




