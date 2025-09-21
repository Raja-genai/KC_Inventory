<?php
include '../db/db_config.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$query = "SELECT s.id, p.product_name, v.vendor_name, s.quantity, s.shipment_date
          FROM shipments s
          JOIN products p ON s.product_id = p.id
          JOIN vendors v ON s.vendor_id = v.id
          ORDER BY s.shipment_date DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Shipments</title>
  <link rel="stylesheet" href="../CSS/style.css">
  <style>
    table {
      width: 90%;
      margin: 20px auto;
      border-collapse: collapse;
    }
    th, td {
      padding: 10px;
      border: 1px solid #aaa;
      text-align: center;
    }
    th {
      background-color: #f2f2f2;
    }
    h2 {
      text-align: center;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <h2>All Shipments</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Product</th>
      <th>Vendor</th>
      <th>Quantity</th>
      <th>Date</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['product_name'] ?></td>
        <td><?= $row['vendor_name'] ?></td>
        <td><?= $row['quantity'] ?></td>
        <td><?= $row['shipment_date'] ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>