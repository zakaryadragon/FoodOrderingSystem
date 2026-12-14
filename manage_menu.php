
<?php
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $price = (float) $_POST["price"];

    if ($name == "" || $price <= 0) {
        $message = "Please enter a valid food name and price.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO food_items (name, description, price, availability)
             VALUES (?, ?, ?, 1)"
        );

        $stmt->bind_param("ssd", $name, $description, $price);

        if ($stmt->execute()) {
            $message = "Food item added successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Menu</title>
</head>
<body>

<h2>Manage Food Menu</h2>

<form method="POST">
    <label>Food Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Description:</label><br>
    <textarea name="description"></textarea><br><br>

    <label>Price:</label><br>
    <input type="number" name="price" step="0.01" min="0.01" required><br><br>

    <button type="submit">Add Food Item</button>
</form>

<p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>
