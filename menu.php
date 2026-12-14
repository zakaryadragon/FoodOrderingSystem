
<?php
require 'db.php';

$sql = "SELECT * FROM food_items WHERE availability = 1";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Food Menu - Food Ordering System</title>
</head>
<body>

<h2>Our Food Menu</h2>

<?php
if ($result->num_rows > 0) {
    while ($food = $result->fetch_assoc()) {
        echo "<h3>" . htmlspecialchars($food['name']) . "</h3>";
        echo "<p>" . htmlspecialchars($food['description']) . "</p>";
        echo "<p>Price: " . htmlspecialchars($food['price']) . "</p>";
        ?>

        <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="foodID"
                   value="<?php echo $food['foodID']; ?>">

            <label>Quantity:</label>
            <input type="number" name="quantity" value="1" min="1" required>

            <button type="submit">Add to Cart</button>
        </form>

        <hr>

        <?php
    }
} else {
    echo "<p>No food items available.</p>";
}
?>

</body>
</html>
