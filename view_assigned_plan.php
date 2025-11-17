<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Assigned Plans</title>
    <?php include 'navbar.php'; ?>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .btn-edit, .btn-delete {
            padding: 4px 10px;
            border-radius: 4px;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            margin: 2px;
        }
        .btn-edit { background: #007bff; }
        .btn-edit:hover { background: #0056b3; }
        .btn-delete { background: #e74c3c; }
        .btn-delete:hover { background: #c0392b; }
    </style>
</head>
<body>
<br><br>
<h2>Assigned Member Plans</h2>

<a href="assigned_plan.php" class="add-btn">+ Assign Plan to member</a>

<br>
<table border="1" class="styled-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Member Name</th>
            <th>Plan Name</th>
            <th>Assigned Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
      $sql = "SELECT 
    ap.assign_id AS id, 
    m.name AS member_name, 
    p.plan_name, 
    ap.assigned_date
FROM assigned_plans ap
JOIN members m ON ap.member_id = m.member_id
JOIN plans p ON ap.plan_id = p.plan_id";


        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['member_name']}</td>
                        <td>{$row['plan_name']}</td>
                        <td>{$row['assigned_date']}</td>
                        <td>
                            <a href='edit_assigned_plan.php?id={$row['id']}' class='btn-edit'>Edit</a>
                            <a href='delete_assigned_plan.php?id={$row['id']}' class='btn-delete' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No assigned plans found</td></tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>
