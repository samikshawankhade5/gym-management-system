<?php
include('db.php');

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // First delete related payments
    mysqli_query($conn, "DELETE FROM payments WHERE plan_id = $id");

    // Then delete the plan
    if (mysqli_query($conn, "DELETE FROM plans WHERE plan_id = $id")) {
        echo "<script>
                alert('Plan deleted successfully.');
                window.location.href = 'view_plan.php';
              </script>";
    } else {
        echo "<script>
                alert('Error deleting plan: " . mysqli_error($conn) . "');
                window.location.href = 'view_plan.php';
              </script>";
    }
} else {
    echo "<script>
            alert('Invalid Plan ID.');
            window.location.href = 'view_plan.php';
          </script>";
}
?>
