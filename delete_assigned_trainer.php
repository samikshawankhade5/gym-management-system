<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Assignment ID not provided.");
}

$id = $_GET['id'];

$sql = "DELETE FROM member_trainers WHERE id='$id'";

if ($conn->query($sql)) {
    echo "<script>alert('Assigned trainer deleted successfully!'); window.location='view_assigned_trainers.php';</script>";
} else {
    echo "<script>alert('Error deleting assigned trainer.'); window.location='view_assigned_trainers.php';</script>";
}
?>
