<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // prevent SQL injection

    // Step 1: Delete user linked to this trainer
    $conn->query("DELETE FROM users WHERE reference_id = $id AND LOWER(role) = 'trainer'");

    // Step 2: Delete trainer attendance if exists
    $conn->query("DELETE FROM trainer_attendance WHERE trainer_id = $id");

    // Step 3: Delete assigned trainer records if you have that table
   // $conn->query("DELETE FROM assigned_trainers WHERE trainer_id = $id");

    // Step 4: Delete the trainer itself
    $sql = "DELETE FROM trainers WHERE trainer_id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('✅ Trainer deleted successfully');
                window.location.href = 'view_trainers.php';
              </script>";
    } else {
        echo "<script>alert('❌ Error deleting trainer: " . addslashes($conn->error) . "');</script>";
    }
} else {
    echo "<script>alert('Invalid request.');</script>";
}
?>
