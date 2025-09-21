<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("../db/db_config.php");

// Get customer info
$customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
$customer_contact = mysqli_real_escape_string($conn, $_POST['customer_contact']);
$sale_date = $_POST['sale_date'];

// Insert into bills table
$bill_sql = "INSERT INTO bills (customer_name, customer_contact, bill_date, grand_total)
             VALUES ('$customer_name', '$customer_contact', '$sale_date', 0)";
mysqli_query($conn, $bill_sql);
$bill_id = mysqli_insert_id($conn);

// Get arrays
$product_ids = $_POST['product_id'];
$quantities = $_POST['quantity'];
$prices = $_POST['price'];

$grand_total = 0;

// Loop through all submitted items
for ($i = 0; $i < count($product_ids); $i++) {
    $product_id = (int)$product_ids[$i];
    $quantity = (int)$quantities[$i];
    $price = (float)$prices[$i];
    $total = $quantity * $price;
    $grand_total += $total;

    // Insert into bill_items table
    $item_sql = "INSERT INTO bill_items (bill_id, product_id, quantity, price)
                 VALUES ($bill_id, $product_id, $quantity, $price)";
    mysqli_query($conn, $item_sql);

    // Update product stock
    $update_stock = "UPDATE products SET quantity = quantity - $quantity WHERE id = $product_id";
    mysqli_query($conn, $update_stock);
}

// Update grand_total in bills table
$update_bill = "UPDATE bills SET grand_total = $grand_total WHERE bill_id = $bill_id";
mysqli_query($conn, $update_bill);

// Show success message or redirect
echo "<h2>✅ Sale Recorded Successfully!</h2>";
echo "<p>Bill ID: $bill_id</p>";
echo "<a href='print_bill.php?bill_id=$bill_id'>🖨️ Print Bill</a>";
?>