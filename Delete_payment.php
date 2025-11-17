<?php
include 'db.php';


if (isset($_GET['id'])) {
    $id = $_GET['id'];


    $sql = "DELETE FROM payments WHERE payment_id = '$id'";


    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Payment deleted successfully!'); window.location='view_payments.php';</script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "<script>alert('No payment selected!'); window.location='view_payments.php';</script>";
}
?>


