<?php
include('db.php');
$result = mysqli_query($conn, "SELECT * FROM trainers");
?>


<!DOCTYPE html>
<html>
<head>
    <title>Trainer List</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Add spacing between buttons */
        .btn-container {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>
<h2>Trainer List</h2>

<a href="add_trainer.php" class="add-btn">+ Add New Trainer</a>



<div class="table-container">
<table border="1">
    <tr>
        <th>Trainer ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Specialization</th>
        <th>Salary</th>
        <th>Actions</th>
    </tr>


    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['trainer_id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['phone'] ?></td>
             <td><?= $row['email'] ?></td>
            <td><?= $row['specialization'] ?></td>
            <td><?= number_format($row['salary'], 2) ?></td>
            <td>
                <div class="btn-container">
               
                 <a href="edit_trainer.php?trainer_id=<?php echo $row['trainer_id']; ?>" class="btn edit-btn">Edit</a>
                   <a href='delete_trainer.php?id=<?php echo $row['trainer_id']; ?>' class='btn delete-btn' onclick="return confirm('Are you sure you want to delete this trainer?')">Delete</a>




                   
                </div>
            </td>
        </tr>
    <?php } ?>
</table>
</div>


</body>
</html>


