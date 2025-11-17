<?php
include 'db.php';

if (isset($_GET['id'])) {
    $salary_id = intval($_GET['id']);

    // Delete the salary record
    $sql = "DELETE FROM trainer_salary WHERE salary_id = $salary_id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Trainer salary deleted successfully!'); window.location='view_trainer_salary.php';</script>";
    } else {
        echo "<script>alert('❌ Error deleting record: " . $conn->error . "'); window.location='view_trainer_salary.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location='view_trainer_salary.php';</script>";
}
?>
