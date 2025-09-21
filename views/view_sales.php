<?php
include("../db/db_config.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fetch Daily Sales
$daily_query = "SELECT DATE(bill_date) as date, SUM(grand_total) as total
                FROM bills GROUP BY DATE(bill_date) ORDER BY bill_date DESC";

// Fetch Monthly Sales
$monthly_query = "SELECT DATE_FORMAT(bill_date, '%Y-%m') as month, SUM(grand_total) as total
                  FROM bills GROUP BY month ORDER BY month DESC";

// Fetch Yearly Sales
$yearly_query = "SELECT YEAR(bill_date) as year, SUM(grand_total) as total
                 FROM bills GROUP BY year ORDER BY year DESC";

$daily_result = mysqli_query($conn, $daily_query);
$monthly_result = mysqli_query($conn, $monthly_query);
$yearly_result = mysqli_query($conn, $yearly_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sales Report</title>
  <link rel="stylesheet" href="../CSS/style.css">
  <style>
    .sales-section {
      margin: 30px auto;
      width: 80%;
      padding: 20px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #333;
    }
    table {
      width: 100%;
      margin-top: 15px;
      border-collapse: collapse;
    }
    th, td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: center;
    }
    th {
      background-color: #f2f2f2;
    }
  </style>
</head>
<body>
    <div class="head">
            <h2 style="color:white;">KAMAKSHI COLLECTIONS</h2>
    </div>
        <div class="section-title">
            <p>Add Product</p>
        </div>
<div class="sales-section">
  <h2>📅 Daily Sales</h2>
  <table>
    <tr><th>Date</th><th>Total Revenue (₹)</th></tr>
    <?php while ($row = mysqli_fetch_assoc($daily_result)) { ?>
      <tr>
        <td><?php echo $row['date']; ?></td>
        <td><?php echo $row['total']; ?></td>
      </tr>
    <?php } ?>
  </table>
</div>

<div class="sales-section">
  <h2>📆 Monthly Sales</h2>
  <table>
    <tr><th>Month</th><th>Total Revenue (₹)</th></tr>
    <?php while ($row = mysqli_fetch_assoc($monthly_result)) { ?>
      <tr>
        <td><?php echo $row['month']; ?></td>
        <td><?php echo $row['total']; ?></td>
      </tr>
    <?php } ?>
  </table>
</div>

<div class="sales-section">
  <h2>📈 Yearly Sales</h2>
  <table>
    <tr><th>Year</th><th>Total Revenue (₹)</th></tr>
    <?php while ($row = mysqli_fetch_assoc($yearly_result)) { ?>
      <tr>
        <td><?php echo $row['year']; ?></td>
        <td><?php echo $row['total']; ?></td>
      </tr>
    <?php } ?>
  </table>
</div>

</body>
</html>