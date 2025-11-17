<?php
session_start();
include 'db.php';

// Restrict access to logged-in trainers
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'trainer') {
    header("Location: trainer_login.php");
    exit();
}

$trainer_id = $_SESSION['reference_id'];

// Fetch all members assigned to this trainer
$query = "
    SELECT m.member_id, m.name, m.email, m.phone, m.gender, m.join_date, p.plan_name
    FROM members m
    LEFT JOIN assigned_plans ap ON m.member_id = ap.member_id
    LEFT JOIN plans p ON ap.plan_id = p.plan_id
    WHERE m.trainer_id = '$trainer_id'
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Members</title>
<style>
     body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #1d2671, #c33764);
        color: #fff;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }

    /* Adjust spacing below navbar */
    .main-content {
        max-width: 2000px;
        margin: 120px auto 50px auto;
        text-align: center;
        padding: 0 20px;
    }
    
    h2 {
        margin-top: 40px;  /* was 100px before */
        font-size: 28px;
        text-align: center;
    }

    table {
        width: 90%;
        border-collapse: collapse;
        margin-top: 20px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
    }

    th, td {
        padding: 12px;
        text-align: center;
    }

    th {
        background: rgba(255, 255, 255, 0.2);
        font-weight: 600;
    }

    tr:nth-child(even) {
        background: rgba(255, 255, 255, 0.05);
    }

    tr:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .no-members {
        margin-top: 50px;
        background: rgba(255, 255, 255, 0.1);
        padding: 20px 40px;
        border-radius: 10px;
        font-size: 18px;
    }

    a.back-btn {
        display: inline-block;
        margin-top: 25px;
        background: #00c6ff;
        color: white;
        text-decoration: none;
        padding: 10px 18px;
        border-radius: 8px;
        transition: 0.3s;
    }

    a.back-btn:hover {
        background: #0072ff;
    }
</style>
</head>
<body>

<?php include 'trainer_navbar.php'; ?>

<h2>My Assigned Members</h2>

<?php 
if (!$result) {
    die("Query Failed: " . $conn->error);
}

if ($result->num_rows > 0): 
?>
<table>
    <tr>
        <th>Member ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Gender</th>
        <th>Join Date</th>
        <th>Plan</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['member_id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo ucfirst($row['gender']); ?></td>
        <td><?php echo $row['join_date']; ?></td>
        <td><?php echo $row['plan_name'] ?? 'Not Assigned'; ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<?php else: ?>
    <div class="no-members">No members assigned to you yet.</div>
<?php endif; ?>

<a href="trainer_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

</body>
</html>
