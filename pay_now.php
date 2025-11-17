<?php
session_start();
include 'db.php';
// Verify login
if (!isset($_SESSION['member_id'])) {
    header("Location: member_login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Fetch all available plans from DB
$plans = $conn->query("SELECT plan_id, plan_name, amount FROM plans");

// Check if a plan was selected
if (isset($_POST['plan_id'])) {
    $plan_id = $_POST['plan_id'];
    $_SESSION['selected_plan_id'] = $plan_id;

    // Get selected plan details
    $plan = $conn->query("SELECT * FROM plans WHERE plan_id='$plan_id'")->fetch_assoc();
    $amount = $plan['amount'] * 100; // Razorpay expects amount in paise
    $plan_name = $plan['plan_name'];
} else {
    $plan = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pay Now</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #1d2671, #c33764);
            color: white;
            text-align: center;
            padding-top: 60px;
        }
        form {
            background: rgba(255, 255, 255, 0.1);
            display: inline-block;
            padding: 30px;
            border-radius: 15px;
        }
        select, button {
            padding: 10px;
            border-radius: 8px;
            border: none;
            margin-top: 10px;
        }
        button {
            background: #007bff;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>Select Your Plan to Pay</h2>

<form method="POST">
    <label>Select Plan:</label><br>
    <select name="plan_id" required>
        <option value="">-- Select Plan --</option>
        <?php while ($p = $plans->fetch_assoc()): ?>
            <option value="<?= $p['plan_id'] ?>" <?= isset($plan_id) && $plan_id == $p['plan_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['plan_name']) ?> - ₹<?= htmlspecialchars($p['amount']) ?>
            </option>
        <?php endwhile; ?>
    </select><br>
    <button type="submit">Proceed to Pay</button>
</form>

<?php if ($plan): ?>
    <script>
        var options = {
            "key": "rzp_test_Rcni6vKqOnBR55", // your Razorpay test key
            "amount": "<?= $amount ?>", 
            "currency": "INR",
            "name": "Gym Management System",
            "description": "Payment for <?= $plan_name ?> Plan",
            "handler": function (response){
                // redirect to success page with payment_id
                window.location.href = "payment_success.php?payment_id=" + response.razorpay_payment_id;
            },
            "prefill": {
                "name": "<?= $_SESSION['member_name'] ?? 'Test Member' ?>",
                "email": "test@example.com",
                "contact": ""
            },
            "theme": {
                "color": "#c33764"
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.open();
    </script>
<?php endif; ?>

</body>
</html>
