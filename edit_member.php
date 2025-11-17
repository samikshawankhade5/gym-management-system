<?php
include 'db.php';


// Fetch existing member details
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM members WHERE member_id = $id";
    $result = $conn->query($sql);
    $member = $result->fetch_assoc();
}


// Update record
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $join_date = $_POST['join_date'];
    $plan_id = $_POST['plan_id'];
    $trainer_id = $_POST['trainer_id'];


    $update_sql = "UPDATE members SET
                    name='$name', gender='$gender', age='$age', phone='$phone',
                    email='$email', join_date='$join_date', plan_id='$plan_id', trainer_id='$trainer_id'
                    WHERE member_id=$id";


    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('✅ Member updated successfully!'); window.location.href='view_members.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Member</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>


    <h2>Edit Member Details</h2>


    <div class="form-container">
        <form method="POST">
           
            <label>Name:</label>
            <input type="text" name="name" value="<?php echo $member['name']; ?>" required>


            <label>Gender:</label>
            <select name="gender" required>
                <option value="Male" <?php if($member['gender']=="Male") echo "selected"; ?>>Male</option>
                <option value="Female" <?php if($member['gender']=="Female") echo "selected"; ?>>Female</option>
            </select>


            <label>Age:</label>
            <input type="number" name="age" value="<?php echo $member['age']; ?>" required>


            <label>Phone:</label>
            <input type="text" name="phone" value="<?php echo $member['phone']; ?>" required>


            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $member['email']; ?>" required>


            <label>Join Date:</label>
            <input type="date" name="join_date" value="<?php echo $member['join_date']; ?>" required>


            <label>Plan ID:</label>
            <input type="number" name="plan_id" value="<?php echo $member['plan_id']; ?>">


            <label>Trainer ID:</label>
            <input type="number" name="trainer_id" value="<?php echo $member['trainer_id']; ?>">


            <div class="form-buttons">
                <button class="add-btn" type="submit" name="update">Update</button>
                <a href="view_members.php" class="back-btn">Cancel</a>
            </div>
        </form>
    </div>


</body>
</html>


s