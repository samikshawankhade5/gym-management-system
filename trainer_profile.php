<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'trainer') {
    header("Location: trainer_login.php");
    exit();
}

$trainer_id = $_SESSION['reference_id'];

$sql = "SELECT * FROM trainers WHERE trainer_id = '$trainer_id'";
$result = $conn->query($sql);
$trainer = $result->fetch_assoc();

$profile_pic = $trainer['profile_picture'];

if (!$profile_pic) {
    $profile_pic = "images/default_user.png";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Trainer Profile</title>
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
        margin: 120px auto;
        width: 450px;
        background: rgba(255,255,255,0.12);
        padding: 40px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 0 25px rgba(0,0,0,0.3);
    }

    .profile-pic {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto 20px;
        border: 4px solid #ffdf6c;
    }

    .profile-pic img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .btn-container {
        margin-top: 25px;
        display: flex;
        justify-content: center;
        gap: 20px;
    }

    .btn {
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        color: #fff;
        font-weight: 600;
    }

    .edit-btn {
        background: #00c6ff;
    }

    .back-btn {
        background: #ff4b5c;
    }
</style>
</head>

<body>

<?php include 'trainer_navbar.php'; ?>

<div class="container">
    
    <div class="profile-pic">
        <img src="<?php echo $profile_pic; ?>" alt="Profile Photo">
    </div>

    <h2><?php echo htmlspecialchars($trainer['name']); ?></h2>

    <p><b>Email:</b> <?php echo htmlspecialchars($trainer['email']); ?></p>
    <p><b>Phone:</b> <?php echo htmlspecialchars($trainer['phone']); ?></p>
    <p><b>Specialization:</b> <?php echo htmlspecialchars($trainer['specialization']); ?></p>

    <div class="btn-container">
        <a href="edit_trainer_profile.php" class="btn edit-btn">Edit Profile</a>
        <a href="trainer_dashboard.php" class="btn back-btn">Back</a>
    </div>
</div>

</body>
</html>
