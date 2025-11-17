<?php
include('db.php');

// 1. Check if 'id' is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: Plan ID not provided.");
}

$id = intval($_GET['id']); // ensure it's an integer

// 2. Fetch plan details
$sql = "SELECT * FROM plans WHERE plan_id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Error: Plan not found or query failed.");
}

$row = mysqli_fetch_assoc($result);

// 3. Handle update
if (isset($_POST['update'])) {
    $plan_name = mysqli_real_escape_string($conn, $_POST['plan_name']);
    $duration_months = mysqli_real_escape_string($conn, $_POST['duration_months']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $update_sql = "
        UPDATE plans SET
            plan_name='$plan_name',
            duration_months='$duration_months',
            amount='$amount',
            description='$description'
        WHERE plan_id=$id
    ";

    if (mysqli_query($conn, $update_sql)) {
        echo "<script>alert('Plan updated successfully!'); window.location='view_plan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error updating plan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Plan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Edit Plan</h2>

<div class="form-container">
<form method="POST">
    <label>Plan Name</label>
    <input type="text" name="plan_name" value="<?= htmlspecialchars($row['plan_name']) ?>" required>

    <label>Duration (Months)</label>
    <input type="number" name="duration_months" value="<?= htmlspecialchars($row['duration_months']) ?>" required>

    <label>Amount (₹)</label>
    <input type="number" name="amount" value="<?= htmlspecialchars($row['amount']) ?>" required>

    <label>Description</label>
    <input type="text" name="description" value="<?= htmlspecialchars($row['description']) ?>" required>

    <div class="form-buttons">
        <button type="submit" name="update" class="btn edit-btn">Update</button>
        <a href="view_plan.php" class="btn back-btn">Back</a>
    </div>
</form>
</div>

</body>
</html>
