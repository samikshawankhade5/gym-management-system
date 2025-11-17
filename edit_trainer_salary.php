<?php
include 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Salary ID not provided.");
}

$salary_id = intval($_GET['id']);

// Fetch existing salary record
$sql = "SELECT * FROM trainer_salary WHERE salary_id = $salary_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Salary record not found.");
}

$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $trainer_id = $_POST['trainer_id'];
    $amount = $_POST['amount'];
    $month = $_POST['month'];
    $payment_date = $_POST['payment_date'];

    $update = "UPDATE trainer_salary 
               SET trainer_id = '$trainer_id', amount = '$amount', month = '$month', payment_date = '$payment_date' 
               WHERE salary_id = $salary_id";

    if ($conn->query($update) === TRUE) {
        echo "<script>alert('Trainer salary updated successfully!'); window.location='view_trainer_salary.php';</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Trainer Salary</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <h2>Edit Trainer Salary</h2>

  <div class="form-container">
    <form method="POST">
      <label for="trainer_id">Trainer:</label>
      <select name="trainer_id" required>
        <option value="">Select Trainer</option>
        <?php
        $trainers = $conn->query("SELECT * FROM trainers");
        while ($t = $trainers->fetch_assoc()) {
            $selected = ($t['trainer_id'] == $row['trainer_id']) ? 'selected' : '';
            echo "<option value='{$t['trainer_id']}' $selected>{$t['name']}</option>";
        }
        ?>
      </select>

      <label for="amount">Salary Amount (₹):</label>
      <input type="number" name="amount" value="<?php echo htmlspecialchars($row['amount']); ?>" required>

      <label for="month">Month:</label>
      <input type="month" name="month" value="<?php echo htmlspecialchars($row['month']); ?>" required>

      <label for="payment_date">Payment Date:</label>
      <input type="date" name="payment_date" value="<?php echo htmlspecialchars($row['payment_date']); ?>" required>

      <button type="submit" class="add-btn">Update Salary</button>
      <a href="view_trainer_salary.php" class="add-btn" style="background:#777;">Cancel</a>
    </form>
  </div>

</body>
</html>
