<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'member') {
    header("Location: member_login.php");
    exit;
}

$email = $_SESSION['email'];
$query = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    
    // Handle image upload
    if (!empty($_FILES['profile_picture']['name'])) {
        $image_name = time() . '_' . $_FILES['profile_picture']['name'];
        $target = "uploads/" . $image_name;
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target);
    } else {
        $image_name = $user['profile_picture'];
    }

    $update = "UPDATE users SET name='$name', contact='$contact', profile_picture='$image_name' WHERE email='$email'";
    mysqli_query($conn, $update);
    header("Location: view_profile.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="edit-container">
        <h2>Edit Profile</h2>
        <form method="post" enctype="multipart/form-data">
            <label>Name:</label>
            <input type="text" name="name" value="<?= $user['name'] ?>" required>

            <label>Email:</label>
            <input type="email" value="<?= $user['email'] ?>" readonly>

            <label>Contact:</label>
            <input type="text" name="contact" value="<?= $user['contact'] ?>" required>

            <label>Profile Picture:</label>
            <input type="file" name="profile_picture">

            <?php if (!empty($user['profile_picture'])): ?>
                <img src="uploads/<?= $user['profile_picture'] ?>" width="100">
            <?php endif; ?>

            <button type="submit" name="update">Update</button>
        </form>
    </div>
</body>
</html>
