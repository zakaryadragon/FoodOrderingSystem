
<?php
session_start();
require 'db.php';

if (!isset($_SESSION["customerID"])) {
    die("Please login first.");
}

$customerID = $_SESSION["customerID"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $foodID = (int) $_POST["foodID"];
    $quantity = (int) $_POST["quantity"];

    if ($foodID <= 0 || $quantity <= 0) {
        die("Invalid food or quantity.");
    }

    $stmt = $conn->prepare(
        "SELECT cartID FROM shopping_carts WHERE customerID = ? LIMIT 1"
    );
    $stmt->bind_param("i", $customerID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $cart = $result->fetch_assoc();
        $cartID = $cart["cartID"];
    } else {
        $stmt->close();

        $stmt = $conn->prepare(
            "INSERT INTO shopping_carts (customerID, totalAmount) VALUES (?, 0)"
        );
        $stmt->bind_param("i", $customerID);
        $stmt->execute();

        $cartID = $conn->insert_id;
    }

    $stmt->close();

    $stmt = $conn->prepare(
        "INSERT INTO cart_items (cartID, foodID, quantity) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("iii", $cartID, $foodID, $quantity);

    if ($stmt->execute()) {
        echo "Food added to cart successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}
?>
