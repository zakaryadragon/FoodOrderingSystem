
<?php
require 'db.php';

$sql = "SELECT orders.orderID, customers.name, orders.orderDate,
               orders.totalPrice, orders.status
        FROM orders
        JOIN customers ON orders.customerID = customers.customerID
        ORDER BY orders.orderID DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Orders</title>
</head>
<body>

<h2>All Customer Orders</h2>

<?php
if ($result->num_rows > 0) {
    while ($order = $result->fetch_assoc()) {
        echo "<h3>Order ID: " . $order["orderID"] . "</h3>";
        echo "<p>Customer: " . htmlspecialchars($order["name"]) . "</p>";
        echo "<p>Order Date: " . $order["orderDate"] . "</p>";
        echo "<p>Total Price: " . number_format($order["totalPrice"], 2) . "</p>";
        echo "<p>Status: " . htmlspecialchars($order["status"]) . "</p>";
        echo "<hr>";
    }
} else {
    echo "<p>No orders found.</p>";
}
?>

</body>
</html>
