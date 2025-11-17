<?php
include 'db.php';

// Fetch assigned trainers
$sql = "SELECT mt.id, m.name AS member_name, t.name AS trainer_name, mt.assigned_date
        FROM member_trainers mt
        JOIN members m ON mt.member_id = m.member_id
        JOIN trainers t ON mt.trainer_id = t.trainer_id
        ORDER BY mt.id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Assigned Trainers</title>

 <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'navbar.php'; ?><br><br>
<h2>Assigned Trainers to Members</h2>
<a href="assign_trainer.php" class="back-btn">+ Assign New Trainer</a>
<div class="table-container">
<table>
  <tr>
    <th>ID</th>
    <th>Member Name</th>
    <th>Trainer Name</th>
    <th>Assigned Date</th>
    <th>Actions</th>
  </tr>

  <?php
  if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
          echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['member_name']}</td>
                <td>{$row['trainer_name']}</td>
                <td>{$row['assigned_date']}</td>
                <td>
                    <a href='edit_assigned_trainer.php?id={$row['id']}'><button class='btn edit-btn'>Edit</button></a>
                    <a href='delete_assigned_trainer.php?id={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this assignment?\")'><button class='btn delete-btn'>Delete</button></a>
                </td>
              </tr>";
      }
  } else {
      echo "<tr><td colspan='5'>No assigned trainers found.</td></tr>";
  }
  ?>
</table>
</div>



</body>
</html>
