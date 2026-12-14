
<?php
session_start();
require 'db.php';

if (!isset($_SESSION["customerID"])) {
    die("Please login first.");
}

$customerID = $_SESSION["customerID"];

$stmt = $conn->prepare(
    "SELECT orderID, orderDate, totalPrice, status
     FROM orders
     WHERE customerID = ?
     ORDER BY orderID DESC"
);

$stmt->bind_param("i", $customerID);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Track Order - Food Ordering System</title>
</head>
<body>

<h2>My Orders</h2>

<?php
if ($result->num_rows > 0) {
    while ($order = $result->fetch_assoc()) {
        echo "<h3>Order ID: " . $order["orderID"] . "</h3>";
        echo "<p>Order Date: " . $order["orderDate"] . "</p>";
        echo "<p>Total Price: " . number_format($order["totalPrice"], 2) . "</p>";
        echo "<p>Status: " . htmlspecialchars($order["status"]) . "</p>";
        echo "<hr>";
    }
} else {
    echo "<p>You have no orders.</p>";
}
$stmt->close();
?>

</body>
</html>
