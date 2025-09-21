<?php
include '../db/db_config.php';

if (isset($_POST['add_shipment'])) {
    $product_id = $_POST['product_id'];
    $vendor_id = $_POST['vendor_id'];
    $quantity = $_POST['quantity'];
    $shipment_date = $_POST['shipment_date'];

    // Insert into shipments
    $sql = "INSERT INTO shipments (product_id, vendor_id, quantity, shipment_date)
            VALUES ('$product_id', '$vendor_id', '$quantity', '$shipment_date')";

    if (mysqli_query($conn, $sql)) {
        // Update stock in products table
        $update = "UPDATE products SET quantity = quantity + $quantity WHERE id = $product_id";
        mysqli_query($conn, $update);

        echo "<script>alert('✅ Shipment added successfully!'); window.location.href = '../index.html';</script>";
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }
}
?>