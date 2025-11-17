<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';
include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>View Trainer Salary</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<br>
<br><br>
  <h2>Trainer Salary Records</h2>

  <div class="top-actions" style="width:90%; max-width:1100px; margin: 10px auto 0;">
    <a href="add_trainer_salary.php" class="add-btn">+ Add Trainer Salary</a>

    <form method="GET" style="display:flex; align-items:center; gap:10px; margin-left:auto;">
      <label for="month" style="color:#fff; font-weight:500;">Select Month:</label>
      <input type="month" id="month" name="month" value="<?php echo isset($_GET['month']) ? htmlspecialchars($_GET['month']) : ''; ?>">
      <button type="submit" class="add-btn" style="padding:8px 15px;">Filter</button>
      <a href="view_trainer_salary.php" class="add-btn" style="padding:8px 15px;">Show All</a>
    </form>
  </div>

  <div class="table-container">
    <table>
      <tr>
        <th>Trainer Name</th>
        <th>Salary Amount (₹)</th>
        <th>Month</th>
        <th>Payment Date</th>
        <th>Actions</th>
      </tr>

<?php
$selected_month = '';
if (isset($_GET['month']) && $_GET['month'] !== '') {
    $selected_month = $conn->real_escape_string($_GET['month']);
    $sql = "
      SELECT ts.salary_id, t.name AS trainer_name, ts.amount, ts.month, ts.payment_date
      FROM trainer_salary ts
      JOIN trainers t ON ts.trainer_id = t.trainer_id
      WHERE (ts.month = '{$selected_month}'
             OR DATE_FORMAT(ts.payment_date, '%Y-%m') = '{$selected_month}')
      ORDER BY ts.payment_date DESC
    ";
} else {
    $sql = "
      SELECT ts.salary_id, t.name AS trainer_name, ts.amount, ts.month, ts.payment_date
      FROM trainer_salary ts
      JOIN trainers t ON ts.trainer_id = t.trainer_id
      ORDER BY ts.payment_date DESC
    ";
}

$result = $conn->query($sql);

if ($result === false) {
    echo '<tr><td colspan="5" style="color:#ffcccc; text-align:center;">Database error: ' . htmlspecialchars($conn->error) . '</td></tr>';
} elseif ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $monthDisplay = htmlspecialchars($row['month'] ?: date('Y-m', strtotime($row['payment_date'])));
        $name = htmlspecialchars($row['trainer_name']);
        $amount = number_format((float)$row['amount'], 2);
        $payment_date = htmlspecialchars($row['payment_date']);
        $salary_id = (int)$row['salary_id'];
        
        echo "<tr>
                <td>{$name}</td>
                <td>₹ {$amount}</td>
                <td>{$monthDisplay}</td>
                <td>{$payment_date}</td>
                <td>
                    <a href='edit_trainer_salary.php?id={$salary_id}' class='btn edit-btn'>Edit</a>
                    <a href='delete_trainer_salary.php?id={$salary_id}' class='btn delete-btn' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                </td>
              </tr>";
    }
} else {
    echo '<tr><td colspan="5" style="text-align:center;">No salary records found.</td></tr>';
}

$conn->close();
?>

    </table>
  </div>

</body>
</html>
