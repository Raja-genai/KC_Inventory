\<?php
include("../db/db_config.php");

$query = "SELECT * FROM vendors ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Vendors</title>
  <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>
<div class="head"><h2>KAMAKSHI COLLECTIONS</h2></div>
  <div class="section-title"><p>Vendor List</p></div>
  <div class="table-div">
    <table border="1" width="100%">
      <tr>
        <th>ID</th>
        <th>Vendor Name</th>
        <th>Contact Info</th>
        <th>Address</th>
      </tr>
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['vendor_name']; ?></td>
          <td><?php echo $row['contact_info']; ?></td>
          <td><?php echo $row['address']; ?></td>
        </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>