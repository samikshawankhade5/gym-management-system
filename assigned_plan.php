<?php
include 'db.php';
session_start();

// Restrict access to admin only
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Fetch all members
$members = $conn->query("SELECT member_id, name FROM members");

// Fetch all trainers
$trainers = $conn->query("SELECT trainer_id, name FROM trainers");

// Fetch all plans
$plans = $conn->query("SELECT plan_id, plan_name FROM plans");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_id = $_POST['member_id'];
    $trainer_id = $_POST['trainer_id'];
    $plan_id = $_POST['plan_id'];

    // Insert into assigned_plans
    $insert = "INSERT INTO assigned_plans (member_id, trainer_id, plan_id) VALUES ('$member_id', '$trainer_id', '$plan_id')";

    if ($conn->query($insert)) {
        // Update trainer_id in members table
        $update = "UPDATE members SET trainer_id = '$trainer_id' WHERE member_id = '$member_id'";
        $conn->query($update);

        echo "<script>alert('Plan assigned successfully!'); window.location.href='view_assigned_plan.php';</script>";
    } else {
        echo "<script>alert('Error assigning plan: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assign Plan</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #1d2671, #c33764);
        color: #fff;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: 100vh;
    }

    .container {
        margin-top: 120px;
        background: rgba(255, 255, 255, 0.1);
        padding: 30px 40px;
        border-radius: 20px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
        width: 400px;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
    }

    label {
        display: block;
        margin-top: 15px;
        font-weight: 500;
    }

    select, button {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 8px;
        margin-top: 8px;
        font-size: 15px;
    }

    select {
        background: rgba(255, 255, 255, 0.8);
        color: #333;
    }

    button {
        margin-top: 25px;
        background: #00c6ff;
        color: white;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #0072ff;
    }

    a.back-btn {
        display: inline-block;
        margin-top: 20px;
        background: #00c6ff;
        color: white;
        text-decoration: none;
        padding: 10px 15px;
        border-radius: 8px;
        transition: 0.3s;
        text-align: center;
    }

    a.back-btn:hover {
        background: #0072ff;
    }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <h2>Assign Plan to Member</h2>
    <form method="POST">

        <label for="member_id">Select Member:</label>
        <select name="member_id" required>
            <option value="">-- Choose Member --</option>
            <?php while ($m = $members->fetch_assoc()) { ?>
                <option value="<?php echo $m['member_id']; ?>"><?php echo $m['name']; ?></option>
            <?php } ?>
        </select>

        <label for="trainer_id">Select Trainer:</label>
        <select name="trainer_id" required>
            <option value="">-- Choose Trainer --</option>
            <?php while ($t = $trainers->fetch_assoc()) { ?>
                <option value="<?php echo $t['trainer_id']; ?>"><?php echo $t['name']; ?></option>
            <?php } ?>
        </select>

        <label for="plan_id">Select Plan:</label>
        <select name="plan_id" required>
            <option value="">-- Choose Plan --</option>
            <?php while ($p = $plans->fetch_assoc()) { ?>
                <option value="<?php echo $p['plan_id']; ?>"><?php echo $p['plan_name']; ?></option>
            <?php } ?>
        </select>

        <button type="submit">Assign Plan</button>
    </form>

    <a href="view_assigned_plan.php" class="back-btn">⬅ View Assigned Plans</a>
</div>

</body>
</html>
