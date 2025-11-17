<?php
session_start();
include 'db.php';
include 'member_navbar.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: member_login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

$sql = "SELECT * FROM members WHERE member_id='$member_id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $phone = $_POST['phone'];

    // profile pic upload
    if (!empty($_FILES['profile_picture']['name'])) {
        $filename = time() . "_" . $_FILES['profile_picture']['name'];
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], "uploads/$filename");
    } else {
        $filename = $row['profile_picture']; // keep old picture
    }

    $update = "UPDATE members SET name='$name', phone='$phone', profile_picture='$filename' WHERE member_id='$member_id'";
    $conn->query($update);

    header("Location: member_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Profile</title>
<style>
body {
    background: linear-gradient(135deg,#1d2671,#c33764);
    font-family: "Poppins", sans-serif;
    color: white;
}

.container {
    width: 450px;
    margin: 40px auto;
    padding: 25px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border-radius: 18px;
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
}

input, button {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
}

button {
    background: #6a11cb;
    color: white;
    font-weight: bold;
    cursor: pointer;
}
button:hover {
    background: #2575fc;
}
</style>
</head>

<body>

<div class="container">
    <h2>Edit Profile</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>

        <label>Profile Picture</label>
        <input type="file" name="profile_picture">

        <button type="submit" name="update">Update Profile</button>
    </form>
</div>

</body>
</html>
