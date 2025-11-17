<?php
include 'db.php';


if (!isset($_GET['id'])) {
    echo "<script>alert('No payment selected!'); window.location='view_payments.php';</script>";
    exit;
}


$id = $_GET['id'];


// Fetch existing payment details
$sql = "SELECT * FROM payments WHERE payment_id = '$id'";
$result = $conn->query($sql);


if ($result->num_rows == 0) {
    echo "<script>alert('Payment not found!'); window.location='view_payments.php';</script>";
    exit;
}


$row = $result->fetch_assoc();


// Update payment when form submitted
if (isset($_POST['update'])) {
    $member_id = $_POST['member_id'];
    $plan_id = $_POST['plan_id'];
    $amount = $_POST['amount'];
    $payment_mode = $_POST['payment_mode'];
    $payment_date = $_POST['payment_date'];


    $update_sql = "UPDATE payments
                   SET member_id='$member_id', plan_id='$plan_id', amount='$amount',
                       payment_mode='$payment_mode', payment_date='$payment_date'
                   WHERE payment_id='$id'";


    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Payment updated successfully!'); window.location='view_payments.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment</title>
    <link rel="stylesheet" href="css/trainer_style.css">
</head>
<body>
    <div class="form-container">
        <h2>Edit Payment</h2>
        <form method="POST" action="">
           
            <label for="member_id">Member</label>
            <select name="member_id" id="member_id" required>
                <?php
                $member_query = "SELECT member_id, name FROM members";
                $member_result = $conn->query($member_query);
                while ($member = $member_result->fetch_assoc()) {
                    $selected = ($member['member_id'] == $row['member_id']) ? "selected" : "";
                    echo "<option value='{$member['member_id']}' $selected>{$member['name']}</option>";
                }
                ?>
            </select>


            <label for="plan_id">Plan</label>
            <select name="plan_id" id="plan_id" required>
                <?php
                $plan_query = "SELECT plan_id, plan_name FROM plans";
                $plan_result = $conn->query($plan_query);
                while ($plan = $plan_result->fetch_assoc()) {
                    $selected = ($plan['plan_id'] == $row['plan_id']) ? "selected" : "";
                    echo "<option value='{$plan['plan_id']}' $selected>{$plan['plan_name']}</option>";
                }
                ?>
            </select>


            <label for="amount">Amount</label>
            <input type="number" name="amount" id="amount" value="<?php echo $row['amount']; ?>" required>


            <label for="payment_mode">Payment Mode</label>
            <select name="payment_mode" id="payment_mode" required>
                <option value="Cash" <?php if ($row['payment_mode'] == 'Cash') echo 'selected'; ?>>Cash</option>
                <option value="UPI" <?php if ($row['payment_mode'] == 'UPI') echo 'selected'; ?>>UPI</option>
                <option value="Card" <?php if ($row['payment_mode'] == 'Card') echo 'selected'; ?>>Card</option>
                <option value="Bank Transfer" <?php if ($row['payment_mode'] == 'Bank Transfer') echo 'selected'; ?>>Bank Transfer</option>
            </select>


            <label for="payment_date">Payment Date</label>
            <input type="date" name="payment_date" id="payment_date" value="<?php echo $row['payment_date']; ?>" required>


            <button type="submit" name="update">Update Payment</button>
        </form>
    </div>
</body>
</html>
