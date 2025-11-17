<?php
session_start();
include 'db.php';
require('vendor/autoload.php');

use Razorpay\Api\Api;

$api_key = "rzp_test_Rcni6vKqOnBR55";
$api_secret = "FOD6ThThmUvxitICMph6loV0";
$api = new Api($api_key, $api_secret);

if (isset($_GET['payment_id'])) {
    $payment_id = $_GET['payment_id'];

    try {
        $payment = $api->payment->fetch($payment_id);

        // ✅ Capture payment if not already captured
        if ($payment->status == 'authorized') {
            $payment = $payment->capture(['amount' => $payment['amount']]);
        }

        if ($payment->status == 'captured') {
            $member_id = $_SESSION['member_id'] ?? 0;
            $plan_id = $_SESSION['selected_plan_id'] ?? 0;
            $amount = $payment->amount / 100;
            $payment_mode = "Razorpay Test";
            $payment_date = date("Y-m-d H:i:s");

            // ✅ Insert into database
            $insert = $conn->query("INSERT INTO payments (member_id, plan_id, amount, payment_mode, payment_date)
                                    VALUES ('$member_id', '$plan_id', '$amount', '$payment_mode', '$payment_date')");

            if ($insert) {
                $new_payment_id = $conn->insert_id;
                // ✅ Redirect to invoice page
                header("Location: generate_invoice.php?payment_id=$new_payment_id");
                exit();
            } else {
                echo "<h2 style='color:orange; text-align:center; margin-top:100px; font-family:Poppins;'>Database Insert Error: " . $conn->error . "</h2>";
            }
        } else {
            echo "<h2 style='color:red; text-align:center; margin-top:100px; font-family:Poppins;'>Payment failed or pending.</h2>";
        }
    } catch (Exception $e) {
        echo "<h2 style='color:orange; text-align:center; margin-top:100px; font-family:Poppins;'>Error: " . $e->getMessage() . "</h2>";
    }

} else {
    echo "<h2 style='color:gray; text-align:center; margin-top:100px; font-family:Poppins;'>No payment ID received.</h2>";
}
?>
