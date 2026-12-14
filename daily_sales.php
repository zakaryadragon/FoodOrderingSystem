
<?php
require 'db.php';

$sql = "SELECT COUNT(*) AS totalOrders,
               SUM(totalPrice) AS totalSales
        FROM orders
        WHERE DATE(orderDate) = CURDATE()
        AND status != 'Cancelled'";

$result = $conn->query($sql);
$sales = $result->fetch_assoc();

$totalOrders = $sales["totalOrders"];
$totalSales = $sales["totalSales"] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daily Sales Report</title>
</head>
<body>

<h2>Daily Sales Report</h2>

<p>Date: <?php echo date("Y-m-d"); ?></p>

<p>Total Orders: <?php echo $totalOrders; ?></p>

<p>Total Sales: <?php echo number_format($totalSales, 2); ?></p>

</body>
</html>
