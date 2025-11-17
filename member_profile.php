<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'member') {
    header("Location: member_login.php");
    exit();
}

$member_id = $_SESSION['reference_id'];

$sql = "SELECT * FROM members WHERE member_id='$member_id'";
$result = $conn->query($sql);
$member = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<style>
    body {
        font-family: Poppins, sans-serif;
        background: linear-gradient(135deg, #1d2671, #c33764);
        color: #fff;
        margin: 0;
        padding: 0;
        text-align: center;
    }
    .container {
        margin: 80px auto;
        width: 420px;
        background: rgba(255,255,255,0.12);
        padding: 30px;
        border-radius: 20px;
        backdrop-filter: blur(10px);
        box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }
    img {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
    }
    a.btn {
        display: inline-block;
        padding: 10px 20px;
        background: #00c6ff;
        color: #fff;
        border-radius: 10px;
        margin-top: 15px;
        text-decoration: none;
        transition: 0.3s;
    }
    a.btn:hover {
        background: #0072ff;
        box-shadow: 0 0 10px rgba(0,114,255,0.6);
    }
</style>
</head>
<body>

<div class="container">
    <h2>My Profile</h2>

    <img src="<?php echo $member['profile_picture'] ? $member['profile_picture'] : 'default_member.png'; ?>">

    <h3><?php echo $member['name']; ?></h3>
    <p><b>Email:</b> <?php echo $member['email']; ?></p>
    <p><b>Contact:</b> <?php echo $member['phone']; ?></p>

    <a href="edit_member_profile.php" class="btn">Edit Profile</a>
</div>

</body>
</html>
