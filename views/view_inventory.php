<?php
include '../db/db_config.php';

// Fetch inventory data
$query = "SELECT p.id, p.product_name, v.vendor_name, p.price, p.quantity 
          FROM products p
          JOIN vendors v ON p.vendor_id = v.id";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory List</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .inventory-table {
            width: 90%;
            margin: 50px auto;
            border-collapse: collapse;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .inventory-table th, .inventory-table td {
            border: 1px solid #ccc;
            padding: 15px;
            text-align: center;
        }

        .inventory-table th {
            background-color: rgb(93, 39, 38);
            color: #fdf6f0;
        }

        .inventory-table tr:nth-child(even) {
            background-color: #f9f3eb;
        }

        .inventory-table tr:hover {
            background-color: #f1e5d4;
        }
    </style>
</head>
<body>
    <header>
        <div class="head">
            <h2>KAMAKSHI COLLECTIONS</h2>
        </div>
        <div class="section-title">
            <p>Inventory Details</p>
        </div>
    </header>

    <table class="inventory-table">
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Vendor Name</th>
            <th>Price</th>
            <th>Quantity</th>
        </tr>
        <?php
        if (mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['product_name'] ?></td>
            <td><?= $row['vendor_name'] ?></td>
            <td>₹<?= number_format($row['price'], 2) ?></td>
            <td><?= $row['quantity'] ?></td>
        </tr>
        <?php
            endwhile;
        else:
        ?>
        <tr>
            <td colspan="5">No products found.</td>
        </tr>
        <?php endif; ?>
    </table>
</body>
</html>