<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM assigned_plans WHERE assign_id = '$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Assigned plan deleted successfully!');
                window.location.href = 'view_assigned_plan.php';
              </script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "Invalid request!";
}
?>
