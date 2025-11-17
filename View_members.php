<?php
include 'db.php';
$sql = "SELECT * FROM members";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html>
<head>
    <title>View Members</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>
    <h2>Gym Members List</h2>
    <a class="add-btn" href="add_member.php">+ Add New Member</a>
   


    <div class="table-container">
        <table>
            <tr>
                <th>ID</th>
                <th>Member Name</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Phone</th>
                <th>Email </th>
                <th>Join Date </th>
                <th>Plan ID</th>
                <th>Trainer ID</th>
                <th>Actions (Edit/Delete)</th>
            </tr>


            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>".$row['member_id']."</td>
                        <td>".$row['name']."    </td>
                        <td>".$row['gender']."</td>
                        <td>".$row['age']."</td>
                        <td>".$row['phone']."</td>
                        <td>".$row['email']." </td>
                        <td>".$row['join_date']. "</td>
                        <td>".$row['plan_id']."</td>
                        <td>".$row['trainer_id']."</td>
                        <td>
                            <a href='edit_member.php?id=".$row['member_id']."' class='btn edit-btn'>Edit</a>
                           
                            <a href='delete_member.php?id=".$row['member_id']."' class='btn delete-btn' onclick=\"return confirm('Are you sure you want to delete this member?')\">Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='10'>No members found.</td></tr>";
            }
            $conn->close();
            ?>
        </table>
    </div>


</body>
</html>



