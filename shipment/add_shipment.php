<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Shipment</title>
  <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>
  <div class="head"><h2>KAMAKSHI COLLECTIONS</h2></div>
  <div class="section-title"><p>Add Shipment</p></div>

  <div class="add_shipmentform">
    <form action="add_shipment_submit.php" method="POST" class="add_productform">

      <label>Product ID:</label><br>
      <input type="number" name="product_id" required><br>

      <label>Vendor ID:</label><br>
      <input type="number" name="vendor_id" required><br>

      <label>Quantity:</label><br>
      <input type="number" name="quantity" required><br>

      <label>Shipment Date:</label><br>
      <input type="date" name="shipment_date" value="<?php echo date('Y-m-d'); ?>" required><br><br>

      <input type="submit" name="add_shipment" value="Add Shipment">
    </form>
  </div>
</body>
</html>