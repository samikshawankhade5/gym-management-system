<?php
include 'db.php';


if (isset($_POST['submit'])) {
    $member_id = $_POST['member_id'];
    $plan_id = $_POST['plan_id'];
    $amount = $_POST['amount'];
    $payment_mode = $_POST['payment_mode'];
    $payment_date = $_POST['payment_date'];


    $sql = "INSERT INTO payments (member_id, plan_id, amount, payment_mode, payment_date)
            VALUES ('$member_id', '$plan_id', '$amount', '$payment_mode', '$payment_date')";
   
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Payment added successfully!'); window.location='view_payments.php';</script>";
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
    <title>Add Payment</title>
    <link rel="stylesheet" href="css/trainer_style.css">
</head>
<body>
    <div class="form-container">
        <h2>Add Payment</h2>
        <form method="POST" action="">
           
            <label for="member_id">Member</label>
            <select name="member_id" id="member_id" required>
                <option value="">-- Select Member --</option>
                <?php
                $member_query = "SELECT member_id, name FROM members";
                $member_result = $conn->query($member_query);
                while ($member = $member_result->fetch_assoc()) {
                    echo "<option value='{$member['member_id']}'>{$member['name']}</option>";
                }
                ?>
            </select>


            <label for="plan_id">Plan</label>
            <select name="plan_id" id="plan_id" required>
                <option value="">-- Select Plan --</option>
                <?php
                $plan_query = "SELECT plan_id, plan_name FROM plans";
                $plan_result = $conn->query($plan_query);
                while ($plan = $plan_result->fetch_assoc()) {
                    echo "<option value='{$plan['plan_id']}'>{$plan['plan_name']}</option>";
                }
                ?>
            </select>


            <label for="amount">Amount</label>
            <input type="number" name="amount" id="amount" required>


            <label for="payment_mode">Payment Mode</label>
            <select name="payment_mode" id="payment_mode" required>
                <option value="">-- Select Mode --</option>
                <option value="Cash">Cash</option>
                <option value="UPI">UPI</option>
                <option value="Card">Card</option>
                <option value="Bank Transfer">Bank Transfer</option>
            </select>


            <label for="payment_date">Payment Date</label>
            <input type="date" name="payment_date" id="payment_date" value="<?php echo date('Y-m-d'); ?>" required>


            <button type="submit" name="submit">Add Payment</button>
        </form>
    </div>
</body>
</html>


