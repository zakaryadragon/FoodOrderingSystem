
<?php
session_start();
require 'db.php';

if (!isset($_SESSION["customerID"])) {
    die("Please login first.");
}

$customerID = $_SESSION["customerID"];

$conn->begin_transaction();

try {
    $stmt = $conn->prepare(
        "SELECT cartID FROM shopping_carts WHERE customerID = ? LIMIT 1"
    );
    $stmt->bind_param("i", $customerID);
    $stmt->execute();
    $cartResult = $stmt->get_result();

    if ($cartResult->num_rows == 0) {
        throw new Exception("Your cart is empty.");
    }

    $cartID = $cartResult->fetch_assoc()["cartID"];
    $stmt->close();

    $stmt = $conn->prepare(
        "SELECT ci.foodID, ci.quantity, f.price
         FROM cart_items ci
         JOIN food_items f ON ci.foodID = f.foodID
         WHERE ci.cartID = ?"
    );
    $stmt->bind_param("i", $cartID);
    $stmt->execute();
    $items = $stmt->get_result();

    if ($items->num_rows == 0) {
        throw new Exception("Your cart is empty.");
    }

    $orderItems = [];
    $total = 0;

    while ($item = $items->fetch_assoc()) {
        $orderItems[] = $item;
        $total += $item["quantity"] * $item["price"];
    }
    $stmt->close();

    $stmt = $conn->prepare(
        "INSERT INTO orders (customerID, orderDate, totalPrice, status)
         VALUES (?, NOW(), ?, 'Pending')"
    );
    $stmt->bind_param("id", $customerID, $total);
    $stmt->execute();

    $orderID = $conn->insert_id;
    $stmt->close();

    $stmt = $conn->prepare(
        "INSERT INTO order_items (orderID, foodID, quantity, unitPrice)
         VALUES (?, ?, ?, ?)"
    );

    foreach ($orderItems as $item) {
        $foodID = $item["foodID"];
        $quantity = $item["quantity"];
        $price = $item["price"];

        $stmt->bind_param("iiid", $orderID, $foodID, $quantity, $price);
        $stmt->execute();
    }
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM cart_items WHERE cartID = ?");
    $stmt->bind_param("i", $cartID);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    echo "Order placed successfully! Your Order ID is: " . $orderID;

} catch (Exception $e) {
    $conn->rollback();
    echo "Error: " . htmlspecialchars($e->getMessage());
}
?>
