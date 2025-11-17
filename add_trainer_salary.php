<?php
include 'db.php';
include 'navbar.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $trainer_id = $_POST['trainer_id'];
    $amount = $_POST['amount'];
    $month = $_POST['month'];
    $payment_date = $_POST['payment_date'];

    if (!empty($trainer_id) && !empty($amount) && !empty($month) && !empty($payment_date)) {
        $sql = "INSERT INTO trainer_salary (trainer_id, amount, month, payment_date)
                VALUES ('$trainer_id', '$amount', '$month', '$payment_date')";
        if ($conn->query($sql)) {
            echo "<script>alert('✅ Salary record added successfully!'); 
                  window.location='view_trainer_salary.php';</script>";
        } else {
            echo "<script>alert('❌ Error adding salary record: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('⚠️ Please fill all fields.');</script>";
    }
}

// Fetch trainers for dropdown
$trainers = $conn->query("SELECT trainer_id, name FROM trainers");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Trainer Salary</title>
<<link rel="stylesheet" href="css/trainer_style.css">
</head>
<body>
<div class="container">
    <h2>Add Trainer Salary</h2>
    <form method="POST">
        <label>Trainer:</label>
        <select name="trainer_id" required>
            <option value="">Select Trainer</option>
            <?php while ($t = $trainers->fetch_assoc()) { ?>
                <option value="<?php echo $t['trainer_id']; ?>"><?php echo htmlspecialchars($t['name']); ?></option>
            <?php } ?>
        </select>

        <label>Salary Amount (₹):</label>
        <input type="number" name="amount" required>

        <label>Month:</label>
        <input type="month" name="month" required>

        <label>Payment Date:</label>
        <input type="date" name="payment_date" required>

        <button type="submit">Add Salary</button>
    </form>
    <a href="view_trainer_salary.php" class="back-link">← Back to Salary Records</a>
</div>
</body>
</html>
