<?php
include 'db.php';

// Check if an ID is provided
if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid request!'); window.location.href='view_assigned_plan.php';</script>";
    exit;
}

$id = $_GET['id'];

// Fetch assigned plan details
$sql = "SELECT * FROM assigned_plans WHERE assign_id = '$id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<script>alert('Assigned plan not found!'); window.location.href='view_assigned_plan.php';</script>";
    exit;
}

$row = $result->fetch_assoc();

// Fetch members list
$members = $conn->query("SELECT member_id, name FROM members");

// Fetch plans list
$plans = $conn->query("SELECT plan_id, plan_name FROM plans");

// Update logic
if (isset($_POST['update'])) {
    $member_id = $_POST['member_id'];
    $plan_id = $_POST['plan_id'];
    $assigned_date = $_POST['assigned_date'];

    $update = "UPDATE assigned_plans 
               SET member_id = '$member_id', 
                   plan_id = '$plan_id', 
                   assigned_date = '$assigned_date'
               WHERE assign_id = '$id'";

    if ($conn->query($update) === TRUE) {
        echo "<script>
                alert('Assigned plan updated successfully!');
                window.location.href='view_assigned_plan.php';
              </script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Assigned Plan</title>
<link rel="stylesheet" href="css/style.css">
<style>
body {
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #1d2671, #c33764);
    color: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    margin: 0;
}
form {
    background: rgba(255, 255, 255, 0.1);
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
    width: 400px;
}
label {
    font-weight: 600;
}
input, select {
    width: 100%;
    padding: 8px;
    margin: 8px 0 15px;
    border-radius: 8px;
    border: none;
    outline: none;
}
button {
    padding: 10px 18px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
}
button:hover {
    background: #0056b3;
}
a.back-btn {
    display: inline-block;
    margin-top: 15px;
    color: #fff;
    text-decoration: none;
}
a.back-btn:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<h2>Edit Assigned Plan</h2>

<form method="POST">
    <label>Member:</label>
    <select name="member_id" required>
        <option value="">Select Member</option>
        <?php while($m = $members->fetch_assoc()): ?>
            <option value="<?= $m['member_id']; ?>" <?= ($m['member_id'] == $row['member_id']) ? 'selected' : ''; ?>>
                <?= $m['name']; ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Plan:</label>
    <select name="plan_id" required>
        <option value="">Select Plan</option>
        <?php while($p = $plans->fetch_assoc()): ?>
            <option value="<?= $p['plan_id']; ?>" <?= ($p['plan_id'] == $row['plan_id']) ? 'selected' : ''; ?>>
                <?= $p['plan_name']; ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Assigned Date:</label>
    <input type="date" name="assigned_date" value="<?= $row['assigned_date']; ?>" required>

    <button type="submit" name="update">Update Plan</button>
</form>

<a href="view_assigned_plan.php" class="back-btn">⬅ Back to Assigned Plans</a>

</body>
</html>
