<?php
session_start();  // ✅ Start session FIRST
include 'db.php';

// Redirect if member not logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: member_login.php");
    exit();
}

include 'member_navbar.php';  // ✅ Navbar loads AFTER session is started

$member_id = $_SESSION['member_id'];

$sql = "SELECT p.payment_id, pl.plan_id, pl.plan_name, p.amount, p.payment_mode, p.payment_date
        FROM payments p
        JOIN plans pl ON p.plan_id = pl.plan_id
        WHERE p.member_id = '$member_id'
        ORDER BY p.payment_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang='en'>
<head>
<meta charset='UTF-8'>
<meta name='viewport' content='width=device-width, initial-scale=1.0'>
<title>My Payments</title>

<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #1d2671, #c33764);
        margin: 0;
        padding: 20px;
        color: #fff;
    }

    h2 {
        text-align: center;
    }

    table {
        width: 90%;
        margin: 30px auto;
        border-collapse: collapse;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        overflow: hidden;
    }

    th, td {
        padding: 12px;
        text-align: center;
    }

    th {
        background: rgba(0, 0, 0, 0.4);
    }

    tr:nth-child(even) {
        background: rgba(255, 255, 255, 0.05);
    }

    a.invoice-btn, a.pay-btn {
        padding: 6px 12px;
        color: white;
        border-radius: 8px;
        text-decoration: none;
    }

    a.invoice-btn {
        background: #007bff;
    }

    a.invoice-btn:hover {
        background: #0056b3;
    }

    a.pay-btn {
        background: #28a745;
    }

    a.pay-btn:hover {
        background: #218838;
    }
</style>

</head>
<body>

<h2>My Payment History</h2>

<table border='0'>
    <tr>
        <th>Plan Name</th>
        <th>Amount</th>
        <th>Payment Mode</th>
        <th>Payment Date</th>
        <th>Invoice</th>
        <th>Action</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['plan_name']}</td>
                    <td>₹{$row['amount']}</td>
                    <td>{$row['payment_mode']}</td>
                    <td>{$row['payment_date']}</td>
                    <td><a class='invoice-btn' href='generate_invoice.php?payment_id={$row['payment_id']}' target='_blank'>View Invoice</a></td>
                    <td><a class='pay-btn' href='pay_now.php?plan_id={$row['plan_id']}'>Pay Now</a></td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No payments found. <a href='pay_now.php?plan_id=1' class='pay-btn'>Pay Now</a></td></tr>";
    }
    ?>
</table>

</body>
</html>
