<?php
session_start();
include 'db.php';

$farmer_id = $_SESSION['farmer_id'];
$currentMonth = date('Y-m'); // e.g., "2025-05"

$sql = "
  SELECT DATE(order_date) AS day,
         SUM(total) AS daily_total
  FROM orders
  JOIN product ON orders.product_id = product.product_id
  WHERE product.farmer_id = ?
    AND DATE_FORMAT(order_date, '%Y-%m') = ?
  GROUP BY day
  ORDER BY day ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $farmer_id, $currentMonth);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
?>
