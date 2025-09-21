<?php
include("../db/db_config.php");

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
</head>
<body>
        <div class="head">
            <h2>KAMAKSHI COLLECTIONS</h2>
        </div>
        <div class="section-title">
            <p>Add Product</p>
        </div>
    <table border="1" width="100%">
      <tr>
        <th>Shipment ID</th>
        <th>Product</th>
        <th>Vendor</th>
        <th>Quantity</th>
        <th>Shipment Date</th>
      </tr>
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['product_name']; ?></td>
          <td><?php echo $row['vendor_name']; ?></td>
          <td><?php echo $row['quantity']; ?></td>
          <td><?php echo $row['shipment_date']; ?></td>
        </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>