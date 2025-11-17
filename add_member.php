<?php
include 'db.php';


if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $join_date = $_POST['join_date'];
    $plan_id = $_POST['plan_id'];
    $trainer_id = $_POST['trainer_id'];


    // Insert into members table
    $sql = "INSERT INTO members (name, gender, age, phone, email, join_date, plan_id, trainer_id)
            VALUES ('$name', '$gender', '$age', '$phone', '$email', '$join_date', '$plan_id', '$trainer_id')";


    if ($conn->query($sql) === TRUE) {
        $member_id = $conn->insert_id; // get ID of newly added member


        //  Default password = member's phone number
        $password = $phone;
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);


        // Insert login credentials into users table
        $insert_user = "INSERT INTO users (email, password, role, reference_id)
                        VALUES ('$email', '$hashed_password', 'member', '$member_id')";
        mysqli_query($conn, $insert_user);


        // Success message
        echo "<script>
                alert('✅ Member added successfully! Default login password is their phone number.');
                window.location.href='view_members.php';
              </script>";
    } else {
        echo 'Error: ' . $conn->error;
    }
}
?>




<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Member</title>
    <link rel="stylesheet" href="css/trainer_style.css">
</head>
<body>
 <h2>Add New Member</h2>    
<div class="form-container">
        <form method="POST" action="">


            <label>Name:</label>
            <input type="text" name="name" required>




            <label>Gender:</label>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option>Male</option>
                <option>Female</option>
            </select>




            <label>Age:</label>
            <input type="text" name="age" required>




            <label>Phone:</label>
            <input type="text" name="phone" required>




            <label>Email:</label>
            <input type="email" name="email" required>




            <label>Join Date:</label>
            <input type="date" name="join_date" required>




            <label>Plan ID:</label>
            <input type="number" name="plan_id">




            <label>Trainer ID:</label>
            <input type="number" name="trainer_id">




            <button type="submit" name="submit">Add Member</button>
        </form><br><br>
        <a class="back-btn" href="view_members.php">← Back to Members</a>
    </div>
</body>
</html>


