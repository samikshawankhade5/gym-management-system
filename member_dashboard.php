<?php
session_start();
include 'db.php';

// Redirect if member not logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: member_login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Fetch profile picture + name
$sql = "SELECT profile_picture, name FROM members WHERE member_id='$member_id'";
$result = $conn->query($sql);
$member = $result->fetch_assoc();

// If no profile picture → use default
$profile_picture = !empty($member['profile_picture']) ? $member['profile_picture'] : "default_member.png";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Member Dashboard</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #1d2671, #c33764);
            color: #fff;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            text-align: center;
            margin-top: 100px;
            flex-grow: 1;
        }

        /* CENTER PROFILE PICTURE */
        .profile-pic {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid #fff;
            box-shadow: 0 0 10px rgba(255,255,255,0.4);
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .card {
            background: rgba(255, 255, 255, 0.12);
            padding: 35px;
            border-radius: 25px;
            display: inline-block;
            width: 280px;
            height: 160px;
            margin: 25px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-6px);
            background: rgba(255,255,255,0.18);
        }

        .card h3 {
            margin-top: 25px;
            font-size: 22px;
            color: #fff;
        }

        a {
            text-decoration: none;
            color: #fff;
        }

        footer {
            background: rgba(0, 0, 0, 0.2);
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #eee;
        }
    </style>
</head>
<body>

<?php include 'member_navbar.php'; ?>

<div class="container">

    <!-- CENTERED PROFILE PIC -->
    <img src="uploads/<?php echo $profile_picture; ?>" class="profile-pic" alt="Profile Picture">

    <h1>Welcome, <?php echo $member['name']; ?> 👋</h1>
    <p>Your personalized fitness portal</p>

    <div>
        <a href="view_workout_plan.php">
            <div class="card">
                <h3>🏋️ Workout Plan</h3>
                <p>View your customized workout schedule</p>
            </div>
        </a>

        <a href="view_diet_plan.php">
            <div class="card">
                <h3>🥗 Diet Plan</h3>
                <p>Check your nutrition and meal guide</p>
            </div>
        </a>

        <a href="member_payment.php">
            <div class="card">
                <h3>💰 Payments</h3>
                <p>View payment history and invoices</p>
            </div>
        </a>
    </div>

</div>

<footer>
    <p>Stay committed to your fitness goals!</p>
    <p>© <?php echo date('Y'); ?> Gym Management System | All rights reserved.</p>
</footer>

</body>
</html>
