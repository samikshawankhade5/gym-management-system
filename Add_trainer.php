<?php
include 'db.php';


if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $specialization = $_POST['specialization'];
    $salary = $_POST['salary'];


    // 1️⃣ Insert into trainers table
    $sql = "INSERT INTO trainers (name, email, phone, specialization, salary)
            VALUES ('$name', '$email', '$phone', '$specialization', '$salary')";


    if ($conn->query($sql) === TRUE) {
        $trainer_id = $conn->insert_id; // get the newly created trainer id


        // 2️⃣ Default password = trainer's phone number
        $password = $phone;
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);


        // 3️⃣ Insert into users table
        $insert_user = "INSERT INTO users (email, password, role, reference_id)
                        VALUES ('$email', '$hashed_password', 'trainer', '$trainer_id')";
        mysqli_query($conn, $insert_user);


        // 4️⃣ Success message + redirect
        echo "<script>
                alert('✅ Trainer added successfully! Default login password is their phone number.');
                window.location.href='view_trainers.php';
              </script>";
    } else {
        echo 'Error: ' . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Trainer</title>
  <link rel="stylesheet" href="css/trainer_style.css">
</head>
<body>


  <div class="container">
    <h1 class="title">Add New Trainer</h1>


    <form method="POST" class="form-box">


      <div class="input-group">
        <label>Name</label>
        <input type="text" name="name" required>
      </div>


      <div class="input-group">
        <label>Email</label>
         <input type="email" name="email" required>
      </div>


      <div class="input-group">
        <label>Phone</label>
        <input type="text" name="phone" required>
      </div>


      <div class="input-group">
        <label>Specialization</label>
        <input type="text" name="specialization" required>
      </div>


      <div class="input-group">
        <label>Salary</label>
        <input type="text" name="salary" required>
      </div>


     <button type="submit" name="submit" class="btn">Add Trainer</button>


    </form>
  </div>


</body>
</html>


