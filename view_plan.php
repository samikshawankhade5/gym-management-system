<?php
include('db.php');
$result = mysqli_query($conn, "SELECT * FROM plans");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Plans</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .bottom-actions {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<h2>Plan List</h2>
<div class="bottom-actions">
    <a href="add_plan.php" class="add-btn">+ Add New Plan</a>
</div>
<div class="table-container">
    <table>
        <tr>
            <th>Plan ID</th>
            <th>Plan Name</th>
            <th>Duration (Months)</th>
            <th>Amount (₹)</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['plan_id'] ?></td>
                <td><?= htmlspecialchars($row['plan_name']) ?></td>
                <td><?= htmlspecialchars($row['duration_months']) ?></td>
                <td><?= number_format($row['amount'], 2) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td>
                    <div class="btn-container">
                        <a href="edit_plan.php?id=<?= $row['plan_id'] ?>" class="btn edit-btn">Edit</a>
                        <a href="delete_plan.php?id=<?= $row['plan_id'] ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this plan?')">Delete</a>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>



</body>
</html>
