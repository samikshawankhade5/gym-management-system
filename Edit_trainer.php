<?php
include 'db.php';
$row = [];


if (isset($_GET['trainer_id']) && !empty($_GET['trainer_id'])) {
    $trainer_id = intval($_GET['trainer_id']);


    // Fetch trainer details
    $sql = "SELECT * FROM trainers WHERE trainer_id = $trainer_id";
    $result = $conn->query($sql);


    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "<script>alert('Trainer not found!'); window.location.href='view_trainers.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Invalid access!'); window.location.href='view_trainers.php';</script>";
    exit;
}


// Update trainer details
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $specialization = $_POST['specialization'];
    $salary = $_POST['salary'];


    $update_sql = "UPDATE trainers SET
                   name='$name',
                   phone='$phone',  
                   specialization='$specialization',
                   salary='$salary'
                   WHERE trainer_id=$trainer_id";


    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Trainer updated successfully!'); window.location.href='view_trainers.php';</script>";
    } else {
        echo "<script>alert('Error updating trainer: " . $conn->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Trainer</title>
  <link rel="stylesheet" href="css/style.css"> <!-- use your dark glass theme -->
</head>
<body>
  <div class="form-container">
    <h2>Edit Trainer</h2>
    <form method="POST">
      <label>Name:</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>


      <label>Phone:</label>
      <input type="text" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" required>


      <label>Specialization:</label>
      <input type="text" name="specialization" value="<?php echo htmlspecialchars($row['specialization']); ?>" required>


      <label>Salary:</label>
      <input type="text" name="salary" value="<?php echo htmlspecialchars($row['salary']); ?>" required>


      <button type="submit" name="update" class="btn">Update Trainer</button>
      <a href="view_trainers.php" class="back-btn">← Back</a>
    </form>
  </div>
</body>
</html>


