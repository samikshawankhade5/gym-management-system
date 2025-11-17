<?php
include 'db.php';
session_start();

// Check if member is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: member_login.php");
    exit();
}

if (!isset($_GET['payment_id'])) {
    die("Invalid request!");
}

$payment_id = $_GET['payment_id'];
$member_id = $_SESSION['member_id'];

// Fetch invoice details
$sql = "SELECT m.name AS member_name, m.email, m.phone, 
               p.payment_id, p.amount, p.payment_date, p.payment_mode, 
               pl.plan_name
        FROM payments p
        JOIN members m ON p.member_id = m.member_id
        JOIN plans pl ON p.plan_id = pl.plan_id
        WHERE p.payment_id = '$payment_id' AND p.member_id = '$member_id'";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Invoice not found or access denied!");
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice #<?php echo $row['payment_id']; ?></title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: #f3f3f3;
        margin: 0;
        padding: 0;
        color: #333;
    }

    .invoice-container {
        max-width: 700px;
        background: white;
        margin: 50px auto;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .header {
        text-align: center;
        border-bottom: 2px solid #333;
        padding-bottom: 10px;
    }

    .header h1 {
        margin: 0;
        color: #1d2671;
    }

    .details, .summary {
        margin-top: 30px;
        line-height: 1.8;
    }

    .summary {
        border-top: 2px solid #333;
        padding-top: 10px;
    }

    .label {
        font-weight: bold;
    }

    .print-btn {
        display: block;
        text-align: center;
        margin-top: 20px;
    }

    .print-btn button {
        background: #1d2671;
        color: #fff;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .print-btn button:hover {
        background: #c33764;
    }

    .footer {
        text-align: center;
        margin-top: 30px;
        font-size: 13px;
        color: #777;
    }
</style>
</head>
<body>

<div class="invoice-container">
    <div class="header">
        <h1>Fitness Hub Unisex Gym</h1>
        <p>Invoice ID: #<?php echo $row['payment_id']; ?></p>
    </div>

    <div class="details">
        <p><span class="label">Member Name:</span> <?php echo $row['member_name']; ?></p>
        <p><span class="label">Email:</span> <?php echo $row['email']; ?></p>
        <p><span class="label">Phone:</span> <?php echo $row['phone']; ?></p>
    </div>

    <div class="summary">
        <p><span class="label">Plan Name:</span> <?php echo $row['plan_name']; ?></p>
        <p><span class="label">Amount Paid:</span> ₹<?php echo number_format($row['amount'], 2); ?></p>
        <p><span class="label">Payment Mode:</span> <?php echo $row['payment_mode']; ?></p>
        <p><span class="label">Payment Date:</span> <?php echo $row['payment_date']; ?></p>
    </div>

    <div class="print-btn">
        <button onclick="window.print()">🖨️ Print Invoice</button>
    </div>

    <div class="footer">
        <p>Thank you for being part of our fitness community!</p>
        <p>Stay fit, stay strong </p>
    </div>
</div>

</body>
</html>
