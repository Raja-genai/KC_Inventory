<?php
include("../db/db_config.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['bill_id'])) {
    echo "❌ Bill ID not provided.";
    exit;
}

$bill_id = (int)$_GET['bill_id'];

// Get bill details
$bill_sql = "SELECT * FROM bills WHERE bill_id = $bill_id";
$bill_result = mysqli_query($conn, $bill_sql);
$bill = mysqli_fetch_assoc($bill_result);

// Get all items in the bill
$items_sql = "SELECT bi.quantity, bi.price, p.product_name
              FROM bill_items bi
              JOIN products p ON bi.product_id = p.id
              WHERE bi.bill_id = $bill_id";
$items_result = mysqli_query($conn, $items_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bill #<?php echo $bill_id; ?></title>
    <link rel="stylesheet" href="../CSS/style.css">
    <style>
        .bill-box {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            border: 2px solid #ccc;
            background: #fff;
            border-radius: 10px;
        }
        .bill-box h2 {
            text-align: center;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: center;
        }
        .print-btn {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="bill-box">
    <h2>KAMAKSHI COLLECTIONS</h2>
    <p><strong>Bill ID:</strong> <?php echo $bill_id; ?></p>
    <p><strong>Date:</strong> <?php echo $bill['bill_date']; ?></p>
    <p><strong>Customer:</strong> <?php echo $bill['customer_name']; ?></p>
    <p><strong>Contact:</strong> <?php echo $bill['customer_contact']; ?></p>

    <table>
        <tr>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Price (₹)</th>
            <th>Total (₹)</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($items_result)) {
            $total = $row['quantity'] * $row['price'];
            echo "<tr>
                    <td>{$row['product_name']}</td>
                    <td>{$row['quantity']}</td>
                    <td>{$row['price']}</td>
                    <td>$total</td>
                </tr>";
        }
        ?>
        <tr>
            <td colspan="3"><strong>Grand Total</strong></td>
            <td><strong>₹<?php echo $bill['grand_total']; ?></strong></td>
        </tr>
    </table>

    <div class="print-btn">
        <button onclick="window.print()">🖨️ Print</button>
    </div>
</div>
</body>
</html>