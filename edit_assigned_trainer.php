<?php
include 'db.php';

// Get assignment ID from URL
if (!isset($_GET['id'])) {
    die("Assignment ID not provided.");
}
$id = $_GET['id'];

// Fetch current assignment details
$sql = "SELECT * FROM member_trainers WHERE id = '$id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Assignment not found.");
}
$row = $result->fetch_assoc();

// Fetch all trainers for dropdown
$trainers = $conn->query("SELECT trainer_id, name FROM trainers");

// Update when submitted
if (isset($_POST['update'])) {
    $new_trainer_id = $_POST['trainer_id'];
    $update = "UPDATE member_trainers SET trainer_id='$new_trainer_id' WHERE id='$id'";
    if ($conn->query($update)) {
        echo "<script>alert('Trainer updated successfully!'); window.location='view_assigned_trainers.php';</script>";
    } else {
        echo "<script>alert('Error updating trainer.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Assigned Trainer</title>
<style>
body {
  font-family: "Poppins", sans-serif;
  background: linear-gradient(135deg, #1d2671, #c33764);
  color: #fff;
  margin: 0;
  padding: 0;
  text-align: center;
}

.container {
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  padding: 30px;
  width: 400px;
  margin: 100px auto;
  border-radius: 20px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.4);
}

select, button {
  width: 80%;
  padding: 10px;
  margin: 10px 0;
  border-radius: 8px;
  border: none;
  font-family: "Poppins";
}

button {
  background-color: #007bff;
  color: white;
  font-weight: 500;
  cursor: pointer;
  transition: 0.3s;
}
button:hover { background-color: #0056b3; }

a {
  color: #ffdf6c;
  text-decoration: none;
}
</style>
</head>
<body>

<div class="container">
  <h2>Edit Assigned Trainer</h2>

  <form method="POST">
    <label>Change Trainer:</label><br>
    <select name="trainer_id" required>
      <option value="">--Select Trainer--</option>
      <?php 
        while($t = $trainers->fetch_assoc()) {
            $selected = ($t['trainer_id'] == $row['trainer_id']) ? "selected" : "";
            echo "<option value='{$t['trainer_id']}' $selected>{$t['name']}</option>";
        }
      ?>
    </select><br>

    <button type="submit" name="update">Update</button>
  </form>

  <br>
  <a href="view_assigned_trainers.php">← Back to Assigned Trainers</a>
</div>

</body>
</html>
