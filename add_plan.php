<?php
include('db.php');


if (isset($_POST['submit'])) {
    $plan_name = $_POST['plan_name'];
    $duration_months = $_POST['duration_months'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];


    $sql = "INSERT INTO plans (plan_name, duration_months, amount, description)
            VALUES ('$plan_name', '$duration_months', '$amount', '$description')";


    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('✅ Plan added successfully!'); window.location='view_plan.php';</script>";
    } else {
        echo "<script>alert('❌ Error adding plan!');</script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Add Plan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>


<h2>Add New Plan</h2>


<div class="form-container">
<form method="POST">
    <label>Plan Name</label>
    <input type="text" name="plan_name" required>


    <label>Duration (Months)</label>
    <input type="number" name="duration_months" required>


    <label>Amount (₹)</label>
    <input type="number" name="amount" required>


    <label>Description</label>
    <input type="text" name="description" required>


    <div class="form-buttons">
        <button type="submit" name="submit" class="btn add-btn">Add Plan</button>
        <a href="view_plan.php" class="btn back-btn">Back</a>
    </div>
</form>
</div>


</body>
</html>


