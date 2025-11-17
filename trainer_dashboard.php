<?php
session_start();
include 'db.php';

// Restrict access
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'trainer') {
    header("Location: trainer_login.php");
    exit();
}

$trainer_id = $_SESSION['reference_id'];

// Fetch trainer profile picture
$trainer_sql = "SELECT profile_picture, name FROM trainers WHERE trainer_id='$trainer_id'";
$trainer_res = $conn->query($trainer_sql);
$trainer_data = $trainer_res->fetch_assoc();

$profile_pic = $trainer_data['profile_picture'];
$trainer_name = $trainer_data['name'];

if (!$profile_pic) {
    $profile_pic = "images/default_user.png"; // fallback
}

// Fetch stats
$total_members = $conn->query("SELECT COUNT(*) AS total FROM members WHERE trainer_id='$trainer_id'")
                     ->fetch_assoc()['total'];

$total_attendance = $conn->query("SELECT COUNT(*) AS total FROM trainer_attendance WHERE trainer_id='$trainer_id'")
                          ->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Trainer Dashboard</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #1d2671, #c33764);
        color: #fff;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }

    /* Adjust spacing below navbar */
    .main-content {
        max-width: 2000px;
        margin: 120px auto 50px auto;
        text-align: center;
        padding: 0 20px;
    }

    /* Profile Picture Circle */
    .profile-wrapper {
        width: 150px;
        height: 150px;
        margin: 0 auto 25px auto;
        border-radius: 50%;
        border: 4px solid #010101ff;
        overflow: hidden;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .profile-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    h2 {
        font-size: 26px;
        margin-bottom: 40px;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        justify-content: center;
    }

    .card {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0 20px rgba(255,255,255,0.3);
    }

    .card h3 {
        font-size: 22px;
        margin-bottom: 10px;
    }

    .card p {
        font-size: 18px;
        margin-bottom: 15px;
    }

    .card a {
        color: white;
        text-decoration: none;
        padding: 8px 15px;
        border-radius: 10px;
        transition: 0.3s;
        font-weight: 500;
    }

    .quote {
        margin-top: 80px;
        font-size: 18px;
        font-style: italic;
        color: #ffe7b3;
        background: rgba(255, 255, 255, 0.08);
        display: inline-block;
        padding: 15px 30px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(255,255,255,0.1);
    }

    footer {
        margin-top: 100px;
        background: rgba(0, 0, 0, 0.2);
        padding: 15px 0;
        font-size: 14px;
        color: #ddd;
        letter-spacing: 0.5px;
    }
</style>
</head>
<body>

<?php include 'trainer_navbar.php'; ?>

<div class="main-content">

    <!-- Profile Picture Circle -->
    <div class="profile-wrapper">
        <img src="<?php echo $profile_pic; ?>" alt="Profile Picture">
    </div>

    <h2>Welcome, <?php echo htmlspecialchars($trainer_name); ?>!</h2>

    <div class="cards">

        <div class="card">
            <a href="trainer_members.php">
                <img src="images/group.png" width="40" style="border-radius:15px; margin:20px 0;">
                <h3>My Members</h3>
                <p><?php echo $total_members; ?> Total</p>
                <a href="trainer_members.php">View Members</a>
            </a>
        </div>

        <div class="card">
            <a href="trainer_attendance.php">
                <img src="images/immigration.png" width="40" style="border-radius:15px; margin:20px 0;">
                <h3>Attendance</h3>
                <p><?php echo $total_attendance; ?> Days Marked</p>
                <a href="trainer_attendance.php">Mark Attendance</a>
            </a>
        </div>

        <div class="card">
            <a href="trainer_profile.php">
                <img src="images/trainer.png" width="40" style="border-radius:15px; margin:20px 0;">
                <h3>Profile</h3>
                <p>View My Details</p>
                <a href="trainer_profile.php">View Profile</a>
            </a>
        </div>

    </div>

    <div class="quote">
        "Discipline beats motivation — every single day. Keep training hard, the results will follow."
    </div>
</div>

<footer>
    © 2025 <span>Gym Management System</span> | Built with ❤️ for Trainers
</footer>

</body>
</html>
