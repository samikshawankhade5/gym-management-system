<?php
include 'db.php';
 
// Fetch members & trainers
$members = $conn->query("SELECT member_id, name FROM members");
$trainers = $conn->query("SELECT trainer_id, name FROM trainers");

// Handle form submission
if (isset($_POST['assign'])) {
    $member_id = $_POST['member_id'];
    $trainer_id = $_POST['trainer_id'];

    // Prevent duplicate assignment
    $check = $conn->query("SELECT * FROM member_trainers WHERE member_id='$member_id' AND trainer_id='$trainer_id'");
    if ($check->num_rows > 0) {
        echo "<script>alert('This trainer is already assigned to this member!');</script>";
    } else {
        $sql = "INSERT INTO member_trainers (member_id, trainer_id) VALUES ('$member_id', '$trainer_id')";
        if ($conn->query($sql)) {
            echo "<script>alert('Trainer assigned successfully!');</script>";
        } else {
            echo "<script>alert('Error assigning trainer');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assign Trainer to Member</title>
<style>
body {
  font-family: "Poppins", sans-serif;
  background: linear-gradient(135deg, #1d2671, #c33764);
  color: #fff;
  text-align: center;
  margin: 0;
  padding: 50px;
}
.container {
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  width: 400px;
  margin: auto;
  padding: 30px;
  border-radius: 15px;
}
select, button {
  width: 80%;
  padding: 10px;
  margin: 10px 0;
  border: none;
  border-radius: 8px;
  font-family: "Poppins";
}
button {
  background: #00b4d8;
  color: white;
  cursor: pointer;
  font-weight: 500;
}
button:hover { background: #0096c7; }
a {
  color: #ffdf6c;
  text-decoration: none;
}
</style>
</head>
<body>

<div class="container">
  <h2>Assign Trainer to Member</h2>
  <form method="POST">
    <label>Member:</label><br>
    <select name="member_id" required>
      <option value="">--Select Member--</option>
      <?php while($m = $members->fetch_assoc()) echo "<option value='{$m['member_id']}'>{$m['name']}</option>"; ?>
    </select><br>

    <label>Trainer:</label><br>
    <select name="trainer_id" required>
      <option value="">--Select Trainer--</option>
      <?php while($t = $trainers->fetch_assoc()) echo "<option value='{$t['trainer_id']}'>{$t['name']}</option>"; ?>
    </select><br>

    <button type="submit" name="assign">Assign</button>
  </form>
  <br>
  <a href="view_assigned_trainers.php">View Assigned Trainers</a>
</div>

</body>
</html>
