
<?php
session_start();
require 'db.php';

if (!isset($_SESSION["customerID"])) {
    die("Please login first.");
}

$customerID = $_SESSION["customerID"];

$sql = "SELECT ci.quantity, f.name, f.price,
               (ci.quantity * f.price) AS subtotal
        FROM shopping_carts sc
        JOIN cart_items ci ON sc.cartID = ci.cartID
        JOIN food_items f ON ci.foodID = f.foodID
        WHERE sc.customerID = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customerID);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
</head>
<body>

<h2>My Shopping Cart</h2>

<?php
if ($result->num_rows > 0) {
    while ($item = $result->fetch_assoc()) {
        echo "<h3>" . htmlspecialchars($item['name']) . "</h3>";
        echo "<p>Quantity: " . $item['quantity'] . "</p>";
        echo "<p>Price: " . number_format($item['price'], 2) . "</p>";
        echo "<p>Subtotal: " . number_format($item['subtotal'], 2) . "</p>";

        $total += $item['subtotal'];
        echo "<hr>";
    }

    echo "<h3>Total: " . number_format($total, 2) . "</h3>";
    echo '<form action="place_order.php" method="POST">
        <button type="submit">Place Order</button>
      </form>';
} else {
    echo "<p>Your cart is empty.</p>";
}
?>

</body>
</html>
