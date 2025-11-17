<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Payments</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Inline styling just for action buttons and filter form */
        .action-buttons a {
            display: inline-block;
            padding: 6px 14px;
            margin: 2px;
            text-decoration: none;
            border-radius: 6px;
            color: #fff;
            font-weight: 500;
            transition: 0.3s;
        }
        .edit-btn {
            background: #00b894;
        }
        .edit-btn:hover {
            background: #019870;
        }
        .delete-btn {
            background: #d63031;
        }
        .delete-btn:hover {
            background: #b71c1c;
        }
        form {
            margin-bottom: 20px;
        }
        select, button {
            padding: 8px 12px;
            border-radius: 5px;
            border: none;
            font-size: 14px;
        }
        button {
            background-color: #0984e3;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #0652DD;
        }
        .reset-btn {
            background-color: #636e72;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            margin-left: 10px;
        }
        .reset-btn:hover {
            background-color: #2d3436;
        }
    </style>
    <?php include 'navbar.php'; ?>
</head>
<body>
<h2>Manage Payments</h2>

<!-- Filter Form -->
<form method="GET" action="">
    <label for="month">Filter by Month:</label>
    <select name="month" id="month">
        <option value="">-- All Months --</option>
        <?php
        for ($m = 1; $m <= 12; $m++) {
            $monthName = date('F', mktime(0, 0, 0, $m, 10));
            $selected = (isset($_GET['month']) && $_GET['month'] == $m) ? 'selected' : '';
            echo "<option value='$m' $selected>$monthName</option>";
        }
        ?>
    </select>
    <button type="submit">Filter</button>
    <a href="view_payments.php" class="reset-btn">Reset</a>
</form>

<a href="add_payments.php" class="add-btn">+ Add New Payment</a><br>

<table>
    <tr>
        <th>Payment ID</th>
        <th>Member Name</th>
        <th>Plan</th>
        <th>Amount</th>
        <th>Payment Mode</th>
        <th>Payment Date</th>
    </tr>

    <?php
    // Apply month filter if selected
    $monthFilter = "";
    if (isset($_GET['month']) && $_GET['month'] != "") {
        $month = $_GET['month'];
        $monthFilter = "WHERE MONTH(p.payment_date) = '$month'";
    }

    $sql = "SELECT p.payment_id, m.name AS member_name, pl.plan_name, p.amount, p.payment_mode, p.payment_date
            FROM payments p
            JOIN members m ON p.member_id = m.member_id
            JOIN plans pl ON p.plan_id = pl.plan_id
            $monthFilter
            ORDER BY p.payment_date DESC";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['payment_id']}</td>
                    <td>{$row['member_name']}</td>
                    <td>{$row['plan_name']}</td>
                    <td>₹{$row['amount']}</td>
                    <td>{$row['payment_mode']}</td>
                    <td>{$row['payment_date']}</td>
                    <td class='action-buttons'></td>
                </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No payments found</td></tr>";
    }
    ?>
</table>

</body>
</html>
