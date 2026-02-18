<?php
// Start the session and check for login
session_start();
if (!isset($_SESSION['user'])) {
    echo "You must be logged in!";
    exit();
}

// Check if the cart and payment method are sent
if(isset($_POST['cart']) && isset($_POST['payment_method'])){
    // Decode the cart JSON into a PHP array
    $cart = json_decode($_POST['cart'], true);
    $payment_method = $_POST['payment_method'];

    // Check if cart is empty
    if(count($cart) == 0){
        echo "Your cart is empty!";
        exit();
    }

    // Simulate inserting into a database (just echoing for now)
    $order_details = "";
    foreach($cart as $item) {
        // Normally, you would insert this into the database
        // Example: mysqli_query($connection, "INSERT INTO orders (...) VALUES (...)");

        $order_details .= "Ordered: " . $item['name'] . " (Qty: " . $item['qty'] . ", Price: " . $item['price'] . ")\n";
    }

    // Simulate payment confirmation
    $order_summary = "Order placed successfully! 🎉\n";
    $order_summary .= "Payment method: " . $payment_method . "\n";
    $order_summary .= $order_details;

    echo $order_summary;

    // Send email notification to admin
    $admin_email = "admin@example.com";  // Replace with the admin's email address
    $subject = "New Order Received - Bakery System";
    $message = "A new order has been placed!\n\n" . $order_summary;
    $headers = "From: noreply@yourbakery.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Send email to admin
    if(mail($admin_email, $subject, $message, $headers)) {
        echo "Admin has been notified about the new order.";
    } else {
        echo "Failed to notify admin.";
    }

    // Optionally, clear the cart or process the order further
    // e.g., mysqli_query($connection, "UPDATE cart SET status = 'completed' WHERE user_id = ...");
} else {
    echo "Error: Missing cart or payment method!";
}
?>
