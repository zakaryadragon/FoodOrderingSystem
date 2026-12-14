
<?php
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orderID = (int) $_POST["orderID"];
    $status = $_POST["status"];

    $allowedStatuses = ["Pending", "Preparing", "Delivered", "Cancelled"];

    if ($orderID <= 0 || !in_array($status, $allowedStatuses)) {
        $message = "Invalid order information.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE orders SET status = ? WHERE orderID = ?"
        );

        $stmt->bind_param("si", $status, $orderID);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $message = "Order status updated successfully!";
        } else {
            $message = "Order not found or status was not changed.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Order Status</title>
</head>
<body>

<h2>Update Order Status</h2>

<form method="POST">
    <label>Order ID:</label><br>
    <input type="number" name="orderID" min="1" required><br><br>

    <label>New Status:</label><br>
    <select name="status" required>
        <option value="Pending">Pending</option>
        <option value="Preparing">Preparing</option>
        <option value="Delivered">Delivered</option>
        <option value="Cancelled">Cancelled</option>
    </select><br><br>

    <button type="submit">Update Status</button>
</form>

<p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>
