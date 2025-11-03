<?php
session_start();
include 'db.php';

$farmer_id = $_SESSION['farmer_id'];

$sql = "
  SELECT DATE_FORMAT(order_date, '%Y-%m') AS month,
         SUM(total) AS total_sales
  FROM orders
  JOIN product ON orders.product_id = product.product_id
  WHERE product.farmer_id = ?
  GROUP BY month
  ORDER BY month ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
?>
