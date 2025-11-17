<?php
include 'db.php';


if (isset($_GET['id'])) {
    $id = $_GET['id'];


    $sql = "DELETE FROM members WHERE member_id = $id";


    if ($conn->query($sql) === TRUE) {
        // Redirect properly after deletion
        echo "<script>
                alert('Member deleted successfully');
                window.location.href = 'view_members.php';
              </script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>


